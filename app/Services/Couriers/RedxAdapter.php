<?php

namespace App\Services\Couriers;

use App\Enums\ShipmentStatus;
use App\Models\Shipment;
use App\Services\Couriers\Contracts\CourierAdapter;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class RedxAdapter implements CourierAdapter
{
    /**
     * @param  array<string, mixed>  $credentials  requires: access_token; optional: sandbox
     */
    public function __construct(protected array $credentials) {}

    public function name(): string
    {
        return 'redx';
    }

    public function requiresAreaMapping(): bool
    {
        return true; // delivery_area_id is mandatory
    }

    protected function baseUrl(): string
    {
        return ($this->credentials['sandbox'] ?? false)
            ? 'https://sandbox.redx.com.bd/v1.0.0-beta'
            : 'https://openapi.redx.com.bd/v1.0.0-beta';
    }

    protected function client(): PendingRequest
    {
        return Http::withHeaders([
            'API-ACCESS-TOKEN' => 'Bearer '.(string) ($this->credentials['access_token'] ?? ''),
        ])->acceptJson();
    }

    public function createShipment(Shipment $shipment): CourierResponse
    {
        $order = $shipment->order()->firstOrFail();
        $meta = $shipment->meta ?? [];

        $data = $this->client()->post($this->baseUrl().'/parcel', [
            'customer_name' => $order->ship_name,
            'customer_phone' => $order->ship_phone,
            'delivery_area' => (string) ($meta['redx_area_name'] ?? $order->ship_area ?? ''),
            'delivery_area_id' => (int) ($meta['redx_area_id'] ?? 0),
            'customer_address' => $order->shippingAddress(),
            'merchant_invoice_id' => $order->order_number,
            'cash_collection_amount' => (string) round($shipment->cod_amount_paisa / 100),
            'parcel_weight' => (int) (($meta['weight'] ?? 0.5) * 1000), // grams
            'value' => (string) round($order->total_paisa / 100),
        ])->json();

        if (empty($data['tracking_id'])) {
            return CourierResponse::failed(
                'RedX booking failed: '.json_encode($data['message'] ?? $data['errors'] ?? 'unknown error'),
                is_array($data) ? $data : [],
            );
        }

        return new CourierResponse(
            successful: true,
            consignmentId: (string) $data['tracking_id'],
            trackingId: (string) $data['tracking_id'],
            deliveryFeePaisa: null,
            raw: $data,
        );
    }

    public function getStatus(Shipment $shipment): ShipmentStatusResult
    {
        $data = $this->client()
            ->get($this->baseUrl().'/parcel/info/'.$shipment->tracking_id)
            ->throw()
            ->json();

        $courierStatus = (string) ($data['parcel']['status'] ?? 'unknown');

        return new ShipmentStatusResult(
            status: $this->normalizeStatus($courierStatus),
            courierStatus: $courierStatus,
            deliveryFeePaisa: isset($data['parcel']['charge'])
                ? (int) round(((float) $data['parcel']['charge']) * 100)
                : null,
            raw: is_array($data) ? $data : [],
        );
    }

    public function cancelShipment(Shipment $shipment): CourierResponse
    {
        return CourierResponse::failed(
            'RedX has no public cancellation API; contact RedX support.'
        );
    }

    public function coverageAreas(): Collection
    {
        $data = $this->client()->get($this->baseUrl().'/areas')->throw()->json();

        $areas = collect();

        foreach ($data['areas'] ?? [] as $area) {
            $areas->push([
                'type' => 'area',
                'external_id' => (string) $area['id'],
                'name' => (string) $area['name'],
                'parent_external_id' => isset($area['division_name']) ? (string) $area['division_name'] : null,
                'raw' => $area,
            ]);
        }

        return $areas;
    }

    public function successRate(string $phone): ?DeliveryHistory
    {
        return null; // not exposed by the public API
    }

    public function normalizeStatus(string $courierStatus): ShipmentStatus
    {
        return match (strtolower($courierStatus)) {
            'delivered' => ShipmentStatus::Delivered,
            'returned', 'return-to-merchant', 'agent-returning', 'return-processing' => ShipmentStatus::Returned,
            'cancelled' => ShipmentStatus::Cancelled,
            'pickup-pending', 'ready-for-pickup' => ShipmentStatus::Booked,
            default => ShipmentStatus::InTransit,
        };
    }
}
