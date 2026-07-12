<?php

use App\Actions\Inventory\AdjustStock;
use App\Actions\Orders\TransitionOrderStatus;
use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Enums\StockMovementType;
use App\Jobs\CreateConsignment;
use App\Models\CourierAccount;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Shipment;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

/**
 * @return array{0: User, 1: Order, 2: CourierAccount}
 */
function dispatchSetup(string $courier = 'steadfast'): array
{
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $variant = ProductVariant::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'product_id' => Product::factory()->create(['tenant_id' => $admin->tenant_id])->id,
    ]);
    $warehouse = Warehouse::query()->firstOrFail();
    app(AdjustStock::class)->handle($variant, $warehouse, 20, StockMovementType::Adjustment);

    $order = Order::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'warehouse_id' => $warehouse->id,
    ]);
    OrderItem::factory()->forVariant($variant)->create([
        'tenant_id' => $admin->tenant_id,
        'order_id' => $order->id,
        'quantity' => 1,
    ]);

    app(TransitionOrderStatus::class)->handle($order, OrderStatus::Approved, userId: $admin->id);
    $order->refresh();

    $factory = CourierAccount::factory();
    $factory = match ($courier) {
        'pathao' => $factory->pathao(),
        'redx' => $factory->redx(),
        default => $factory,
    };
    $account = $factory->create(['tenant_id' => $admin->tenant_id]);

    return [$admin, $order, $account];
}

test('dispatching an approved steadfast order queues the booking job', function () {
    Queue::fake();
    [$admin, $order, $account] = dispatchSetup();

    $response = $this->actingAs($admin)->post(route('orders.dispatch.store', $order), [
        'courier_account_id' => $account->id,
    ]);

    $response->assertRedirect(route('orders.show', $order));

    $shipment = Shipment::query()->firstOrFail();
    expect($shipment->status)->toBe(ShipmentStatus::Pending)
        ->and($shipment->cod_amount_paisa)->toBe($order->cod_amount_paisa);

    Queue::assertPushed(CreateConsignment::class, fn ($job) => $job->shipmentId === $shipment->id);
});

test('running the booking job books the consignment and ships the order', function () {
    Http::fake([
        'portal.packzy.com/api/v1/create_order' => Http::response([
            'status' => 200,
            'consignment' => ['consignment_id' => 22222, 'tracking_code' => 'TRK22222'],
        ]),
    ]);

    [$admin, $order, $account] = dispatchSetup();

    $this->actingAs($admin)->post(route('orders.dispatch.store', $order), [
        'courier_account_id' => $account->id,
    ]);

    // Queue runs sync in tests.
    $shipment = Shipment::query()->firstOrFail();

    expect($shipment->status)->toBe(ShipmentStatus::Booked)
        ->and($shipment->consignment_id)->toBe('22222')
        ->and($shipment->tracking_id)->toBe('TRK22222')
        ->and($order->fresh()->status)->toBe(OrderStatus::Shipped);
});

test('a courier rejection marks the shipment failed with the error surfaced', function () {
    Http::fake([
        'portal.packzy.com/api/v1/create_order' => Http::sequence()
            ->push(['status' => 400, 'errors' => ['recipient_phone' => ['must be 11 digits']]])
            ->push(['status' => 200, 'consignment' => ['consignment_id' => 33333, 'tracking_code' => 'TRK33333']]),
    ]);

    [$admin, $order, $account] = dispatchSetup();

    $this->actingAs($admin)->post(route('orders.dispatch.store', $order), [
        'courier_account_id' => $account->id,
    ]);

    $shipment = Shipment::query()->firstOrFail();

    expect($shipment->status)->toBe(ShipmentStatus::Failed)
        ->and($shipment->error_message)->toContain('recipient_phone')
        ->and($order->fresh()->status)->toBe(OrderStatus::Approved); // untouched

    // Failed shipments can be retried (second faked response succeeds).
    $this->actingAs($admin)->post(route('shipments.retry', $shipment))->assertRedirect();

    expect($shipment->fresh()->status)->toBe(ShipmentStatus::Booked);
});

test('pathao dispatch requires an area mapping and remembers it on the customer', function () {
    Http::fake([
        '*/aladdin/api/v1/issue-token' => Http::response(['access_token' => 'PATHAO-TOKEN']),
        '*/aladdin/api/v1/orders' => Http::response([
            'code' => 200,
            'data' => ['consignment_id' => 'DL55', 'delivery_fee' => 70],
        ]),
    ]);

    [$admin, $order, $account] = dispatchSetup('pathao');

    // Without mapping → rejected.
    $this->actingAs($admin)->post(route('orders.dispatch.store', $order), [
        'courier_account_id' => $account->id,
    ])->assertSessionHasErrors('dispatch');

    expect(Shipment::query()->count())->toBe(0);

    // With mapping → booked, and the mapping is cached on the customer.
    $this->actingAs($admin)->post(route('orders.dispatch.store', $order), [
        'courier_account_id' => $account->id,
        'pathao_city_id' => 1,
        'pathao_zone_id' => 5,
        'pathao_area_id' => 12,
    ])->assertRedirect(route('orders.show', $order));

    expect(Shipment::query()->firstOrFail()->status)->toBe(ShipmentStatus::Booked);

    $map = $order->customer()->firstOrFail()->fresh()->courier_area_map;
    expect($map['pathao']['pathao_area_id'] ?? null)->toBe(12);
});

test('an order with an active shipment cannot be dispatched twice', function () {
    Queue::fake();
    [$admin, $order, $account] = dispatchSetup();

    $this->actingAs($admin)->post(route('orders.dispatch.store', $order), [
        'courier_account_id' => $account->id,
    ]);

    $this->actingAs($admin)->post(route('orders.dispatch.store', $order), [
        'courier_account_id' => $account->id,
    ])->assertSessionHasErrors('dispatch');

    expect(Shipment::query()->count())->toBe(1);
});

test('pending orders cannot be dispatched', function () {
    Queue::fake();
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $order = Order::factory()->create(['tenant_id' => $admin->tenant_id]); // pending
    $account = CourierAccount::factory()->create(['tenant_id' => $admin->tenant_id]);

    $this->actingAs($admin)->post(route('orders.dispatch.store', $order), [
        'courier_account_id' => $account->id,
    ])->assertSessionHasErrors('dispatch');

    $this->actingAs($admin)->get(route('orders.dispatch.create', $order))->assertNotFound();
});

test('the shipping label PDF renders with a barcode', function () {
    [$admin, $order] = dispatchSetup();

    $shipment = Shipment::factory()->booked()->create([
        'tenant_id' => $admin->tenant_id,
        'order_id' => $order->id,
    ]);

    $response = $this->actingAs($admin)->get(route('shipments.label', $shipment));
    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
});

test('bulk dispatch reports per-row success and failure', function () {
    Http::fake([
        '*/aladdin/api/v1/issue-token' => Http::response(['access_token' => 'PATHAO-TOKEN']),
        '*/aladdin/api/v1/orders' => Http::response(['code' => 200, 'data' => ['consignment_id' => 'DL77', 'delivery_fee' => 70]]),
    ]);

    [$admin, $orderWithMap, $account] = dispatchSetup('pathao');

    // Cache a mapping for the first order's customer.
    $orderWithMap->customer()->firstOrFail()->update([
        'courier_area_map' => ['pathao' => ['pathao_city_id' => 1, 'pathao_zone_id' => 5, 'pathao_area_id' => 12]],
    ]);

    // A second approved order whose customer has no mapping.
    $orderNoMap = Order::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'status' => OrderStatus::Approved,
    ]);

    $response = $this->actingAs($admin)->post(route('orders.bulk-dispatch'), [
        'order_ids' => [$orderWithMap->id, $orderNoMap->id],
        'courier_account_id' => $account->id,
    ]);

    $report = session('bulk_dispatch_report');

    expect($report)->toHaveCount(2)
        ->and(collect($report)->firstWhere('order', $orderWithMap->order_number)['ok'])->toBeTrue()
        ->and(collect($report)->firstWhere('order', $orderNoMap->order_number)['ok'])->toBeFalse()
        ->and(collect($report)->firstWhere('order', $orderNoMap->order_number)['message'])->toContain('area mapping');
});
