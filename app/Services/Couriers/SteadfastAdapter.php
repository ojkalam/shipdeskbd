<?php

namespace App\Services\Couriers;

use App\Enums\ShipmentStatus;
use App\Models\Shipment;
use App\Services\Couriers\Contracts\CourierAdapter;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class SteadfastAdapter implements CourierAdapter
{
    protected const BASE_URL = 'https://portal.packzy.com/api/v1';

    /**
     * @param  array<string, mixed>  $credentials  requires: api_key, secret_key
     */
    public function __construct(protected array $credentials) {}

    public function name(): string
    {
        return 'steadfast';
    }

    public function requiresAreaMapping(): bool
    {
        return false; // free-text address model
    }

    protected function client(): PendingRequest
    {
        return Http::withHeaders([
            'Api-Key' => (string) ($this->credentials['api_key'] ?? ''),
            'Secret-Key' => (string) ($this->credentials['secret_key'] ?? ''),
            'Content-Type' => 'application/json',
        ]);
    }

    public function createShipment(Shipment $shipment): CourierResponse
    {
        $order = $shipment->order()->firstOrFail();

        $data = $this->client()->post(self::BASE_URL.'/create_order', [
            'invoice' => $order->order_number,
            'recipient_name' => $order->ship_name,
            'recipient_phone' => $order->ship_phone,
            'recipient_address' => $order->shippingAddress(),
            'cod_amount' => (int) round($shipment->cod_amount_paisa / 100),
            'note' => $order->notes,
        ])->throw()->json();

        if (($data['status'] ?? null) !== 200 || empty($data['consignment'])) {
            return CourierResponse::failed(
                'Steadfast booking failed: '.json_encode($data['errors'] ?? $data['message'] ?? 'unknown error'),
                is_array($data) ? $data : [],
            );
        }

        $consignment = $data['consignment'];

        return new CourierResponse(
            successful: true,
            consignmentId: (string) $consignment['consignment_id'],
            trackingId: (string) ($consignment['tracking_code'] ?? ''),
            deliveryFeePaisa: null, // Steadfast does not return the fee at booking
            raw: $data,
        );
    }

    public function getStatus(Shipment $shipment): ShipmentStatusResult
    {
        $data = $this->client()
            ->get(self::BASE_URL.'/status_by_cid/'.$shipment->consignment_id)
            ->throw()
            ->json();

        $courierStatus = (string) ($data['delivery_status'] ?? 'unknown');

        return new ShipmentStatusResult(
            status: $this->normalizeStatus($courierStatus),
            courierStatus: $courierStatus,
            raw: is_array($data) ? $data : [],
        );
    }

    public function cancelShipment(Shipment $shipment): CourierResponse
    {
        return CourierResponse::failed(
            'Steadfast has no public cancellation API; cancel from the merchant portal.'
        );
    }

    public function coverageAreas(): Collection
    {
        return collect(); // coverage-free address model
    }

    public function successRate(string $phone): ?DeliveryHistory
    {
        return null; // not exposed by the public API
    }

    public function normalizeStatus(string $courierStatus): ShipmentStatus
    {
        return match ($courierStatus) {
            'delivered', 'partial_delivered' => ShipmentStatus::Delivered,
            'cancelled', 'cancelled_approval_pending' => ShipmentStatus::Returned,
            'pending', 'in_review' => ShipmentStatus::Booked,
            'delivered_approval_pending', 'partial_delivered_approval_pending', 'hold' => ShipmentStatus::InTransit,
            default => ShipmentStatus::InTransit,
        };
    }
}
