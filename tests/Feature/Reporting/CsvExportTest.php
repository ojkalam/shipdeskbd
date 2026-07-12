<?php

use App\Enums\OrderStatus;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockLevel;
use App\Models\Warehouse;

function csvRows(string $content): array
{
    $lines = array_filter(explode("\n", trim($content)));

    return array_map('str_getcsv', $lines);
}

test('the orders export respects filters and row count equals the filtered query', function () {
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    Order::factory()->count(3)->create(['tenant_id' => $admin->tenant_id, 'status' => OrderStatus::Pending]);
    Order::factory()->count(2)->create([
        'tenant_id' => $admin->tenant_id,
        'status' => OrderStatus::Delivered,
        'delivered_at' => now(),
    ]);

    // Unfiltered: 5 rows + header.
    $all = $this->actingAs($admin)->get(route('exports.orders'));
    $all->assertOk();
    $all->assertHeader('content-type', 'text/csv; charset=UTF-8');

    $rows = csvRows($all->streamedContent());
    expect($rows)->toHaveCount(6)
        ->and($rows[0][0])->toBe('Order #');

    // Filtered by status.
    $pending = $this->actingAs($admin)->get(route('exports.orders', ['status' => 'pending']));
    expect(csvRows($pending->streamedContent()))->toHaveCount(4);
});

test('the inventory and customer exports contain the seeded rows', function () {
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $variant = ProductVariant::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'product_id' => Product::factory()->create(['tenant_id' => $admin->tenant_id, 'name' => 'Export Product'])->id,
        'sku' => 'EXP-1',
    ]);
    StockLevel::factory()->create([
        'warehouse_id' => Warehouse::query()->firstOrFail()->id,
        'tenant_id' => $admin->tenant_id,
        'product_variant_id' => $variant->id,
        'quantity' => 12,
    ]);

    Customer::factory()->create(['tenant_id' => $admin->tenant_id, 'name' => 'Export Customer', 'phone' => '01712345678']);

    $inventory = $this->actingAs($admin)->get(route('exports.inventory'));
    $inventoryRows = csvRows($inventory->streamedContent());
    expect($inventoryRows)->toHaveCount(2)
        ->and($inventoryRows[1][0])->toBe('Export Product')
        ->and($inventoryRows[1][2])->toBe('EXP-1')
        ->and($inventoryRows[1][4])->toBe('12');

    $customers = $this->actingAs($admin)->get(route('exports.customers'));
    $customerRows = csvRows($customers->streamedContent());
    expect($customerRows)->toHaveCount(2)
        ->and($customerRows[1][0])->toBe('Export Customer')
        ->and($customerRows[1][1])->toBe('01712345678');
});

test('exports are tenant isolated and require auth', function () {
    $adminA = createTenantUser('admin');
    $adminB = createTenantUser('admin');

    Order::factory()->create(['tenant_id' => $adminB->tenant_id, 'order_number' => 'SD-FOREIGN-9']);

    $csv = $this->actingAs($adminA)->get(route('exports.orders'))->streamedContent();
    expect($csv)->not->toContain('SD-FOREIGN-9');

    auth()->logout();
    $this->get(route('exports.orders'))->assertRedirect(route('login'));
});
