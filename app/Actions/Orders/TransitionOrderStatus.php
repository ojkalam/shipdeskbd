<?php

namespace App\Actions\Orders;

use App\Actions\Inventory\AdjustStock;
use App\Enums\OrderStatus;
use App\Enums\StockMovementType;
use App\Jobs\SendOrderSms;
use App\Models\Order;
use App\Models\Warehouse;
use App\Services\Inventory\InsufficientStockException;
use App\Services\Orders\InvalidOrderTransitionException;
use Illuminate\Support\Facades\DB;

class TransitionOrderStatus
{
    public function __construct(protected AdjustStock $adjustStock) {}

    /**
     * Move an order through its state machine, applying stock side effects:
     *
     * - pending → approved: stock is reserved (sale movements, decrement)
     * - cancel after approval: stock restored to the order's warehouse
     * - shipped/delivered → returned: stock restored to a chosen warehouse
     *
     * @throws InvalidOrderTransitionException
     * @throws InsufficientStockException
     */
    public function handle(
        Order $order,
        OrderStatus $target,
        ?Warehouse $restoreWarehouse = null,
        ?int $userId = null,
    ): Order {
        return DB::transaction(function () use ($order, $target, $restoreWarehouse, $userId): Order {
            $order = Order::withoutGlobalScopes()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $from = $order->status;

            if (! $from->canTransitionTo($target)) {
                throw new InvalidOrderTransitionException($from, $target);
            }

            if ($from === OrderStatus::Pending && $target === OrderStatus::Approved) {
                $this->moveStock($order, -1, StockMovementType::Sale, $order->warehouse()->firstOrFail(), $userId);
            }

            if ($target === OrderStatus::Cancelled && $from->stockIsCommitted()) {
                $this->moveStock($order, 1, StockMovementType::Return, $order->warehouse()->firstOrFail(), $userId);
            }

            if ($target === OrderStatus::Returned) {
                $warehouse = $restoreWarehouse ?? $order->warehouse()->firstOrFail();
                $this->moveStock($order, 1, StockMovementType::Return, $warehouse, $userId);
            }

            $order->update([
                'status' => $target,
                ...($target === OrderStatus::Approved ? ['approved_at' => now()] : []),
                ...($target === OrderStatus::Delivered ? ['delivered_at' => now()] : []),
            ]);

            if ($target === OrderStatus::Approved) {
                SendOrderSms::dispatch($order->id, 'order_confirmed')->afterCommit();
            }

            if ($target === OrderStatus::Delivered) {
                SendOrderSms::dispatch($order->id, 'order_delivered')->afterCommit();
            }

            return $order;
        });
    }

    /**
     * Apply a signed multiple of every stocked line item to a warehouse.
     */
    protected function moveStock(Order $order, int $direction, StockMovementType $type, Warehouse $warehouse, ?int $userId): void
    {
        foreach ($order->items()->with('variant')->get() as $item) {
            $variant = $item->variant()->first();

            if ($variant === null) {
                continue; // free-form line without inventory tracking
            }

            $this->adjustStock->handle(
                $variant,
                $warehouse,
                $direction * $item->quantity,
                $type,
                reference: $order,
                note: 'Order '.$order->order_number,
                userId: $userId,
            );
        }
    }
}
