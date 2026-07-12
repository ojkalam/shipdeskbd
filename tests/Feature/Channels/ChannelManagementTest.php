<?php

use App\Actions\Inventory\AdjustStock;
use App\Enums\StockMovementType;
use App\Jobs\PushStockLevel;
use App\Models\ChannelConnection;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

test('an admin can connect a woocommerce store and webhooks are registered', function () {
    Http::fake([
        'demo-store.test/wp-json/wc/v3/webhooks' => Http::response(['id' => 1]),
    ]);

    $admin = createTenantUser('admin');

    $response = $this->actingAs($admin)->post(route('channels.store'), [
        'type' => 'woocommerce',
        'label' => 'Main Store',
        'credentials' => [
            'store_url' => 'https://demo-store.test',
            'consumer_key' => 'ck_live_1',
            'consumer_secret' => 'cs_live_1',
        ],
        'push_stock' => 1,
    ]);

    $response->assertSessionHas('status', 'channel-connected');

    setTenant($admin->tenant()->firstOrFail());
    $connection = ChannelConnection::query()->firstOrFail();

    expect($connection->status)->toBe('connected')
        ->and($connection->credentials['webhook_secret'])->not->toBeEmpty()
        ->and($connection->pushesStock())->toBeTrue();

    // Both order webhooks registered.
    Http::assertSentCount(2);

    // Credentials encrypted at rest.
    $raw = DB::table('channel_connections')->where('id', $connection->id)->value('credentials');
    expect($raw)->not->toContain('ck_live_1');
});

test('webhook registration failure marks the connection errored', function () {
    Http::fake([
        'demo-store.test/wp-json/wc/v3/webhooks' => Http::response(['message' => 'invalid auth'], 401),
    ]);

    $admin = createTenantUser('admin');

    $this->actingAs($admin)->post(route('channels.store'), [
        'type' => 'woocommerce',
        'label' => 'Broken Store',
        'credentials' => [
            'store_url' => 'https://demo-store.test',
            'consumer_key' => 'bad',
            'consumer_secret' => 'bad',
        ],
    ])->assertSessionHas('status', 'channel-connected-webhook-failed');

    setTenant($admin->tenant()->firstOrFail());
    expect(ChannelConnection::query()->firstOrFail()->status)->toBe('error');
});

test('staff cannot manage channels and validation requires per-type fields', function () {
    $staff = createTenantUser('staff');

    $this->actingAs($staff)->post(route('channels.store'), [
        'type' => 'shopify',
        'label' => 'X',
        'credentials' => ['shop_domain' => 'a.myshopify.com', 'access_token' => 't'],
    ])->assertForbidden();

    auth()->logout();
    $admin = createTenantUser('admin');

    $this->actingAs($admin)->post(route('channels.store'), [
        'type' => 'shopify',
        'label' => 'X',
        'credentials' => ['shop_domain' => 'a.myshopify.com'],
    ])->assertSessionHasErrors('credentials.access_token');
});

test('manual re-sync ingests recent orders and records sync state', function () {
    Http::fake([
        'demo-store.test/wp-json/wc/v3/orders*' => Http::response([
            [
                'id' => 9001,
                'payment_method' => 'cod',
                'shipping_total' => '0.00',
                'discount_total' => '0.00',
                'billing' => ['first_name' => 'A', 'last_name' => 'B', 'phone' => '01712121212', 'address_1' => 'X', 'city' => 'Dhaka'],
                'shipping' => [],
                'line_items' => [['sku' => null, 'name' => 'Thing', 'quantity' => 1, 'total' => '500.00']],
            ],
            [
                'id' => 9002,
                'payment_method' => 'bacs',
                'shipping_total' => '0.00',
                'discount_total' => '0.00',
                'billing' => ['first_name' => 'C', 'last_name' => 'D', 'phone' => '01713131313', 'address_1' => 'Y', 'city' => 'Dhaka'],
                'shipping' => [],
                'line_items' => [['sku' => null, 'name' => 'Widget', 'quantity' => 2, 'total' => '900.00']],
            ],
        ]),
    ]);

    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());
    $connection = ChannelConnection::factory()->create(['tenant_id' => $admin->tenant_id, 'last_synced_at' => null]);

    $this->actingAs($admin)->post(route('channels.resync', $connection))->assertRedirect();

    expect(Order::query()->count())->toBe(2)
        ->and($connection->fresh()->last_synced_at)->not->toBeNull()
        ->and($connection->fresh()->status)->toBe('connected');

    // Re-running is idempotent.
    $this->actingAs($admin)->post(route('channels.resync', $connection));
    expect(Order::query()->count())->toBe(2);
});

test('a failing re-sync records the error on the connection', function () {
    Http::fake([
        'demo-store.test/wp-json/wc/v3/orders*' => Http::response(['message' => 'unauthorized'], 401),
    ]);

    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());
    $connection = ChannelConnection::factory()->create(['tenant_id' => $admin->tenant_id]);

    try {
        $this->actingAs($admin)->post(route('channels.resync', $connection));
    } catch (Throwable) {
        // sync queue runs inline; the job rethrows after recording the error
    }

    expect($connection->fresh()->status)->toBe('error')
        ->and($connection->fresh()->last_error)->toContain('Sync failed');
});

test('a stock change dispatches the push job for pushing connections only', function () {
    Queue::fake();

    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $pushing = ChannelConnection::factory()->pushesStock()->create(['tenant_id' => $admin->tenant_id]);
    ChannelConnection::factory()->create(['tenant_id' => $admin->tenant_id, 'label' => 'No Push']);

    $variant = ProductVariant::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'product_id' => Product::factory()->create(['tenant_id' => $admin->tenant_id])->id,
    ]);

    app(AdjustStock::class)->handle($variant, Warehouse::query()->firstOrFail(), 5, StockMovementType::Adjustment);

    Queue::assertPushed(PushStockLevel::class, 1);
    Queue::assertPushed(PushStockLevel::class, fn ($job) => $job->connectionId === $pushing->id
        && $job->productVariantId === $variant->id);
});

test('the woocommerce stock push updates the store product by sku', function () {
    Http::fake([
        'demo-store.test/wp-json/wc/v3/products?sku=PUSH-1' => Http::response([
            ['id' => 42, 'parent_id' => 0, 'sku' => 'PUSH-1'],
        ]),
        'demo-store.test/wp-json/wc/v3/products/42' => Http::response(['id' => 42]),
    ]);

    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $connection = ChannelConnection::factory()->pushesStock()->create(['tenant_id' => $admin->tenant_id]);
    $variant = ProductVariant::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'product_id' => Product::factory()->create(['tenant_id' => $admin->tenant_id])->id,
        'sku' => 'PUSH-1',
    ]);

    app(AdjustStock::class)->handle($variant, Warehouse::query()->firstOrFail(), 7, StockMovementType::Adjustment);

    PushStockLevel::dispatchSync($connection->id, $variant->id);

    Http::assertSent(function ($request) {
        return $request->method() === 'PUT'
            && str_contains($request->url(), '/products/42')
            && $request['stock_quantity'] === 7;
    });
});

test('channel connections are tenant isolated', function () {
    $adminA = createTenantUser('admin');
    $adminB = createTenantUser('admin');

    $connectionB = ChannelConnection::factory()->create(['tenant_id' => $adminB->tenant_id, 'label' => 'Hidden Store']);

    $this->actingAs($adminA)->get(route('channels.index'))
        ->assertOk()
        ->assertDontSee('Hidden Store');

    $this->actingAs($adminA)->post(route('channels.resync', $connectionB))->assertNotFound();
});
