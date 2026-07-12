<?php

namespace App\Actions\Inventory;

use App\Enums\StockMovementType;
use App\Models\ProductVariant;
use App\Models\StockLevel;
use App\Models\StockMovement;
use App\Models\Warehouse;
use App\Services\Inventory\InsufficientStockException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AdjustStock
{
    /**
     * Apply a signed stock change to a variant in a warehouse, writing the
     * ledger row and the cached level atomically. Stock can never go negative.
     *
     * @throws InsufficientStockException
     */
    public function handle(
        ProductVariant $variant,
        Warehouse $warehouse,
        int $quantity,
        StockMovementType $type,
        ?Model $reference = null,
        ?string $note = null,
        ?int $userId = null,
    ): StockMovement {
        return DB::transaction(function () use ($variant, $warehouse, $quantity, $type, $reference, $note, $userId): StockMovement {
            /** @var StockLevel $level */
            $level = StockLevel::query()
                ->withoutGlobalScopes()
                ->firstOrCreate([
                    'warehouse_id' => $warehouse->id,
                    'product_variant_id' => $variant->id,
                ], [
                    'tenant_id' => $variant->tenant_id,
                    'quantity' => 0,
                ]);

            $level = StockLevel::query()
                ->withoutGlobalScopes()
                ->whereKey($level->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newQuantity = $level->quantity + $quantity;

            if ($newQuantity < 0) {
                throw new InsufficientStockException($level->quantity, abs($quantity));
            }

            $movement = StockMovement::create([
                'tenant_id' => $variant->tenant_id,
                'warehouse_id' => $warehouse->id,
                'product_variant_id' => $variant->id,
                'type' => $type,
                'quantity' => $quantity,
                'reference_type' => $reference?->getMorphClass(),
                'reference_id' => $reference?->getKey(),
                'note' => $note,
                'created_by' => $userId,
            ]);

            $level->update(['quantity' => $newQuantity]);

            return $movement;
        });
    }
}
