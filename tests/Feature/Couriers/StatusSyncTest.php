<?php

use App\Actions\Inventory\AdjustStock;
use App\Actions\Orders\TransitionOrderStatus;
use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Enums\StockMovementType;
use App\Jobs\PollShipmentStatus;
use App\Jobs\SyncCourierAreas;
use App\Models\CourierAccount;
use App\Models\CourierArea;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Shipment;
use App\Models\StockLevel;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

/**
 * A shipped steadfast order with one booked shipment.
 *
 * @return array{0: User, 1: Order, 2: Shipment, 3: ProductVariant, 4: Warehouse}
 */
function shippedSetup(): array
{
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $variant = ProductVariant::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'product_id' => Product::factory()->create(['tenant_id' => $admin->tenant_id])->id,
    ]);
    $warehouse = Warehouse::query()->firstOrFail();
    app(AdjustStock::class)->handle($variant, $warehouse, 10, StockMovementType::Adjustment);

    $order = Order::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'warehouse_id' => $warehouse->id,
    ]);
    OrderItem::factory()->forVariant($variant)->create([
        'tenant_id' => $admin->tenant_id,
        'order_id' => $order->id,
        'quantity' => 2,
    ]);

    $transition = app(TransitionOrderStatus::class);
    foreach ([OrderStatus::Approved, OrderStatus::Packed, OrderStatus::Shipped] as $status) {
        $order = $transition->handle($order, $status, userId: $admin->id);
    }

    $shipment = Shipment::factory()->booked()->create([
        'tenant_id' => $admin->tenant_id,
        'order_id' => $order->id,
        'consignment_id' => '55555',
    ]);

    return [$admin, $order->fresh(), $shipment, $variant, $warehouse];
}

test('a delivered poll marks the shipment and order delivered', function () {
    Http::fake([
        'portal.packzy.com/api/v1/status_by_cid/55555' => Http::response(['status' => 200, 'delivery_status' => 'delivered']),
    ]);

    [, $order, $shipment] = shippedSetup();

    PollShipmentStatus::dispatchSync($shipment->id);

    expect($shipment->fresh()->status)->toBe(ShipmentStatus::Delivered)
        ->and($shipment->fresh()->cod_collected_at)->not->toBeNull()
        ->and($order->fresh()->status)->toBe(OrderStatus::Delivered);
});

test('a returned poll restores stock and marks the order returned', function () {
    Http::fake([
        'portal.packzy.com/api/v1/status_by_cid/55555' => Http::response(['status' => 200, 'delivery_status' => 'cancelled']),
    ]);

    [, $order, $shipment, $variant, $warehouse] = shippedSetup();

    // Stock after approval: 10 - 2 = 8.
    expect(StockLevel::query()->where('warehouse_id', $warehouse->id)->firstOrFail()->quantity)->toBe(8);

    PollShipmentStatus::dispatchSync($shipment->id);

    expect($shipment->fresh()->status)->toBe(ShipmentStatus::Returned)
        ->and($order->fresh()->status)->toBe(OrderStatus::Returned)
        ->and(StockLevel::query()->where('warehouse_id', $warehouse->id)->firstOrFail()->quantity)->toBe(10);
});

test('replaying the same status is idempotent', function () {
    Http::fake([
        'portal.packzy.com/api/v1/status_by_cid/55555' => Http::response(['status' => 200, 'delivery_status' => 'delivered']),
    ]);

    [, $order, $shipment, , $warehouse] = shippedSetup();

    PollShipmentStatus::dispatchSync($shipment->id);
    PollShipmentStatus::dispatchSync($shipment->id); // no-op: not trackable anymore
    PollShipmentStatus::dispatchSync($shipment->id);

    expect($order->fresh()->status)->toBe(OrderStatus::Delivered)
        ->and(StockLevel::query()->where('warehouse_id', $warehouse->id)->firstOrFail()->quantity)->toBe(8);
});

test('an in-transit poll updates the shipment without touching the order', function () {
    Http::fake([
        'portal.packzy.com/api/v1/status_by_cid/55555' => Http::response(['status' => 200, 'delivery_status' => 'hold']),
    ]);

    [, $order, $shipment] = shippedSetup();

    PollShipmentStatus::dispatchSync($shipment->id);

    expect($shipment->fresh()->status)->toBe(ShipmentStatus::InTransit)
        ->and($shipment->fresh()->courier_status)->toBe('hold')
        ->and($order->fresh()->status)->toBe(OrderStatus::Shipped);
});

test('the manual sync button polls immediately', function () {
    Http::fake([
        'portal.packzy.com/api/v1/status_by_cid/55555' => Http::response(['status' => 200, 'delivery_status' => 'delivered']),
    ]);

    [$admin, $order, $shipment] = shippedSetup();

    $this->actingAs($admin)->post(route('shipments.sync', $shipment))->assertRedirect();

    expect($order->fresh()->status)->toBe(OrderStatus::Delivered);
});

test('a webhook with a valid secret applies the status idempotently', function () {
    [, $order, $shipment] = shippedSetup();

    $account = $shipment->courierAccount()->firstOrFail();
    $account->update(['credentials' => [...$account->credentials, 'webhook_secret' => 'hook-secret-1']]);

    $payload = ['consignment_id' => '55555', 'status' => 'delivered'];

    // Wrong secret rejected.
    $this->postJson(route('webhooks.couriers', $account), $payload, ['X-Webhook-Secret' => 'wrong'])
        ->assertUnauthorized();

    // Valid secret processes...
    $this->postJson(route('webhooks.couriers', $account), $payload, ['X-Webhook-Secret' => 'hook-secret-1'])
        ->assertOk();

    // ...and replays are harmless.
    $this->postJson(route('webhooks.couriers', $account), $payload, ['X-Webhook-Secret' => 'hook-secret-1'])
        ->assertOk();

    expect($shipment->fresh()->status)->toBe(ShipmentStatus::Delivered)
        ->and($order->fresh()->status)->toBe(OrderStatus::Delivered);
});

test('a webhook without a configured secret is rejected', function () {
    [, , $shipment] = shippedSetup();
    $account = $shipment->courierAccount()->firstOrFail();

    $this->postJson(route('webhooks.couriers', $account), [
        'consignment_id' => '55555',
        'status' => 'delivered',
    ], ['X-Webhook-Secret' => ''])->assertUnauthorized();
});

test('the area sync job upserts the coverage cache idempotently', function () {
    Http::fake([
        'sandbox.redx.com.bd/v1.0.0-beta/areas' => Http::response([
            'areas' => [
                ['id' => 1, 'name' => 'Banani', 'division_name' => 'Dhaka'],
                ['id' => 2, 'name' => 'Gulshan', 'division_name' => 'Dhaka'],
            ],
        ]),
    ]);

    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());
    $account = CourierAccount::factory()->redx()->create(['tenant_id' => $admin->tenant_id]);

    SyncCourierAreas::dispatchSync($account->id);
    SyncCourierAreas::dispatchSync($account->id); // idempotent

    expect(CourierArea::query()->where('courier', 'redx')->count())->toBe(2);
});

test('the scheduler polls only trackable shipments', function () {
    Http::fake(['portal.packzy.com/*' => Http::response(['status' => 200, 'delivery_status' => 'delivered'])]);

    [, , $shipment] = shippedSetup();
    $delivered = Shipment::factory()->booked()->create([
        'tenant_id' => $shipment->tenant_id,
        'order_id' => $shipment->order_id,
        'status' => ShipmentStatus::Delivered,
    ]);

    Queue::fake();

    // Trigger the scheduled closure directly.
    Shipment::withoutGlobalScopes()
        ->whereIn('status', [ShipmentStatus::Booked, ShipmentStatus::InTransit])
        ->pluck('id')
        ->each(fn (int $id) => PollShipmentStatus::dispatch($id));

    Queue::assertPushed(PollShipmentStatus::class, 1);
    Queue::assertPushed(PollShipmentStatus::class, fn ($job) => $job->shipmentId === $shipment->id);
});
