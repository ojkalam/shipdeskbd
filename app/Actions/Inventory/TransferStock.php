<?php

namespace App\Actions\Inventory;

use App\Enums\StockMovementType;
use App\Models\ProductVariant;
use App\Models\Warehouse;
use App\Services\Inventory\InsufficientStockException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TransferStock
{
    public function __construct(protected AdjustStock $adjustStock) {}

    /**
     * Move stock between warehouses atomically: both ledger rows (out + in)
     * commit together or not at all.
     *
     * @throws InsufficientStockException
     */
    public function handle(
        ProductVariant $variant,
        Warehouse $from,
        Warehouse $to,
        int $quantity,
        ?string $note = null,
        ?int $userId = null,
    ): void {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Transfer quantity must be at least 1.');
        }

        if ($from->id === $to->id) {
            throw new InvalidArgumentException('Cannot transfer stock to the same warehouse.');
        }

        DB::transaction(function () use ($variant, $from, $to, $quantity, $note, $userId): void {
            $this->adjustStock->handle(
                $variant, $from, -$quantity, StockMovementType::TransferOut,
                note: $note ?? "Transfer to {$to->name}", userId: $userId,
            );

            $this->adjustStock->handle(
                $variant, $to, $quantity, StockMovementType::TransferIn,
                note: $note ?? "Transfer from {$from->name}", userId: $userId,
            );
        });
    }
}
