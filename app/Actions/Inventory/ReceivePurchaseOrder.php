<?php

namespace App\Actions\Inventory;

use App\Enums\PurchaseOrderStatus;
use App\Enums\StockMovementType;
use App\Models\PurchaseOrder;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ReceivePurchaseOrder
{
    public function __construct(protected AdjustStock $adjustStock) {}

    /**
     * Receive an ordered PO: increments stock for every line item exactly once.
     */
    public function handle(PurchaseOrder $purchaseOrder, ?int $userId = null): void
    {
        DB::transaction(function () use ($purchaseOrder, $userId): void {
            $purchaseOrder = PurchaseOrder::query()
                ->withoutGlobalScopes()
                ->whereKey($purchaseOrder->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($purchaseOrder->status !== PurchaseOrderStatus::Ordered) {
                throw new InvalidArgumentException('Only ordered purchase orders can be received.');
            }

            $warehouse = Warehouse::query()
                ->withoutGlobalScopes()
                ->findOrFail($purchaseOrder->warehouse_id);

            foreach ($purchaseOrder->items()->with('variant')->get() as $item) {
                $this->adjustStock->handle(
                    $item->variant()->firstOrFail(),
                    $warehouse,
                    $item->quantity,
                    StockMovementType::Purchase,
                    reference: $purchaseOrder,
                    note: 'PO '.$purchaseOrder->reference,
                    userId: $userId,
                );

                // Latest purchase cost becomes the variant's cost price.
                if ($item->unit_cost_paisa > 0) {
                    $item->variant()->update(['cost_price_paisa' => $item->unit_cost_paisa]);
                }
            }

            $purchaseOrder->update([
                'status' => PurchaseOrderStatus::Received,
                'received_at' => now(),
            ]);
        });
    }
}
