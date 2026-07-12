<?php

namespace App\Http\Controllers\Inventory;

use App\Actions\Inventory\AdjustStock;
use App\Actions\Inventory\TransferStock;
use App\Enums\StockMovementType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\AdjustStockRequest;
use App\Http\Requests\Inventory\TransferStockRequest;
use App\Models\ProductVariant;
use App\Models\StockLevel;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $levels = StockLevel::query()
            ->with(['warehouse', 'variant.product'])
            ->when($request->filled('warehouse'), fn ($query) => $query->where('warehouse_id', $request->integer('warehouse')))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q')->value().'%';
                $query->whereHas('variant', function ($q) use ($term) {
                    $q->where('sku', 'ilike', $term)
                        ->orWhereHas('product', fn ($p) => $p->where('name', 'ilike', $term));
                });
            })
            ->when($request->boolean('low_stock'), function ($query) {
                $query->whereHas('variant', fn ($q) => $q->whereColumn('stock_levels.quantity', '<=', 'product_variants.low_stock_threshold'));
            })
            ->orderBy('id')
            ->paginate(50)
            ->withQueryString();

        return view('inventory.index', [
            'levels' => $levels,
            'warehouses' => Warehouse::query()->orderBy('name')->get(),
            'variants' => ProductVariant::query()->with('product')->where('is_active', true)->get(),
        ]);
    }

    public function adjust(AdjustStockRequest $request, AdjustStock $adjustStock): RedirectResponse
    {
        $adjustStock->handle(
            ProductVariant::query()->findOrFail($request->integer('product_variant_id')),
            Warehouse::query()->findOrFail($request->integer('warehouse_id')),
            $request->integer('quantity'),
            StockMovementType::Adjustment,
            note: $request->string('note')->value() ?: null,
            userId: $request->user()->id,
        );

        return back()->with('status', 'stock-adjusted');
    }

    public function transfer(TransferStockRequest $request, TransferStock $transferStock): RedirectResponse
    {
        $transferStock->handle(
            ProductVariant::query()->findOrFail($request->integer('product_variant_id')),
            Warehouse::query()->findOrFail($request->integer('from_warehouse_id')),
            Warehouse::query()->findOrFail($request->integer('to_warehouse_id')),
            $request->integer('quantity'),
            note: $request->string('note')->value() ?: null,
            userId: $request->user()->id,
        );

        return back()->with('status', 'stock-transferred');
    }
}
