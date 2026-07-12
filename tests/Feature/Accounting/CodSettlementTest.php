<?php

use App\Enums\ShipmentStatus;
use App\Models\CodSettlement;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Create $count delivered COD shipments of ৳1000 COD with a ৳60 fee each.
 *
 * @return array{0: User, 1: Collection<int, Shipment>}
 */
function settlementSetup(int $count = 10): array
{
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $shipments = collect(range(1, $count))->map(function () use ($admin) {
        $order = Order::factory()->delivered()->create(['tenant_id' => $admin->tenant_id]);

        return Shipment::factory()->booked()->create([
            'tenant_id' => $admin->tenant_id,
            'order_id' => $order->id,
            'status' => ShipmentStatus::Delivered,
            'cod_amount_paisa' => 100000, // ৳1000
            'delivery_fee_paisa' => 6000, // ৳60
            'cod_collected_at' => now(),
        ]);
    });

    return [$admin, $shipments];
}

test('a payout with a planted discrepancy reconciles with exactly that variance', function () {
    [$admin, $shipments] = settlementSetup(10);

    // Expected: 10 × (1000 − 60) = ৳9400. Planted discrepancy: courier paid ৳9350 (−৳50).
    $response = $this->actingAs($admin)->post(route('settlements.store'), [
        'reference' => 'PAYOUT-JULY-1',
        'payout_date' => now()->toDateString(),
        'payout_amount' => '9350',
        'shipment_ids' => $shipments->pluck('id')->all(),
    ]);

    $settlement = CodSettlement::query()->firstOrFail();
    $response->assertRedirect(route('settlements.show', $settlement));

    expect($settlement->expected_amount_paisa)->toBe(940000)
        ->and($settlement->payout_amount_paisa)->toBe(935000)
        ->and($settlement->variance_paisa)->toBe(-5000) // exactly the planted −৳50
        ->and($settlement->shipments()->count())->toBe(10);
});

test('a shipment can only be settled once', function () {
    [$admin, $shipments] = settlementSetup(2);

    $this->actingAs($admin)->post(route('settlements.store'), [
        'reference' => 'PAYOUT-1',
        'payout_date' => now()->toDateString(),
        'payout_amount' => '940',
        'shipment_ids' => [$shipments->first()->id],
    ]);

    expect(CodSettlement::query()->count())->toBe(1);

    // Including the already-settled shipment fails and creates nothing.
    $this->actingAs($admin)->post(route('settlements.store'), [
        'reference' => 'PAYOUT-2',
        'payout_date' => now()->toDateString(),
        'payout_amount' => '1880',
        'shipment_ids' => $shipments->pluck('id')->all(),
    ])->assertSessionHasErrors('shipment_ids');

    expect(CodSettlement::query()->count())->toBe(1);
});

test('undelivered or foreign shipments cannot be settled', function () {
    [$admin] = settlementSetup(1);

    // An in-transit shipment of this tenant.
    $inTransit = Shipment::factory()->booked()->create([
        'tenant_id' => $admin->tenant_id,
        'order_id' => Order::factory()->create(['tenant_id' => $admin->tenant_id])->id,
        'status' => ShipmentStatus::InTransit,
        'cod_amount_paisa' => 50000,
    ]);

    $this->actingAs($admin)->post(route('settlements.store'), [
        'reference' => 'PAYOUT-X',
        'payout_date' => now()->toDateString(),
        'payout_amount' => '500',
        'shipment_ids' => [$inTransit->id],
    ])->assertSessionHasErrors('shipment_ids');

    // Another tenant's delivered shipment.
    auth()->logout();
    [$adminB, $shipmentsB] = settlementSetup(1);
    setTenant($admin->tenant()->firstOrFail());

    $this->actingAs($admin)->post(route('settlements.store'), [
        'reference' => 'PAYOUT-Y',
        'payout_date' => now()->toDateString(),
        'payout_amount' => '940',
        'shipment_ids' => [$shipmentsB->first()->id],
    ])->assertSessionHasErrors('shipment_ids');

    expect(CodSettlement::withoutGlobalScopes()->count())->toBe(0);
});

test('staff cannot access settlements', function () {
    $staff = createTenantUser('staff');

    $this->actingAs($staff)->get(route('settlements.index'))->assertForbidden();
    $this->actingAs($staff)->post(route('settlements.store'), [])->assertForbidden();
});

test('the settlement detail page shows the variance and shipment rows', function () {
    [$admin, $shipments] = settlementSetup(3);

    $this->actingAs($admin)->post(route('settlements.store'), [
        'reference' => 'PAYOUT-D',
        'payout_date' => now()->toDateString(),
        'payout_amount' => '2820', // exact expected 3 × 940
        'shipment_ids' => $shipments->pluck('id')->all(),
    ]);

    $settlement = CodSettlement::query()->firstOrFail();

    $this->actingAs($admin)->get(route('settlements.show', $settlement))
        ->assertOk()
        ->assertSee('PAYOUT-D')
        ->assertSee($shipments->first()->tracking_id);

    expect($settlement->variance_paisa)->toBe(0);
});
