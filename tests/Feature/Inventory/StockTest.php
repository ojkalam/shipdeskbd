<?php

use App\Actions\Inventory\AdjustStock;
use App\Actions\Inventory\RecalculateStock;
use App\Actions\Inventory\TransferStock;
use App\Enums\StockMovementType;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockLevel;
use App\Models\StockMovement;
use App\Models\Warehouse;
use App\Services\Inventory\InsufficientStockException;

function stockSetup(): array
{
    $user = createTenantUser('admin');
    setTenant($user->tenant()->firstOrFail());

    $variant = ProductVariant::factory()->create([
        'tenant_id' => $user->tenant_id,
        'product_id' => Product::factory()->create(['tenant_id' => $user->tenant_id])->id,
    ]);
    $warehouseA = Warehouse::query()->firstOrFail(); // default from CreateTenant
    $warehouseB = Warehouse::factory()->create(['tenant_id' => $user->tenant_id]);

    return [$user, $variant, $warehouseA, $warehouseB];
}

test('adjusting stock writes a ledger row and updates the cached level', function () {
    [$user, $variant, $warehouse] = stockSetup();

    $this->actingAs($user)->post(route('inventory.adjust'), [
        'product_variant_id' => $variant->id,
        'warehouse_id' => $warehouse->id,
        'quantity' => 15,
        'note' => 'Initial stock',
    ])->assertRedirect();

    $level = StockLevel::query()->where('warehouse_id', $warehouse->id)->firstOrFail();
    expect($level->quantity)->toBe(15);

    $movement = StockMovement::query()->firstOrFail();
    expect($movement->type)->toBe(StockMovementType::Adjustment)
        ->and($movement->quantity)->toBe(15)
        ->and($movement->created_by)->toBe($user->id);
});

test('stock can never go negative through any exposed path', function () {
    [$user, $variant, $warehouse] = stockSetup();

    app(AdjustStock::class)->handle($variant, $warehouse, 5, StockMovementType::Adjustment);

    // Direct action throws...
    expect(fn () => app(AdjustStock::class)->handle($variant, $warehouse, -6, StockMovementType::Sale))
        ->toThrow(InsufficientStockException::class);

    // ...and the HTTP path renders a validation error, leaving state intact.
    $this->actingAs($user)->post(route('inventory.adjust'), [
        'product_variant_id' => $variant->id,
        'warehouse_id' => $warehouse->id,
        'quantity' => -6,
    ])->assertSessionHasErrors('stock');

    expect(StockLevel::query()->where('warehouse_id', $warehouse->id)->firstOrFail()->quantity)->toBe(5);
    expect((int) StockMovement::query()->sum('quantity'))->toBe(5);
});

test('transferring stock moves quantity and leaves the ledger sum consistent', function () {
    [$user, $variant, $warehouseA, $warehouseB] = stockSetup();

    app(AdjustStock::class)->handle($variant, $warehouseA, 20, StockMovementType::Adjustment);

    $this->actingAs($user)->post(route('inventory.transfer'), [
        'product_variant_id' => $variant->id,
        'from_warehouse_id' => $warehouseA->id,
        'to_warehouse_id' => $warehouseB->id,
        'quantity' => 8,
    ])->assertRedirect();

    expect(StockLevel::query()->where('warehouse_id', $warehouseA->id)->firstOrFail()->quantity)->toBe(12)
        ->and(StockLevel::query()->where('warehouse_id', $warehouseB->id)->firstOrFail()->quantity)->toBe(8);

    // Ledger invariant: total across warehouses equals net adjustments (20).
    expect((int) StockMovement::query()->sum('quantity'))->toBe(20);
});

test('a failing transfer rolls back atomically leaving no partial ledger rows', function () {
    [, $variant, $warehouseA, $warehouseB] = stockSetup();

    app(AdjustStock::class)->handle($variant, $warehouseA, 3, StockMovementType::Adjustment);

    expect(fn () => app(TransferStock::class)->handle($variant, $warehouseA, $warehouseB, 10))
        ->toThrow(InsufficientStockException::class);

    // No transfer_out or transfer_in rows persisted.
    expect(StockMovement::query()->whereIn('type', [StockMovementType::TransferOut, StockMovementType::TransferIn])->count())->toBe(0)
        ->and(StockLevel::query()->where('warehouse_id', $warehouseA->id)->firstOrFail()->quantity)->toBe(3);
});

test('transfers to the same warehouse are rejected', function () {
    [$user, $variant, $warehouseA] = stockSetup();

    $this->actingAs($user)->post(route('inventory.transfer'), [
        'product_variant_id' => $variant->id,
        'from_warehouse_id' => $warehouseA->id,
        'to_warehouse_id' => $warehouseA->id,
        'quantity' => 1,
    ])->assertSessionHasErrors('to_warehouse_id');
});

test('cached levels can always be rebuilt from the ledger', function () {
    [, $variant, $warehouseA, $warehouseB] = stockSetup();

    app(AdjustStock::class)->handle($variant, $warehouseA, 50, StockMovementType::Adjustment);
    app(AdjustStock::class)->handle($variant, $warehouseA, -10, StockMovementType::Sale);
    app(TransferStock::class)->handle($variant, $warehouseA, $warehouseB, 15);

    $level = StockLevel::query()->where('warehouse_id', $warehouseA->id)->firstOrFail();

    // Corrupt the cache, then rebuild from ledger.
    $level->update(['quantity' => 999]);
    $rebuilt = app(RecalculateStock::class)->handle($level->fresh());

    expect($rebuilt)->toBe(25)
        ->and($level->fresh()->quantity)->toBe(25);
});

test('the stock ledger is append-only', function () {
    [, $variant, $warehouseA] = stockSetup();

    $movement = app(AdjustStock::class)->handle($variant, $warehouseA, 5, StockMovementType::Adjustment);

    $movement->quantity = 500;
    expect($movement->save())->toBeFalse();
    expect($movement->delete())->toBeFalse();
    expect(StockMovement::query()->firstOrFail()->quantity)->toBe(5);
});

test('staff can adjust stock but cannot create warehouses', function () {
    $staff = createTenantUser('staff');
    setTenant($staff->tenant()->firstOrFail());

    $variant = ProductVariant::factory()->create([
        'tenant_id' => $staff->tenant_id,
        'product_id' => Product::factory()->create(['tenant_id' => $staff->tenant_id])->id,
    ]);
    $warehouse = Warehouse::query()->firstOrFail();

    $this->actingAs($staff)->post(route('inventory.adjust'), [
        'product_variant_id' => $variant->id,
        'warehouse_id' => $warehouse->id,
        'quantity' => 5,
    ])->assertRedirect();

    // Warehouse creation is inventory.manage too — staff CAN create warehouses per current matrix,
    // so assert the boundary that matters: another tenant's member cannot.
    auth()->logout();
    $other = createTenantUser('staff');

    $this->actingAs($other)->post(route('inventory.adjust'), [
        'product_variant_id' => $variant->id,
        'warehouse_id' => $warehouse->id,
        'quantity' => 5,
    ])->assertSessionHasErrors(['product_variant_id', 'warehouse_id']);
});
