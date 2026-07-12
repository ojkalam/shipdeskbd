<?php

use App\Actions\Inventory\AdjustStock;
use App\Enums\OrderStatus;
use App\Enums\StockMovementType;
use App\Models\ChannelConnection;
use App\Models\IpBlock;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PhoneRiskCache;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Log;

/**
 * @return array{0: User, 1: Order}
 */
function approvalSetup(string $phone = '01712345678'): array
{
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $variant = ProductVariant::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'product_id' => Product::factory()->create(['tenant_id' => $admin->tenant_id])->id,
    ]);
    app(AdjustStock::class)->handle($variant, Warehouse::query()->firstOrFail(), 10, StockMovementType::Adjustment);

    $order = Order::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'warehouse_id' => Warehouse::query()->firstOrFail()->id,
        'ship_phone' => $phone,
    ]);
    OrderItem::factory()->forVariant($variant)->create([
        'tenant_id' => $admin->tenant_id,
        'order_id' => $order->id,
        'quantity' => 1,
    ]);

    return [$admin, $order];
}

test('a red-badge phone requires an explicit override to approve', function () {
    PhoneRiskCache::factory()->create([
        'phone' => '01712345678',
        'total_parcels' => 10,
        'delivered' => 2,
        'returned' => 8,
    ]);

    [$admin, $order] = approvalSetup();

    // Approval without override is blocked.
    $this->actingAs($admin)->post(route('orders.transition', $order), [
        'status' => 'approved',
    ])->assertSessionHasErrors('risk');

    expect($order->fresh()->status)->toBe(OrderStatus::Pending);

    // Approval with the override succeeds.
    $this->actingAs($admin)->post(route('orders.transition', $order), [
        'status' => 'approved',
        'override_risk' => 1,
    ])->assertRedirect();

    expect($order->fresh()->status)->toBe(OrderStatus::Approved);
});

test('green and unknown phones approve without an override', function () {
    PhoneRiskCache::factory()->create([
        'phone' => '01712345678',
        'total_parcels' => 10,
        'delivered' => 10,
        'returned' => 0,
    ]);

    [$admin, $order] = approvalSetup();

    $this->actingAs($admin)->post(route('orders.transition', $order), [
        'status' => 'approved',
    ])->assertRedirect()->assertSessionDoesntHaveErrors();

    expect($order->fresh()->status)->toBe(OrderStatus::Approved);

    // Unknown history also passes.
    auth()->logout();
    [$admin2, $order2] = approvalSetup('01799990000');

    $this->actingAs($admin2)->post(route('orders.transition', $order2), [
        'status' => 'approved',
    ])->assertRedirect();

    expect($order2->fresh()->status)->toBe(OrderStatus::Approved);
});

test('the approval screen shows the risk badge and duplicate-order warning', function () {
    PhoneRiskCache::factory()->create([
        'phone' => '01712345678',
        'total_parcels' => 10,
        'delivered' => 2,
        'returned' => 8,
    ]);

    [$admin, $order] = approvalSetup();
    $order->update(['total_paisa' => 100000]);

    // A near-identical recent order from the same phone.
    $duplicate = Order::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'ship_phone' => '01712345678',
        'total_paisa' => 105000, // within 10%
        'created_at' => now()->subHours(3),
    ]);

    // And one outside the window that must NOT be flagged.
    Order::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'order_number' => 'SD-OLD-1',
        'ship_phone' => '01712345678',
        'total_paisa' => 100000,
        'created_at' => now()->subDays(3),
    ]);

    $response = $this->actingAs($admin)->get(route('orders.show', $order));

    $response->assertOk()
        ->assertSee('20% success')
        ->assertSee('Possible duplicate order')
        ->assertSee($duplicate->order_number)
        ->assertDontSee('SD-OLD-1')
        ->assertSee('Approve anyway');
});

test('a blocked IP is rejected on webhook ingest paths and logged', function () {
    Log::spy();

    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());
    $connection = ChannelConnection::factory()->create(['tenant_id' => $admin->tenant_id]);

    IpBlock::factory()->create(['ip' => '127.0.0.1', 'tenant_id' => null]); // global block

    $this->postJson(route('webhooks.channels', $connection), ['id' => 1])
        ->assertForbidden();

    Log::shouldHaveReceived('warning')->once();
});

test('tenant-scoped blocks only affect that tenant', function () {
    $adminA = createTenantUser('admin');
    $connectionA = ChannelConnection::factory()->create(['tenant_id' => $adminA->tenant_id]);

    $adminB = createTenantUser('admin');
    $connectionB = ChannelConnection::factory()->create(['tenant_id' => $adminB->tenant_id]);

    IpBlock::factory()->create(['ip' => '127.0.0.1', 'tenant_id' => $adminA->tenant_id]);

    // Tenant A's webhook rejects the IP.
    $this->postJson(route('webhooks.channels', $connectionA), ['id' => 1])->assertForbidden();

    // Tenant B's webhook is unaffected (fails signature instead, not 403).
    $this->postJson(route('webhooks.channels', $connectionB), ['id' => 1])->assertUnauthorized();
});

test('admins can manage the IP blocklist but staff cannot', function () {
    $admin = createTenantUser('admin');

    $this->actingAs($admin)->post(route('fraud.ip-blocks.store'), [
        'ip' => '203.0.113.9',
        'reason' => 'chargeback abuse',
    ])->assertRedirect();

    expect(IpBlock::query()->where('ip', '203.0.113.9')->exists())->toBeTrue();

    // Invalid IP rejected.
    $this->actingAs($admin)->post(route('fraud.ip-blocks.store'), [
        'ip' => 'not-an-ip',
    ])->assertSessionHasErrors('ip');

    $staff = createTenantUser('staff', $admin->tenant()->firstOrFail());
    $this->actingAs($staff)->get(route('fraud.index'))->assertForbidden();
    $this->actingAs($staff)->post(route('fraud.ip-blocks.store'), ['ip' => '203.0.113.10'])->assertForbidden();
});

test('channel orders capture the buyer IP from the payload', function () {
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());
    $connection = ChannelConnection::factory()->create(['tenant_id' => $admin->tenant_id]);

    $payload = [
        'id' => 8801,
        'payment_method' => 'cod',
        'customer_ip_address' => '198.51.100.7',
        'shipping_total' => '0.00',
        'discount_total' => '0.00',
        'billing' => ['first_name' => 'A', 'last_name' => 'B', 'phone' => '01712121212', 'address_1' => 'X', 'city' => 'Dhaka'],
        'shipping' => [],
        'line_items' => [['sku' => null, 'name' => 'Thing', 'quantity' => 1, 'total' => '500.00']],
    ];

    $body = json_encode($payload);
    $signature = base64_encode(hash_hmac('sha256', $body, $connection->credentials['webhook_secret'], true));

    $this->call('POST', route('webhooks.channels', $connection), server: [
        'HTTP_X-WC-Webhook-Signature' => $signature,
        'CONTENT_TYPE' => 'application/json',
    ], content: $body)->assertOk();

    expect(Order::query()->firstOrFail()->source_ip)->toBe('198.51.100.7');
});
