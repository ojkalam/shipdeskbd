<?php

namespace App\Actions\Inventory;

use App\Models\StockLevel;
use App\Models\StockMovement;

class RecalculateStock
{
    /**
     * Rebuild a cached stock level from the ledger (the source of truth).
     */
    public function handle(StockLevel $level): int
    {
        $sum = (int) StockMovement::query()
            ->withoutGlobalScopes()
            ->where('warehouse_id', $level->warehouse_id)
            ->where('product_variant_id', $level->product_variant_id)
            ->sum('quantity');

        $level->update(['quantity' => $sum]);

        return $sum;
    }
}
