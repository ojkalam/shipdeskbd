<?php

namespace App\Actions\Shipments;

use App\Actions\Orders\TransitionOrderStatus;
use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Models\Order;
use App\Models\Shipment;
use App\Services\Couriers\ShipmentStatusResult;
use Illuminate\Support\Facades\DB;

class ApplyShipmentStatus
{
    public function __construct(protected TransitionOrderStatus $transitionOrder) {}

    /**
     * Apply a normalized courier status to a shipment and move the order
     * along its state machine. Idempotent: replaying the same status is a no-op.
     */
    public function handle(Shipment $shipment, ShipmentStatusResult $result): Shipment
    {
        return DB::transaction(function () use ($shipment, $result): Shipment {
            $shipment = Shipment::withoutGlobalScopes()
                ->whereKey($shipment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $statusChanged = $shipment->status !== $result->status;

            $shipment->update([
                'status' => $result->status,
                'courier_status' => $result->courierStatus ?? $shipment->courier_status,
                'delivery_fee_paisa' => $result->deliveryFeePaisa ?? $shipment->delivery_fee_paisa,
                'last_synced_at' => now(),
                ...($result->status === ShipmentStatus::Delivered && $shipment->cod_collected_at === null && $shipment->cod_amount_paisa > 0
                    ? ['cod_collected_at' => now()]
                    : []),
            ]);

            if ($statusChanged) {
                $this->syncOrder($shipment, $result->status);
            }

            return $shipment;
        });
    }

    protected function syncOrder(Shipment $shipment, ShipmentStatus $status): void
    {
        $order = Order::withoutGlobalScopes()->findOrFail($shipment->order_id);

        $target = match ($status) {
            ShipmentStatus::Delivered => OrderStatus::Delivered,
            ShipmentStatus::Returned => OrderStatus::Returned,
            default => null,
        };

        if ($target === null || $order->status === $target) {
            return;
        }

        // Walk intermediate steps (e.g. a packed order whose courier reports
        // delivered goes packed → shipped → delivered). Invalid paths (say, a
        // cancelled order reported delivered) surface as transition errors.
        foreach ($this->pathTo($order->status, $target) as $step) {
            $order = $this->transitionOrder->handle($order, $step);
        }
    }

    /**
     * @return array<int, OrderStatus>
     */
    protected function pathTo(OrderStatus $from, OrderStatus $target): array
    {
        $chain = [OrderStatus::Approved, OrderStatus::Packed, OrderStatus::Shipped];

        $index = array_search($from, $chain, true);
        $path = $index === false ? [] : array_slice($chain, $index + 1);

        $path[] = $target;

        return $path;
    }
}
