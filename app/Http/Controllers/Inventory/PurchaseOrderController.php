<?php

namespace App\Http\Controllers\Inventory;

use App\Actions\Inventory\CreatePurchaseOrder;
use App\Actions\Inventory\ReceivePurchaseOrder;
use App\Enums\PurchaseOrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\StorePurchaseOrderRequest;
use App\Models\ProductVariant;
use App\Models\PurchaseOrder;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use InvalidArgumentException;

class PurchaseOrderController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', PurchaseOrder::class);

        $purchaseOrders = PurchaseOrder::query()
            ->with('warehouse')
            ->withCount('items')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->value()))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('purchase-orders.index', ['purchaseOrders' => $purchaseOrders]);
    }

    public function create(): View
    {
        Gate::authorize('create', PurchaseOrder::class);

        return view('purchase-orders.create', [
            'warehouses' => Warehouse::query()->orderBy('name')->get(),
            'variants' => ProductVariant::query()->with('product')->where('is_active', true)->get(),
        ]);
    }

    public function store(StorePurchaseOrderRequest $request, CreatePurchaseOrder $createPurchaseOrder): RedirectResponse
    {
        $purchaseOrder = $createPurchaseOrder->handle($request->user(), $request->validated());

        return redirect()->route('purchase-orders.show', $purchaseOrder)->with('status', 'po-created');
    }

    public function show(PurchaseOrder $purchaseOrder): View
    {
        Gate::authorize('view', $purchaseOrder);

        return view('purchase-orders.show', [
            'purchaseOrder' => $purchaseOrder->load(['warehouse', 'items.variant.product']),
        ]);
    }

    public function receive(Request $request, PurchaseOrder $purchaseOrder, ReceivePurchaseOrder $receivePurchaseOrder): RedirectResponse
    {
        Gate::authorize('receive', $purchaseOrder);

        try {
            $receivePurchaseOrder->handle($purchaseOrder, $request->user()->id);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return back()->with('status', 'po-received');
    }

    public function cancel(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        Gate::authorize('cancel', $purchaseOrder);

        if ($purchaseOrder->status !== PurchaseOrderStatus::Ordered) {
            return back()->withErrors(['status' => 'Only ordered purchase orders can be cancelled.']);
        }

        $purchaseOrder->update(['status' => PurchaseOrderStatus::Cancelled]);

        return back()->with('status', 'po-cancelled');
    }
}
