<?php

use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Shipment;
use App\Models\StockLevel;
use App\Models\Warehouse;
use App\Services\Reporting\DashboardMetrics;

test('dashboard KPI numbers match the seeded fixture', function () {
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());
    $tenant = $admin->tenant()->firstOrFail();
    $tenantId = $admin->tenant_id;

    // 2 orders today (1 delivered today with revenue), 1 order 10 days ago (delivered), 1 pending.
    Order::factory()->create([
        'tenant_id' => $tenantId,
        'status' => OrderStatus::Delivered,
        'delivered_at' => now(),
        'total_paisa' => 100000,
    ]);
    Order::factory()->create(['tenant_id' => $tenantId, 'status' => OrderStatus::Pending]);
    Order::factory()->create([
        'tenant_id' => $tenantId,
        'status' => OrderStatus::Delivered,
        'created_at' => now()->subDays(10),
        'delivered_at' => now()->subDays(10),
        'total_paisa' => 50000,
    ]);

    // Shipments: 3 delivered, 1 returned → 75% success.
    $order = Order::query()->firstOrFail();
    foreach ([ShipmentStatus::Delivered, ShipmentStatus::Delivered, ShipmentStatus::Delivered, ShipmentStatus::Returned] as $status) {
        Shipment::factory()->booked()->create([
            'tenant_id' => $tenantId,
            'order_id' => $order->id,
            'status' => $status,
            'courier' => 'steadfast',
        ]);
    }

    // Low stock: quantity 2 <= threshold 5.
    $variant = ProductVariant::factory()->create([
        'tenant_id' => $tenantId,
        'product_id' => Product::factory()->create(['tenant_id' => $tenantId])->id,
        'low_stock_threshold' => 5,
    ]);
    StockLevel::factory()->create([
        'warehouse_id' => Warehouse::query()->firstOrFail()->id,
        'tenant_id' => $tenantId,
        'product_variant_id' => $variant->id,
        'quantity' => 2,
    ]);

    $kpis = app(DashboardMetrics::class)->kpis($tenant);

    expect($kpis['orders']['today'])->toBe(2)
        ->and($kpis['orders']['30d'])->toBe(3)
        ->and($kpis['revenue_paisa']['today'])->toBe(100000)
        ->and($kpis['revenue_paisa']['30d'])->toBe(150000)
        ->and($kpis['pending_approvals'])->toBe(1)
        ->and($kpis['low_stock_count'])->toBe(1)
        ->and($kpis['delivery_success_rate'])->toBe(0.75);

    $steadfast = collect($kpis['courier_performance'])->firstWhere('courier', 'steadfast');
    expect($steadfast['total'])->toBe(4)
        ->and($steadfast['delivered'])->toBe(3)
        ->and($steadfast['success_rate'])->toBe(0.75);

    // The dashboard page renders the numbers.
    $this->actingAs($admin)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('75.0%')
        ->assertSee('Steadfast');
});

test('chart endpoints return cached JSON series', function () {
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    Order::factory()->count(2)->create(['tenant_id' => $admin->tenant_id, 'channel' => 'manual']);
    Order::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'channel' => 'api',
        'status' => OrderStatus::Delivered,
        'delivered_at' => now(),
        'total_paisa' => 25000,
    ]);

    $orders = $this->actingAs($admin)->getJson(route('dashboard.charts.orders'));
    $orders->assertOk()->assertJsonStructure(['labels', 'orders', 'revenue']);

    expect(count($orders->json('labels')))->toBe(30)
        ->and(array_sum($orders->json('orders')))->toBe(3)
        ->and(array_sum($orders->json('revenue')))->toEqualWithDelta(250.0, 0.001);

    $channels = $this->actingAs($admin)->getJson(route('dashboard.charts.channels'));
    $channels->assertOk()->assertJson(['manual' => 2, 'api' => 1]);
});

test('metrics are tenant isolated', function () {
    $adminA = createTenantUser('admin');
    $adminB = createTenantUser('admin');

    Order::factory()->count(5)->create(['tenant_id' => $adminB->tenant_id]);

    setTenant($adminA->tenant()->firstOrFail());
    $kpis = app(DashboardMetrics::class)->kpis($adminA->tenant()->firstOrFail());

    expect($kpis['orders']['30d'])->toBe(0);
});
