<?php

use App\Actions\Inventory\AdjustStock;
use App\Enums\OrderChannel;
use App\Enums\StockMovementType;
use App\Models\ApiKey;
use App\Models\CourierAccount;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockLevel;
use App\Models\StockMovement;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Warehouse;
use Symfony\Component\Yaml\Yaml;

const TEST_API_KEY = 'sdk_test_key_0123456789012345678901234567';

/**
 * @return array{0: User, 1: Tenant}
 */
function apiSetup(): array
{
    $admin = createTenantUser('admin');
    $tenant = $admin->tenant()->firstOrFail();
    setTenant($tenant);

    ApiKey::factory()->withPlainKey(TEST_API_KEY)->create(['tenant_id' => $tenant->id]);

    return [$admin, $tenant];
}

function apiHeaders(): array
{
    return ['X-API-Key' => TEST_API_KEY, 'Accept' => 'application/json'];
}

function orderPayload(string $ref = 'EXT-1001'): array
{
    return [
        'external_ref' => $ref,
        'customer' => [
            'name' => 'API Buyer',
            'phone' => '+8801712345678',
            'address_line' => 'House 3, Road 7',
            'city' => 'Dhaka',
        ],
        'payment_method' => 'cod',
        'delivery_charge' => 60,
        'items' => [
            ['sku' => 'API-SKU-1', 'name' => 'API Product', 'quantity' => 2, 'unit_price' => 500],
        ],
    ];
}

test('all public endpoints return 401 without a key', function (string $method, string $uri) {
    apiSetup(); // tenant exists but no key sent

    $this->json($method, $uri)->assertUnauthorized();
})->with([
    ['POST', '/api/v1/orders'],
    ['GET', '/api/v1/orders/EXT-1'],
    ['GET', '/api/v1/products'],
    ['POST', '/api/v1/products/bulk'],
    ['GET', '/api/v1/inventory'],
    ['POST', '/api/v1/inventory/bulk'],
    ['POST', '/api/v1/customers/bulk'],
    ['GET', '/api/v1/pickup-locations'],
    ['GET', '/api/v1/delivery-partners'],
]);

test('an invalid or revoked key is rejected', function () {
    [, $tenant] = apiSetup();

    $this->postJson('/api/v1/orders', orderPayload(), ['X-API-Key' => 'sdk_wrong'])->assertUnauthorized();

    ApiKey::query()->update(['is_active' => false]);
    $this->postJson('/api/v1/orders', orderPayload(), apiHeaders())->assertUnauthorized();
});

test('order upsert with the same external ref twice creates one order and updates it', function () {
    apiSetup();

    $first = $this->postJson('/api/v1/orders', orderPayload(), apiHeaders());

    $first->assertCreated()
        ->assertJsonPath('created', true)
        ->assertJsonPath('data.external_ref', 'EXT-1001')
        ->assertJsonPath('data.status', 'pending')
        ->assertJsonPath('data.total', 1060) // 2×500 + 60 delivery
        ->assertJsonPath('data.cod_amount', 1060);

    // Same ref again with changed notes: patched, not duplicated.
    $second = $this->postJson('/api/v1/orders', [...orderPayload(), 'notes' => 'Updated note'], apiHeaders());

    $second->assertOk()->assertJsonPath('created', false);

    expect(Order::query()->count())->toBe(1)
        ->and(Order::query()->firstOrFail()->notes)->toBe('Updated note');

    // Customer created by phone once.
    expect(Customer::query()->where('phone', '01712345678')->count())->toBe(1);

    // Retrievable by external ref and by order number.
    $orderNumber = $first->json('data.order_number');
    $this->getJson('/api/v1/orders/EXT-1001', apiHeaders())->assertOk()->assertJsonPath('data.order_number', $orderNumber);
    $this->getJson('/api/v1/orders/'.$orderNumber, apiHeaders())->assertOk();
});

test('order upsert validates payloads', function () {
    apiSetup();

    $this->postJson('/api/v1/orders', [
        'external_ref' => 'X',
        'customer' => ['name' => 'A', 'phone' => 'bad-phone'],
        'items' => [],
    ], apiHeaders())->assertUnprocessable()->assertJsonValidationErrors(['customer.phone', 'items']);
});

test('plan order limits are enforced over the API with a 402', function () {
    [, $tenant] = apiSetup();

    $plan = Plan::factory()->create(['monthly_order_limit' => 1]);
    Subscription::factory()->create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id]);

    $this->postJson('/api/v1/orders', orderPayload('EXT-A'), apiHeaders())->assertCreated();

    $this->postJson('/api/v1/orders', orderPayload('EXT-B'), apiHeaders())
        ->assertStatus(402)
        ->assertJsonPath('error', 'plan_limit_exceeded')
        ->assertJsonPath('metric', 'orders');

    expect(Order::query()->count())->toBe(1);
});

test('the per-key rate limit is enforced', function () {
    config(['api.rate_limit' => 2]);
    apiSetup();

    $this->getJson('/api/v1/products', apiHeaders())->assertOk();
    $this->getJson('/api/v1/products', apiHeaders())->assertOk();
    $this->getJson('/api/v1/products', apiHeaders())->assertStatus(429);
});

test('products bulk upsert creates and updates by sku with meter enforcement', function () {
    [, $tenant] = apiSetup();

    $response = $this->postJson('/api/v1/products/bulk', [
        'products' => [
            ['sku' => 'BULK-1', 'name' => 'Bulk Product 1', 'price' => 1200, 'cost_price' => 700],
            ['sku' => 'BULK-2', 'name' => 'Bulk Product 2', 'price' => 900],
        ],
    ], apiHeaders());

    $response->assertOk()->assertJson(['created' => 2, 'updated' => 0]);

    // Update one, keep one.
    $this->postJson('/api/v1/products/bulk', [
        'products' => [['sku' => 'BULK-1', 'name' => 'Bulk Product 1 (new)', 'price' => 1500]],
    ], apiHeaders())->assertOk()->assertJson(['created' => 0, 'updated' => 1]);

    $variant = ProductVariant::query()->where('sku', 'BULK-1')->firstOrFail();
    expect($variant->selling_price_paisa)->toBe(150000)
        ->and($variant->product()->firstOrFail()->name)->toBe('Bulk Product 1 (new)');

    // SKU meter enforcement.
    $plan = Plan::factory()->create(['sku_limit' => 2]);
    Subscription::factory()->create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id]);

    $this->postJson('/api/v1/products/bulk', [
        'products' => [['sku' => 'BULK-3', 'name' => 'Over Limit', 'price' => 100]],
    ], apiHeaders())->assertStatus(402);
});

test('inventory bulk sets absolute quantities through the ledger', function () {
    [, $tenant] = apiSetup();

    $variant = ProductVariant::factory()->create([
        'tenant_id' => $tenant->id,
        'product_id' => Product::factory()->create(['tenant_id' => $tenant->id])->id,
        'sku' => 'INV-1',
    ]);
    $warehouse = Warehouse::query()->firstOrFail();
    app(AdjustStock::class)->handle($variant, $warehouse, 5, StockMovementType::Adjustment);

    $this->postJson('/api/v1/inventory/bulk', [
        'levels' => [['sku' => 'INV-1', 'quantity' => 12]],
    ], apiHeaders())->assertOk()->assertJson(['applied' => 1, 'unchanged' => 0]);

    expect(StockLevel::query()->where('product_variant_id', $variant->id)->firstOrFail()->quantity)->toBe(12);

    // Re-sending the same level is a no-op.
    $this->postJson('/api/v1/inventory/bulk', [
        'levels' => [['sku' => 'INV-1', 'quantity' => 12]],
    ], apiHeaders())->assertOk()->assertJson(['applied' => 0, 'unchanged' => 1]);

    // Ledger stayed consistent.
    expect((int) StockMovement::query()->where('product_variant_id', $variant->id)->sum('quantity'))->toBe(12);

    // Unknown SKU rejected.
    $this->postJson('/api/v1/inventory/bulk', [
        'levels' => [['sku' => 'NOPE', 'quantity' => 3]],
    ], apiHeaders())->assertUnprocessable();

    // GET inventory returns the level.
    $this->getJson('/api/v1/inventory?sku=INV-1', apiHeaders())
        ->assertOk()
        ->assertJsonPath('data.0.quantity', 12);
});

test('customers bulk upserts by phone', function () {
    [, $tenant] = apiSetup();

    Customer::factory()->create(['tenant_id' => $tenant->id, 'phone' => '01811111111']);

    $this->postJson('/api/v1/customers/bulk', [
        'customers' => [
            ['name' => 'Existing By Phone', 'phone' => '8801811111111'],
            ['name' => 'Brand New', 'phone' => '01922222222', 'city' => 'Khulna'],
        ],
    ], apiHeaders())->assertOk()->assertJson(['created' => 1, 'updated' => 1]);

    expect(Customer::query()->count())->toBe(2);
});

test('pickup locations and delivery partners are listed', function () {
    [, $tenant] = apiSetup();

    CourierAccount::factory()->create(['tenant_id' => $tenant->id, 'label' => 'SF Main']);

    $this->getJson('/api/v1/pickup-locations', apiHeaders())
        ->assertOk()
        ->assertJsonPath('data.0.name', 'Main Warehouse');

    $this->getJson('/api/v1/delivery-partners', apiHeaders())
        ->assertOk()
        ->assertJsonPath('data.0.courier', 'steadfast')
        ->assertJsonPath('data.0.label', 'SF Main');
});

test('the API is tenant scoped by the key', function () {
    apiSetup();

    $other = createTenantUser('admin');
    Order::factory()->create([
        'tenant_id' => $other->tenant_id,
        'channel' => OrderChannel::Api,
        'external_ref' => 'FOREIGN-1',
    ]);
    setTenant(null);

    $this->getJson('/api/v1/orders/FOREIGN-1', apiHeaders())->assertNotFound();
});

test('the committed OpenAPI spec is valid and covers every public route', function () {
    $spec = Yaml::parseFile(base_path('docs/openapi.yaml'));

    expect($spec['openapi'])->toStartWith('3.')
        ->and($spec['info']['title'])->not->toBeEmpty();

    foreach ([
        '/orders' => 'post',
        '/orders/{ref}' => 'get',
        '/products' => 'get',
        '/products/bulk' => 'post',
        '/inventory' => 'get',
        '/inventory/bulk' => 'post',
        '/customers/bulk' => 'post',
        '/pickup-locations' => 'get',
        '/delivery-partners' => 'get',
    ] as $path => $method) {
        expect($spec['paths'])->toHaveKey($path)
            ->and($spec['paths'][$path])->toHaveKey($method);
    }
});

test('api keys can be created and revoked in the UI', function () {
    $admin = createTenantUser('admin');

    $response = $this->actingAs($admin)->post(route('api-keys.store'), ['name' => 'Website']);
    $response->assertRedirect();
    $plain = session('new_api_key');

    expect($plain)->toStartWith('sdk_');

    setTenant($admin->tenant()->firstOrFail());
    $key = ApiKey::query()->firstOrFail();

    // Hash stored, not the key itself.
    expect($key->key_hash)->toBe(hash('sha256', $plain))
        ->and($key->key_prefix)->toBe(substr($plain, 0, 12));

    // Staff cannot manage keys.
    $staff = createTenantUser('staff', $admin->tenant()->firstOrFail());
    $this->actingAs($staff)->get(route('api-keys.index'))->assertForbidden();

    // Revoke kills API access.
    $this->actingAs($admin)->patch(route('api-keys.revoke', $key))->assertRedirect();
    $this->getJson('/api/v1/products', ['X-API-Key' => $plain])->assertUnauthorized();
});
