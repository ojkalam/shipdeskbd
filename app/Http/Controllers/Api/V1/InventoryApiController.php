<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Inventory\AdjustStock;
use App\Enums\StockMovementType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BulkInventoryRequest;
use App\Models\ProductVariant;
use App\Models\StockLevel;
use App\Models\Warehouse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventoryApiController extends Controller
{
    /**
     * Stock levels per SKU/warehouse (GET /api/v1/inventory).
     */
    public function index(Request $request): JsonResponse
    {
        $levels = StockLevel::query()
            ->with(['variant:id,sku', 'warehouse:id,name'])
            ->when($request->filled('sku'), function ($query) use ($request) {
                $query->whereHas('variant', fn ($q) => $q->where('sku', $request->string('sku')->value()));
            })
            ->orderBy('id')
            ->paginate(min(200, max(1, $request->integer('per_page', 100))));

        return response()->json([
            'data' => collect($levels->items())->map(fn (StockLevel $level) => [
                'sku' => $level->variant?->sku,
                'warehouse_id' => $level->warehouse_id,
                'warehouse' => $level->warehouse?->name,
                'quantity' => $level->quantity,
            ]),
            'meta' => [
                'current_page' => $levels->currentPage(),
                'last_page' => $levels->lastPage(),
                'total' => $levels->total(),
            ],
        ]);
    }

    /**
     * Bulk set absolute stock quantities by SKU (POST /api/v1/inventory/bulk).
     * The difference against the current level is written to the ledger.
     */
    public function bulk(BulkInventoryRequest $request, AdjustStock $adjustStock): JsonResponse
    {
        $defaultWarehouseId = Warehouse::query()->where('is_default', true)->value('id')
            ?? Warehouse::query()->orderBy('id')->value('id');

        $applied = 0;
        $unchanged = 0;

        foreach ($request->validated('levels') as $row) {
            $variant = ProductVariant::query()->where('sku', $row['sku'])->firstOrFail();
            $warehouse = Warehouse::query()->findOrFail($row['warehouse_id'] ?? $defaultWarehouseId);

            $current = (int) StockLevel::query()
                ->where('warehouse_id', $warehouse->id)
                ->where('product_variant_id', $variant->id)
                ->value('quantity');

            $delta = ((int) $row['quantity']) - $current;

            if ($delta === 0) {
                $unchanged++;

                continue;
            }

            $adjustStock->handle(
                $variant,
                $warehouse,
                $delta,
                StockMovementType::Adjustment,
                note: 'API inventory sync',
            );

            $applied++;
        }

        return response()->json(['applied' => $applied, 'unchanged' => $unchanged]);
    }
}
