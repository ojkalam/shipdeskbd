<?php

use App\Enums\PurchaseOrderStatus;
use App\Enums\StockMovementType;
use App\Models\Plan;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\PurchaseOrder;
use App\Models\StockLevel;
use App\Models\StockMovement;
use App\Models\Subscription;
use App\Models\Warehouse;

function poSetup(): array
{
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $variant = ProductVariant::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'product_id' => Product::factory()->create(['tenant_id' => $admin->tenant_id])->id,
        'cost_price_paisa' => 0,
    ]);
    $warehouse = Warehouse::query()->firstOrFail();

    return [$admin, $variant, $warehouse];
}

test('an admin can create a purchase order', function () {
    [$admin, $variant, $warehouse] = poSetup();

    $response = $this->actingAs($admin)->post(route('purchase-orders.store'), [
        'warehouse_id' => $warehouse->id,
        'supplier_name' => 'Chawkbazar Wholesale',
        'items' => [
            ['product_variant_id' => $variant->id, 'quantity' => 40, 'unit_cost' => '350.50'],
        ],
    ]);

    $po = PurchaseOrder::query()->firstOrFail();
    $response->assertRedirect(route('purchase-orders.show', $po));

    expect($po->status)->toBe(PurchaseOrderStatus::Ordered)
        ->and($po->items)->toHaveCount(1)
        ->and($po->items->first()->unit_cost_paisa)->toBe(35050)
        ->and($po->totalPaisa())->toBe(40 * 35050);
});

test('receiving a purchase order increments stock exactly once', function () {
    [$admin, $variant, $warehouse] = poSetup();

    $this->actingAs($admin)->post(route('purchase-orders.store'), [
        'warehouse_id' => $warehouse->id,
        'supplier_name' => 'Supplier',
        'items' => [['product_variant_id' => $variant->id, 'quantity' => 25, 'unit_cost' => '100']],
    ]);

    $po = PurchaseOrder::query()->firstOrFail();

    $this->actingAs($admin)->post(route('purchase-orders.receive', $po))->assertRedirect();

    expect($po->fresh()->status)->toBe(PurchaseOrderStatus::Received);
    expect(StockLevel::query()->where('warehouse_id', $warehouse->id)->firstOrFail()->quantity)->toBe(25);

    $movement = StockMovement::query()->firstOrFail();
    expect($movement->type)->toBe(StockMovementType::Purchase)
        ->and($movement->reference_id)->toBe($po->id);

    // Cost price rolls forward from the PO.
    expect($variant->fresh()->cost_price_paisa)->toBe(10000);

    // Receiving again is rejected and does not double stock.
    $this->actingAs($admin)->post(route('purchase-orders.receive', $po))
        ->assertSessionHasErrors('status');

    expect(StockLevel::query()->where('warehouse_id', $warehouse->id)->firstOrFail()->quantity)->toBe(25);
    expect(StockMovement::query()->count())->toBe(1);
});

test('staff cannot create or receive purchase orders', function () {
    $staff = createTenantUser('staff');
    setTenant($staff->tenant()->firstOrFail());

    $this->actingAs($staff)->post(route('purchase-orders.store'), [
        'warehouse_id' => Warehouse::query()->firstOrFail()->id,
        'supplier_name' => 'X',
        'items' => [],
    ])->assertForbidden();

    $po = PurchaseOrder::factory()->create(['tenant_id' => $staff->tenant_id]);
    $this->actingAs($staff)->post(route('purchase-orders.receive', $po))->assertForbidden();
});

test('purchase order validation requires items and a tenant warehouse', function () {
    [$admin] = poSetup();

    $foreignWarehouse = Warehouse::factory()->create(); // other tenant

    $this->actingAs($admin)->post(route('purchase-orders.store'), [
        'warehouse_id' => $foreignWarehouse->id,
        'supplier_name' => 'X',
        'items' => [],
    ])->assertSessionHasErrors(['warehouse_id', 'items']);
});

test('creating POs beyond the monthly plan limit is blocked', function () {
    [$admin, $variant, $warehouse] = poSetup();

    $plan = Plan::factory()->create(['monthly_po_limit' => 1]);
    Subscription::factory()->create(['tenant_id' => $admin->tenant_id, 'plan_id' => $plan->id]);

    $payload = [
        'warehouse_id' => $warehouse->id,
        'supplier_name' => 'Supplier',
        'items' => [['product_variant_id' => $variant->id, 'quantity' => 1]],
    ];

    $this->actingAs($admin)->post(route('purchase-orders.store'), $payload);
    expect(PurchaseOrder::query()->count())->toBe(1);

    $this->actingAs($admin)->post(route('purchase-orders.store'), $payload)
        ->assertSessionHasErrors('plan_limit');

    expect(PurchaseOrder::query()->count())->toBe(1);
});

test('a cancelled purchase order cannot be received', function () {
    [$admin, $variant, $warehouse] = poSetup();

    $this->actingAs($admin)->post(route('purchase-orders.store'), [
        'warehouse_id' => $warehouse->id,
        'supplier_name' => 'Supplier',
        'items' => [['product_variant_id' => $variant->id, 'quantity' => 5]],
    ]);

    $po = PurchaseOrder::query()->firstOrFail();

    $this->actingAs($admin)->post(route('purchase-orders.cancel', $po))->assertRedirect();
    expect($po->fresh()->status)->toBe(PurchaseOrderStatus::Cancelled);

    $this->actingAs($admin)->post(route('purchase-orders.receive', $po))->assertSessionHasErrors('status');
    expect(StockMovement::query()->count())->toBe(0);
});
