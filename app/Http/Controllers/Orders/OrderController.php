<?php

namespace App\Http\Controllers\Orders;

use App\Actions\Orders\CreateOrder;
use App\Actions\Orders\TransitionOrderStatus;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Orders\StoreOrderRequest;
use App\Http\Requests\Orders\TransitionOrderRequest;
use App\Models\CourierAccount;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\Fraud\FraudScoreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Order::class);

        $orders = Order::query()
            ->with(['customer', 'assignee'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q')->value().'%';
                $query->where(function ($query) use ($term) {
                    $query->where('order_number', 'ilike', $term)
                        ->orWhere('ship_name', 'ilike', $term)
                        ->orWhere('ship_phone', 'like', $term);
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->value()))
            ->when($request->filled('channel'), fn ($q) => $q->where('channel', $request->string('channel')->value()))
            ->when($request->filled('assignee'), fn ($q) => $q->where('assignee_id', $request->integer('assignee')))
            ->when($request->boolean('mine'), fn ($q) => $q->where('assignee_id', $request->user()->id))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('to')))
            ->when($request->filled('customer_tag'), function ($query) use ($request) {
                $query->whereHas('customer', fn ($q) => $q->whereJsonContains('tags', $request->string('customer_tag')->value()));
            })
            ->when($request->filled('courier'), function ($query) use ($request) {
                $query->whereHas('shipments', fn ($q) => $q->where('courier', $request->string('courier')->value()));
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'members' => User::query()->where('is_active', true)->orderBy('name')->get(),
            'courierAccounts' => CourierAccount::query()->where('is_active', true)->get(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Order::class);

        return view('orders.create', [
            'variants' => ProductVariant::query()->with('product')->where('is_active', true)->get(),
            'warehouses' => Warehouse::query()->orderBy('name')->get(),
            'members' => User::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreOrderRequest $request, CreateOrder $createOrder): RedirectResponse
    {
        $validated = $request->validated();

        $order = $createOrder->handle($request->user()->tenant()->firstOrFail(), [
            'customer' => $validated['customer'],
            'warehouse_id' => (int) $validated['warehouse_id'],
            'assignee_id' => $validated['assignee_id'] ?? null,
            'payment_method' => $validated['payment_method'],
            'delivery_charge_paisa' => (int) round(((float) ($validated['delivery_charge'] ?? 0)) * 100),
            'discount_paisa' => (int) round(((float) ($validated['discount'] ?? 0)) * 100),
            'notes' => $validated['notes'] ?? null,
            'source_ip' => $request->ip(),
            'items' => array_map(fn (array $item) => [
                'product_variant_id' => (int) $item['product_variant_id'],
                'quantity' => (int) $item['quantity'],
                ...(isset($item['unit_price']) && $item['unit_price'] !== ''
                    ? ['unit_price_paisa' => (int) round(((float) $item['unit_price']) * 100)]
                    : []),
            ], $validated['items']),
        ]);

        return redirect()->route('orders.show', $order)->with('status', 'order-created');
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $fraudScore = $order->status === OrderStatus::Pending
            ? app(FraudScoreService::class)->score($order->ship_phone)
            : null;

        $duplicates = $order->status === OrderStatus::Pending
            ? Order::query()
                ->whereKeyNot($order->id)
                ->where('ship_phone', $order->ship_phone)
                ->whereNot('status', OrderStatus::Cancelled)
                ->where('created_at', '>=', now()->subHours((int) config('fraud.duplicate_window_hours')))
                ->whereBetween('total_paisa', [
                    (int) round($order->total_paisa * (1 - (float) config('fraud.duplicate_total_tolerance'))),
                    (int) round($order->total_paisa * (1 + (float) config('fraud.duplicate_total_tolerance'))),
                ])
                ->latest()
                ->get()
            : collect();

        return view('orders.show', [
            'fraudScore' => $fraudScore,
            'duplicates' => $duplicates,
            'order' => $order->load(['customer', 'warehouse', 'assignee', 'items.variant.product', 'shipments']),
            'activities' => Activity::query()
                ->where('subject_type', $order->getMorphClass())
                ->where('subject_id', $order->id)
                ->with('causer')
                ->latest()
                ->get(),
            'warehouses' => Warehouse::query()->orderBy('name')->get(),
            'members' => User::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function transition(TransitionOrderRequest $request, Order $order, TransitionOrderStatus $transition): RedirectResponse
    {
        $target = OrderStatus::from($request->string('status')->value());

        $restoreWarehouse = $request->filled('restore_warehouse_id')
            ? Warehouse::query()->findOrFail($request->integer('restore_warehouse_id'))
            : null;

        $transition->handle($order, $target, $restoreWarehouse, $request->user()->id);

        return back()->with('status', 'order-transitioned');
    }

    public function assign(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('assign', $order);

        $validated = $request->validate([
            'assignee_id' => [
                'nullable',
                Rule::exists('users', 'id')
                    ->where('tenant_id', $request->user()->tenant_id)
                    ->where('is_active', true),
            ],
        ]);

        $order->update(['assignee_id' => $validated['assignee_id'] ?? null]);

        return back()->with('status', 'order-assigned');
    }
}
