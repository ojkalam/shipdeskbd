<?php

use App\Actions\Orders\TransitionOrderStatus;
use App\Enums\OrderChannel;
use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Models\Expense;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Shipment;
use App\Services\Accounting\ProfitabilityReport;

test('the channel profitability report matches hand-computed fixture numbers', function () {
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());
    $tenantId = $admin->tenant_id;

    $variant = ProductVariant::factory()->create([
        'tenant_id' => $tenantId,
        'product_id' => Product::factory()->create(['tenant_id' => $tenantId])->id,
        'cost_price_paisa' => 40000, // ৳400 cost
    ]);

    // --- Manual channel: 2 delivered orders of ৳1500 each; 2 units each @ ৳400 COGS; fee ৳60 each.
    foreach (range(1, 2) as $i) {
        $order = Order::factory()->create([
            'tenant_id' => $tenantId,
            'channel' => OrderChannel::Manual,
            'status' => OrderStatus::Delivered,
            'delivered_at' => now(),
            'total_paisa' => 150000,
        ]);
        OrderItem::factory()->forVariant($variant)->create([
            'tenant_id' => $tenantId,
            'order_id' => $order->id,
            'quantity' => 2,
        ]);
        Shipment::factory()->booked()->create([
            'tenant_id' => $tenantId,
            'order_id' => $order->id,
            'status' => ShipmentStatus::Delivered,
            'delivery_fee_paisa' => 6000,
        ]);
    }

    // --- A woocommerce delivered order with no shipment fee and 1 unit.
    $wooOrder = Order::factory()->create([
        'tenant_id' => $tenantId,
        'channel' => OrderChannel::WooCommerce,
        'status' => OrderStatus::Delivered,
        'delivered_at' => now(),
        'total_paisa' => 200000, // ৳2000
    ]);
    OrderItem::factory()->forVariant($variant)->create([
        'tenant_id' => $tenantId,
        'order_id' => $wooOrder->id,
        'quantity' => 1,
    ]);

    // --- Noise that must be excluded: pending order this month + delivered last month.
    Order::factory()->create([
        'tenant_id' => $tenantId,
        'channel' => OrderChannel::Manual,
        'status' => OrderStatus::Pending,
        'total_paisa' => 999999,
    ]);
    Order::factory()->create([
        'tenant_id' => $tenantId,
        'channel' => OrderChannel::Manual,
        'status' => OrderStatus::Delivered,
        'delivered_at' => now()->subMonths(2),
        'total_paisa' => 888888,
    ]);

    // --- Expenses: manual-channel ৳500, general ৳300.
    Expense::factory()->create(['tenant_id' => $tenantId, 'channel' => 'manual', 'amount_paisa' => 50000]);
    Expense::factory()->create(['tenant_id' => $tenantId, 'channel' => null, 'amount_paisa' => 30000]);

    $report = app(ProfitabilityReport::class)->forMonth(now());

    $manual = $report['channels']['manual'];
    // revenue 2×1500=3000; COGS 2 orders × 2 units × 400 = 1600; fees 2×60=120; expenses 500
    expect($manual['orders'])->toBe(2)
        ->and($manual['revenue_paisa'])->toBe(300000)
        ->and($manual['cogs_paisa'])->toBe(160000)
        ->and($manual['delivery_fees_paisa'])->toBe(12000)
        ->and($manual['expenses_paisa'])->toBe(50000)
        ->and($manual['profit_paisa'])->toBe(300000 - 160000 - 12000 - 50000);

    $woo = $report['channels']['woocommerce'];
    expect($woo['revenue_paisa'])->toBe(200000)
        ->and($woo['cogs_paisa'])->toBe(40000)
        ->and($woo['profit_paisa'])->toBe(160000);

    expect($report['general_expenses_paisa'])->toBe(30000);

    // Totals: revenue 5000; COGS 2000; fees 120; expenses 800 → profit ৳2080.
    expect($report['totals']['revenue_paisa'])->toBe(500000)
        ->and($report['totals']['cogs_paisa'])->toBe(200000)
        ->and($report['totals']['delivery_fees_paisa'])->toBe(12000)
        ->and($report['totals']['expenses_paisa'])->toBe(80000)
        ->and($report['totals']['profit_paisa'])->toBe(208000);
});

test('the profitability page renders for admins and is forbidden for staff', function () {
    $admin = createTenantUser('admin');

    $this->actingAs($admin)->get(route('reports.profitability'))
        ->assertOk()
        ->assertSee('Channel Profitability');

    $staff = createTenantUser('staff', $admin->tenant()->firstOrFail());
    $this->actingAs($staff)->get(route('reports.profitability'))->assertForbidden();
});

test('expenses can be created and deleted with validation', function () {
    $admin = createTenantUser('admin');

    $this->actingAs($admin)->post(route('expenses.store'), [
        'category' => 'Facebook Ads',
        'channel' => 'woocommerce',
        'amount' => '2500.50',
        'spent_on' => now()->toDateString(),
    ])->assertRedirect();

    setTenant($admin->tenant()->firstOrFail());
    $expense = Expense::query()->firstOrFail();

    expect($expense->amount_paisa)->toBe(250050)
        ->and($expense->channel)->toBe('woocommerce');

    // Validation failure.
    $this->actingAs($admin)->post(route('expenses.store'), [
        'category' => '',
        'amount' => '-5',
        'spent_on' => 'not-a-date',
    ])->assertSessionHasErrors(['category', 'amount', 'spent_on']);

    // Delete + isolation: another tenant cannot delete it.
    auth()->logout();
    $foreignAdmin = createTenantUser('admin');
    $this->actingAs($foreignAdmin)->delete(route('expenses.destroy', $expense))->assertNotFound();

    $this->actingAs($admin)->delete(route('expenses.destroy', $expense))->assertRedirect();
    expect(Expense::withoutGlobalScopes()->count())->toBe(0);
});

test('the delivered_at timestamp is stamped by the state machine', function () {
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $order = Order::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'status' => OrderStatus::Shipped,
    ]);

    app(TransitionOrderStatus::class)->handle($order, OrderStatus::Delivered);

    expect($order->fresh()->delivered_at)->not->toBeNull();
});
