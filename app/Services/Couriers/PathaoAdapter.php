<?php

namespace App\Services\Couriers;

use App\Enums\ShipmentStatus;
use App\Models\Shipment;
use App\Services\Couriers\Contracts\CourierAdapter;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PathaoAdapter implements CourierAdapter
{
    /**
     * @param  array<string, mixed>  $credentials  requires: client_id, client_secret,
     *                                             username, password, store_id; optional: sandbox
     */
    public function __construct(protected array $credentials) {}

    public function name(): string
    {
        return 'pathao';
    }

    public function requiresAreaMapping(): bool
    {
        return true; // city → zone → area ids are mandatory
    }

    protected function baseUrl(): string
    {
        return ($this->credentials['sandbox'] ?? false)
            ? 'https://courier-api-sandbox.pathao.com'
            : 'https://api-hermes.pathao.com';
    }

    protected function token(): string
    {
        $cacheKey = 'pathao.token.'.md5((string) ($this->credentials['client_id'] ?? '').(string) ($this->credentials['username'] ?? ''));

        return Cache::remember($cacheKey, now()->addHours(6), function (): string {
            $data = Http::post($this->baseUrl().'/aladdin/api/v1/issue-token', [
                'client_id' => $this->credentials['client_id'] ?? null,
                'client_secret' => $this->credentials['client_secret'] ?? null,
                'username' => $this->credentials['username'] ?? null,
                'password' => $this->credentials['password'] ?? null,
                'grant_type' => 'password',
            ])->throw()->json();

            if (empty($data['access_token'])) {
                throw new CourierException('Pathao token grant failed: no access_token in response.');
            }

            return $data['access_token'];
        });
    }

    protected function client(): PendingRequest
    {
        return Http::withToken($this->token())->acceptJson();
    }

    public function createShipment(Shipment $shipment): CourierResponse
    {
        $order = $shipment->order()->firstOrFail();
        $meta = $shipment->meta ?? [];

        $data = $this->client()->post($this->baseUrl().'/aladdin/api/v1/orders', [
            'store_id' => (int) ($this->credentials['store_id'] ?? 0),
            'merchant_order_id' => $order->order_number,
            'recipient_name' => $order->ship_name,
            'recipient_phone' => $order->ship_phone,
            'recipient_address' => $order->shippingAddress(),
            'recipient_city' => (int) ($meta['pathao_city_id'] ?? 0),
            'recipient_zone' => (int) ($meta['pathao_zone_id'] ?? 0),
            'recipient_area' => (int) ($meta['pathao_area_id'] ?? 0),
            'delivery_type' => (int) ($meta['delivery_type'] ?? 48), // 48 normal, 12 on-demand
            'item_type' => (int) ($meta['item_type'] ?? 2), // 1 document, 2 parcel
            'item_quantity' => max(1, (int) $order->items()->sum('quantity')),
            'item_weight' => (float) ($meta['weight'] ?? 0.5),
            'amount_to_collect' => (int) round($shipment->cod_amount_paisa / 100),
            'special_instruction' => $order->notes,
        ])->json();

        if (! in_array($data['code'] ?? null, [200, 201], true) || empty($data['data']['consignment_id'])) {
            return CourierResponse::failed(
                'Pathao booking failed: '.json_encode($data['errors'] ?? $data['message'] ?? 'unknown error'),
                is_array($data) ? $data : [],
            );
        }

        return new CourierResponse(
            successful: true,
            consignmentId: (string) $data['data']['consignment_id'],
            trackingId: (string) $data['data']['consignment_id'],
            deliveryFeePaisa: isset($data['data']['delivery_fee'])
                ? (int) round(((float) $data['data']['delivery_fee']) * 100)
                : null,
            raw: $data,
        );
    }

    public function getStatus(Shipment $shipment): ShipmentStatusResult
    {
        $data = $this->client()
            ->get($this->baseUrl().'/aladdin/api/v1/orders/'.$shipment->consignment_id.'/info')
            ->throw()
            ->json();

        $courierStatus = (string) ($data['data']['order_status'] ?? 'Unknown');

        return new ShipmentStatusResult(
            status: $this->normalizeStatus($courierStatus),
            courierStatus: $courierStatus,
            raw: is_array($data) ? $data : [],
        );
    }

    public function cancelShipment(Shipment $shipment): CourierResponse
    {
        return CourierResponse::failed(
            'Pathao has no public cancellation API; cancel from the merchant panel.'
        );
    }

    public function coverageAreas(): Collection
    {
        $areas = collect();

        $cities = $this->client()->get($this->baseUrl().'/aladdin/api/v1/city-list')
            ->throw()->json('data.data') ?? [];

        foreach ($cities as $city) {
            $areas->push([
                'type' => 'city',
                'external_id' => (string) $city['city_id'],
                'name' => (string) $city['city_name'],
                'parent_external_id' => null,
                'raw' => $city,
            ]);

            $zones = $this->client()->get($this->baseUrl().'/aladdin/api/v1/cities/'.$city['city_id'].'/zone-list')
                ->throw()->json('data.data') ?? [];

            foreach ($zones as $zone) {
                $areas->push([
                    'type' => 'zone',
                    'external_id' => (string) $zone['zone_id'],
                    'name' => (string) $zone['zone_name'],
                    'parent_external_id' => (string) $city['city_id'],
                    'raw' => $zone,
                ]);

                $zoneAreas = $this->client()->get($this->baseUrl().'/aladdin/api/v1/zones/'.$zone['zone_id'].'/area-list')
                    ->throw()->json('data.data') ?? [];

                foreach ($zoneAreas as $area) {
                    $areas->push([
                        'type' => 'area',
                        'external_id' => (string) $area['area_id'],
                        'name' => (string) $area['area_name'],
                        'parent_external_id' => (string) $zone['zone_id'],
                        'raw' => $area,
                    ]);
                }
            }
        }

        return $areas;
    }

    public function successRate(string $phone): ?DeliveryHistory
    {
        return null; // not exposed by the merchant API; see FraudScoreService drivers (M8)
    }

    public function normalizeStatus(string $courierStatus): ShipmentStatus
    {
        return match (strtolower($courierStatus)) {
            'delivered' => ShipmentStatus::Delivered,
            'returned', 'return', 'paid_return' => ShipmentStatus::Returned,
            'cancelled', 'pickup_cancelled' => ShipmentStatus::Cancelled,
            'pending', 'pickup_requested' => ShipmentStatus::Booked,
            default => ShipmentStatus::InTransit, // picked, at_the_sorting_hub, in_transit, ...
        };
    }
}
