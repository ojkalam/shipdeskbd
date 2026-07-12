<?php

namespace App\Jobs;

use App\Actions\Orders\TransitionOrderStatus;
use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Models\Order;
use App\Models\Shipment;
use App\Services\Couriers\CourierManager;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class CreateConsignment implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [30, 120];
    }

    public function __construct(public int $shipmentId) {}

    public function handle(CourierManager $couriers, TransitionOrderStatus $transitionOrder): void
    {
        $shipment = Shipment::withoutGlobalScopes()->findOrFail($this->shipmentId);

        if ($shipment->status !== ShipmentStatus::Pending) {
            return; // already booked or resolved — replay-safe
        }

        $account = $shipment->courierAccount()->firstOrFail();
        $adapter = $couriers->adapterFor($account);

        $response = $adapter->createShipment($shipment);

        if (! $response->successful) {
            // Business rejection from the courier: no point retrying blindly.
            $shipment->update([
                'status' => ShipmentStatus::Failed,
                'error_message' => mb_substr((string) $response->message, 0, 500),
                'meta' => [...($shipment->meta ?? []), 'failure_response' => $response->raw],
            ]);

            return;
        }

        $shipment->update([
            'status' => ShipmentStatus::Booked,
            'consignment_id' => $response->consignmentId,
            'tracking_id' => $response->trackingId ?: $response->consignmentId,
            'delivery_fee_paisa' => $response->deliveryFeePaisa,
            'error_message' => null,
            'last_synced_at' => now(),
        ]);

        // Booked shipments move the order forward to shipped.
        $order = Order::withoutGlobalScopes()->findOrFail($shipment->order_id);

        foreach ([OrderStatus::Packed, OrderStatus::Shipped] as $step) {
            if ($order->status->canTransitionTo($step)) {
                $order = $transitionOrder->handle($order, $step);
            }
        }

        SendOrderSms::dispatch($order->id, 'order_shipped', $shipment->id);
    }

    /**
     * HTTP/transport errors exhaust retries and then surface on the shipment.
     */
    public function failed(?Throwable $exception): void
    {
        Shipment::withoutGlobalScopes()
            ->whereKey($this->shipmentId)
            ->where('status', ShipmentStatus::Pending)
            ->update([
                'status' => ShipmentStatus::Failed,
                'error_message' => mb_substr('Booking failed: '.($exception?->getMessage() ?? 'unknown error'), 0, 500),
            ]);
    }
}
