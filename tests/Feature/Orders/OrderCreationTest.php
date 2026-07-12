<?php

use App\Actions\Inventory\AdjustStock;
use App\Enums\OrderStatus;
use App\Enums\StockMovementType;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Subscription;
use App\Models\Warehouse;

function orderSetup(string $role = 'staff'): array
{
    $user = createTenantUser($role);
    setTenant($user->tenant()->firstOrFail());

    $variant = ProductVariant::factory()->create([
        'tenant_id' => $user->tenant_id,
        'product_id' => Product::factory()->create(['tenant_id' => $user->tenant_id])->id,
        'selling_price_paisa' => 120000, // ৳1200
    ]);
    $warehouse = Warehouse::query()->firstOrFail();

    app(AdjustStock::class)->handle($variant, $warehouse, 50, StockMovementType::Adjustment);

    return [$user, $variant, $warehouse];
}

test('staff can create a manual COD order with computed totals', function () {
    [$user, $variant, $warehouse] = orderSetup();

    $response = $this->actingAs($user)->post(route('orders.store'), [
        'customer' => [
            'name' => 'Nasrin Akter',
            'phone' => '+8801711112222',
            'address_line' => 'House 1, Road 2',
            'city' => 'Dhaka',
        ],
        'warehouse_id' => $warehouse->id,
        'payment_method' => 'cod',
        'delivery_charge' => '60',
        'discount' => '100',
        'items' => [
            ['product_variant_id' => $variant->id, 'quantity' => 2],
        ],
    ]);

    $order = Order::query()->firstOrFail();
    $response->assertRedirect(route('orders.show', $order));

    expect($order->status)->toBe(OrderStatus::Pending)
        ->and($order->subtotal_paisa)->toBe(240000)
        ->and($order->delivery_charge_paisa)->toBe(6000)
        ->and($order->discount_paisa)->toBe(10000)
        ->and($order->total_paisa)->toBe(236000)
        ->and($order->cod_amount_paisa)->toBe(236000)
        ->and($order->ship_phone)->toBe('01711112222')
        ->and($order->items()->count())->toBe(1);

    // Customer created by phone.
    expect(Customer::query()->where('phone', '01711112222')->exists())->toBeTrue();

    // Stock untouched until approval.
    expect($variant->fresh()->totalStock())->toBe(50);
});

test('creating an order for an existing phone attaches to that customer', function () {
    [$user, $variant, $warehouse] = orderSetup();

    $existing = Customer::factory()->create([
        'tenant_id' => $user->tenant_id,
        'phone' => '01755556666',
    ]);

    $this->actingAs($user)->post(route('orders.store'), [
        'customer' => ['name' => 'Whatever Name', 'phone' => '01755556666'],
        'warehouse_id' => $warehouse->id,
        'payment_method' => 'cod',
        'items' => [['product_variant_id' => $variant->id, 'quantity' => 1]],
    ]);

    expect(Order::query()->firstOrFail()->customer_id)->toBe($existing->id)
        ->and(Customer::query()->count())->toBe(1);
});

test('prepaid orders carry no COD amount', function () {
    [$user, $variant, $warehouse] = orderSetup();

    $this->actingAs($user)->post(route('orders.store'), [
        'customer' => ['name' => 'X', 'phone' => '01712341234'],
        'warehouse_id' => $warehouse->id,
        'payment_method' => 'prepaid',
        'items' => [['product_variant_id' => $variant->id, 'quantity' => 1, 'unit_price' => '999.50']],
    ]);

    $order = Order::query()->firstOrFail();

    expect($order->cod_amount_paisa)->toBe(0)
        ->and($order->subtotal_paisa)->toBe(99950); // price override respected
});

test('order creation validates required fields and tenant ownership', function () {
    [$user] = orderSetup();

    // Missing items + bad phone.
    $this->actingAs($user)->post(route('orders.store'), [
        'customer' => ['name' => 'X', 'phone' => '999'],
        'warehouse_id' => 999999,
        'payment_method' => 'cod',
        'items' => [],
    ])->assertSessionHasErrors(['customer.phone', 'warehouse_id', 'items']);

    // Another tenant's variant is rejected.
    $foreignVariant = ProductVariant::factory()->create();
    $warehouse = Warehouse::query()->firstOrFail();

    $this->actingAs($user)->post(route('orders.store'), [
        'customer' => ['name' => 'X', 'phone' => '01712341234'],
        'warehouse_id' => $warehouse->id,
        'payment_method' => 'cod',
        'items' => [['product_variant_id' => $foreignVariant->id, 'quantity' => 1]],
    ])->assertSessionHasErrors(['items.0.product_variant_id']);

    expect(Order::withoutGlobalScopes()->count())->toBe(0);
});

test('orders beyond the monthly plan limit are blocked', function () {
    [$user, $variant, $warehouse] = orderSetup();

    $plan = Plan::factory()->create(['monthly_order_limit' => 1]);
    Subscription::factory()->create(['tenant_id' => $user->tenant_id, 'plan_id' => $plan->id]);

    $payload = [
        'customer' => ['name' => 'X', 'phone' => '01712341234'],
        'warehouse_id' => $warehouse->id,
        'payment_method' => 'cod',
        'items' => [['product_variant_id' => $variant->id, 'quantity' => 1]],
    ];

    $this->actingAs($user)->post(route('orders.store'), $payload);
    expect(Order::query()->count())->toBe(1);

    $this->actingAs($user)->post(route('orders.store'), $payload)
        ->assertSessionHasErrors('plan_limit');

    expect(Order::query()->count())->toBe(1);
});

test('guests cannot create orders', function () {
    $this->post(route('orders.store'), [])->assertRedirect(route('login'));
});
