<?php

use App\Actions\Inventory\AdjustStock;
use App\Actions\Orders\TransitionOrderStatus;
use App\Enums\OrderStatus;
use App\Enums\StockMovementType;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockLevel;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\Inventory\InsufficientStockException;
use App\Services\Orders\InvalidOrderTransitionException;
use Spatie\Activitylog\Models\Activity;

/**
 * @return array{0: User, 1: Order, 2: ProductVariant, 3: Warehouse}
 */
function machineSetup(int $stock = 50, int $quantity = 2): array
{
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $variant = ProductVariant::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'product_id' => Product::factory()->create(['tenant_id' => $admin->tenant_id])->id,
    ]);
    $warehouse = Warehouse::query()->firstOrFail();

    if ($stock > 0) {
        app(AdjustStock::class)->handle($variant, $warehouse, $stock, StockMovementType::Adjustment);
    }

    $order = Order::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'warehouse_id' => $warehouse->id,
    ]);

    OrderItem::factory()->forVariant($variant)->create([
        'tenant_id' => $admin->tenant_id,
        'order_id' => $order->id,
        'quantity' => $quantity,
    ]);

    return [$admin, $order, $variant, $warehouse];
}

function stockAt(Warehouse $warehouse, ProductVariant $variant): int
{
    return (int) StockLevel::withoutGlobalScopes()
        ->where('warehouse_id', $warehouse->id)
        ->where('product_variant_id', $variant->id)
        ->value('quantity');
}

test('the full happy path updates stock exactly once', function () {
    [$admin, $order, $variant, $warehouse] = machineSetup();

    $transition = app(TransitionOrderStatus::class);

    $order = $transition->handle($order, OrderStatus::Approved, userId: $admin->id);
    expect($order->status)->toBe(OrderStatus::Approved)
        ->and($order->approved_at)->not->toBeNull()
        ->and(stockAt($warehouse, $variant))->toBe(48);

    foreach ([OrderStatus::Packed, OrderStatus::Shipped, OrderStatus::Delivered] as $status) {
        $order = $transition->handle($order, $status, userId: $admin->id);
    }

    expect($order->status)->toBe(OrderStatus::Delivered)
        ->and(stockAt($warehouse, $variant))->toBe(48); // decremented exactly once
});

test('invalid transitions are rejected', function (string $from, string $to) {
    [, $order] = machineSetup();
    $order->update(['status' => $from]);

    expect(fn () => app(TransitionOrderStatus::class)->handle($order, OrderStatus::from($to)))
        ->toThrow(InvalidOrderTransitionException::class);
})->with([
    'pending → shipped' => ['pending', 'shipped'],
    'pending → delivered' => ['pending', 'delivered'],
    'approved → delivered' => ['approved', 'delivered'],
    'delivered → cancelled' => ['delivered', 'cancelled'],
    'cancelled → approved' => ['cancelled', 'approved'],
    'returned → pending' => ['returned', 'pending'],
]);

test('cancelling an approved order restores stock', function () {
    [$admin, $order, $variant, $warehouse] = machineSetup();

    $transition = app(TransitionOrderStatus::class);
    $order = $transition->handle($order, OrderStatus::Approved, userId: $admin->id);
    expect(stockAt($warehouse, $variant))->toBe(48);

    $order = $transition->handle($order, OrderStatus::Cancelled, userId: $admin->id);

    expect($order->status)->toBe(OrderStatus::Cancelled)
        ->and(stockAt($warehouse, $variant))->toBe(50);
});

test('cancelling a pending order does not touch stock', function () {
    [$admin, $order, $variant, $warehouse] = machineSetup();

    app(TransitionOrderStatus::class)->handle($order, OrderStatus::Cancelled, userId: $admin->id);

    expect(stockAt($warehouse, $variant))->toBe(50);
});

test('a return restores stock to the chosen warehouse', function () {
    [$admin, $order, $variant, $warehouse] = machineSetup();
    $returnsWarehouse = Warehouse::factory()->create(['tenant_id' => $admin->tenant_id, 'name' => 'Returns Depot']);

    $transition = app(TransitionOrderStatus::class);
    foreach ([OrderStatus::Approved, OrderStatus::Packed, OrderStatus::Shipped] as $status) {
        $order = $transition->handle($order, $status, userId: $admin->id);
    }
    expect(stockAt($warehouse, $variant))->toBe(48);

    $order = $transition->handle($order, OrderStatus::Returned, $returnsWarehouse, $admin->id);

    expect($order->status)->toBe(OrderStatus::Returned)
        ->and(stockAt($warehouse, $variant))->toBe(48)
        ->and(stockAt($returnsWarehouse, $variant))->toBe(2);
});

test('approval fails when stock is insufficient and the order stays pending', function () {
    [, $order, $variant, $warehouse] = machineSetup(stock: 1, quantity: 2);

    expect(fn () => app(TransitionOrderStatus::class)->handle($order, OrderStatus::Approved))
        ->toThrow(InsufficientStockException::class);

    expect($order->fresh()->status)->toBe(OrderStatus::Pending)
        ->and(stockAt($warehouse, $variant))->toBe(1);
});

test('staff cannot approve orders but admins can (HTTP)', function () {
    [$admin, $order] = machineSetup();
    $staff = createTenantUser('staff', $admin->tenant()->firstOrFail());

    $this->actingAs($staff)->post(route('orders.transition', $order), [
        'status' => 'approved',
    ])->assertForbidden();

    expect($order->fresh()->status)->toBe(OrderStatus::Pending);

    $this->actingAs($admin)->post(route('orders.transition', $order), [
        'status' => 'approved',
    ])->assertRedirect();

    expect($order->fresh()->status)->toBe(OrderStatus::Approved);
});

test('staff can move an approved order forward', function () {
    [$admin, $order] = machineSetup();
    $staff = createTenantUser('staff', $admin->tenant()->firstOrFail());

    app(TransitionOrderStatus::class)->handle($order, OrderStatus::Approved, userId: $admin->id);

    $this->actingAs($staff)->post(route('orders.transition', $order), [
        'status' => 'packed',
    ])->assertRedirect();

    expect($order->fresh()->status)->toBe(OrderStatus::Packed);
});

test('an invalid transition over HTTP shows an error instead of crashing', function () {
    [$admin, $order] = machineSetup();

    $this->actingAs($admin)->post(route('orders.transition', $order), [
        'status' => 'delivered',
    ])->assertSessionHasErrors('status');

    expect($order->fresh()->status)->toBe(OrderStatus::Pending);
});

test('order mutations are recorded in the activity log', function () {
    [$admin, $order] = machineSetup();

    $this->actingAs($admin)->post(route('orders.transition', $order), ['status' => 'approved']);

    $activity = Activity::query()
        ->where('subject_type', $order->getMorphClass())
        ->where('subject_id', $order->id)
        ->where('log_name', 'order')
        ->latest('id')
        ->first();

    expect($activity)->not->toBeNull()
        ->and($activity->attribute_changes['attributes']['status'] ?? null)->toBe('approved');
});

test('cross-tenant order access and transition are blocked', function () {
    [, $order] = machineSetup();

    auth()->logout();
    $outsider = createTenantUser('admin');

    $this->actingAs($outsider)->get(route('orders.show', $order))->assertNotFound();
    $this->actingAs($outsider)->post(route('orders.transition', $order), ['status' => 'approved'])->assertNotFound();
});
