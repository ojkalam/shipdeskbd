<?php

use App\Enums\OrderChannel;
use App\Enums\OrderStatus;
use App\Models\ChannelConnection;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Testing\TestResponse;

/**
 * @return array{0: User, 1: ChannelConnection}
 */
function channelSetup(string $type = 'woocommerce'): array
{
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $factory = ChannelConnection::factory();
    if ($type === 'shopify') {
        $factory = $factory->shopify();
    }

    return [$admin, $factory->create(['tenant_id' => $admin->tenant_id])];
}

/**
 * @return array<string, mixed>
 */
function wooOrderPayload(int $id = 4451): array
{
    return [
        'id' => $id,
        'number' => (string) $id,
        'status' => 'processing',
        'payment_method' => 'cod',
        'shipping_total' => '60.00',
        'discount_total' => '50.00',
        'customer_note' => 'Deliver after 5pm',
        'billing' => [
            'first_name' => 'Rina', 'last_name' => 'Sultana',
            'phone' => '+8801811223344', 'email' => 'rina@example.com',
            'address_1' => 'House 9', 'city' => 'Dhaka',
        ],
        'shipping' => ['first_name' => 'Rina', 'last_name' => 'Sultana', 'address_1' => 'House 9', 'city' => 'Dhaka'],
        'line_items' => [
            ['sku' => 'WOO-SKU-1', 'name' => 'Cotton Saree', 'quantity' => 2, 'price' => 1200, 'total' => '2400.00'],
            ['sku' => '', 'name' => 'Gift Wrap', 'quantity' => 1, 'total' => '50.00'],
        ],
    ];
}

function signedWooRequest(ChannelConnection $connection, array $payload): TestResponse
{
    $body = json_encode($payload);
    $signature = base64_encode(hash_hmac('sha256', $body, $connection->credentials['webhook_secret'], true));

    return test()->call(
        'POST',
        route('webhooks.channels', $connection),
        server: [
            'HTTP_X-WC-Webhook-Signature' => $signature,
            'CONTENT_TYPE' => 'application/json',
        ],
        content: $body,
    );
}

test('a signed woocommerce webhook creates a local order with mapped fields', function () {
    [$admin, $connection] = channelSetup();

    $variant = ProductVariant::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'product_id' => Product::factory()->create(['tenant_id' => $admin->tenant_id])->id,
        'sku' => 'WOO-SKU-1',
    ]);

    signedWooRequest($connection, wooOrderPayload())->assertOk();

    $order = Order::query()->firstOrFail();

    expect($order->channel)->toBe(OrderChannel::WooCommerce)
        ->and($order->external_ref)->toBe('4451')
        ->and($order->status)->toBe(OrderStatus::Pending)
        ->and($order->payment_method->value)->toBe('cod')
        ->and($order->delivery_charge_paisa)->toBe(6000)
        ->and($order->discount_paisa)->toBe(5000)
        ->and($order->subtotal_paisa)->toBe(240000 + 5000)
        ->and($order->ship_phone)->toBe('01811223344')
        ->and($order->items()->count())->toBe(2);

    // SKU-matched line links the variant; unknown SKU stays free-form.
    expect($order->items()->where('sku', 'WOO-SKU-1')->firstOrFail()->product_variant_id)->toBe($variant->id)
        ->and($order->items()->where('name', 'Gift Wrap')->firstOrFail()->product_variant_id)->toBeNull();

    // Customer was created by phone.
    expect(Customer::query()->where('phone', '01811223344')->exists())->toBeTrue();
});

test('replaying the same woocommerce webhook yields exactly one order', function () {
    [, $connection] = channelSetup();

    signedWooRequest($connection, wooOrderPayload())->assertOk();
    signedWooRequest($connection, wooOrderPayload())->assertOk();
    signedWooRequest($connection, wooOrderPayload())->assertOk();

    expect(Order::query()->count())->toBe(1);
});

test('an invalid woocommerce signature is rejected with 401', function () {
    [, $connection] = channelSetup();

    $body = json_encode(wooOrderPayload());

    $this->call('POST', route('webhooks.channels', $connection), server: [
        'HTTP_X-WC-Webhook-Signature' => base64_encode('forged'),
        'CONTENT_TYPE' => 'application/json',
    ], content: $body)->assertUnauthorized();

    expect(Order::query()->count())->toBe(0);
});

test('a guest checkout without a phone gets a deterministic placeholder customer', function () {
    [, $connection] = channelSetup();

    $payload = wooOrderPayload(777);
    $payload['billing']['phone'] = '';
    $payload['billing']['first_name'] = '';
    $payload['billing']['last_name'] = '';
    $payload['shipping'] = [];

    signedWooRequest($connection, $payload)->assertOk();
    signedWooRequest($connection, $payload)->assertOk(); // replay maps to same customer

    $order = Order::query()->firstOrFail();

    expect($order->ship_name)->toBe('Guest Customer')
        ->and($order->ship_phone)->toStartWith('999')
        ->and(Customer::query()->count())->toBe(1);
});

test('an order.updated webhook patches a pending order instead of duplicating', function () {
    [, $connection] = channelSetup();

    signedWooRequest($connection, wooOrderPayload())->assertOk();

    $updated = wooOrderPayload();
    $updated['customer_note'] = 'Changed instructions';

    signedWooRequest($connection, $updated)->assertOk();

    expect(Order::query()->count())->toBe(1)
        ->and(Order::query()->firstOrFail()->notes)->toBe('Changed instructions');
});

test('a signed shopify webhook creates a local order', function () {
    [, $connection] = channelSetup('shopify');

    $payload = [
        'id' => 987654321,
        'email' => 'buyer@example.com',
        'note' => null,
        'total_discounts' => '0.00',
        'financial_status' => 'pending',
        'payment_gateway_names' => ['cash_on_delivery'],
        'customer' => ['first_name' => 'Shafiq', 'last_name' => 'Islam', 'phone' => null],
        'shipping_address' => ['name' => 'Shafiq Islam', 'phone' => '01912345678', 'address1' => 'Road 11', 'city' => 'Dhaka'],
        'shipping_lines' => [['price' => '70.00']],
        'line_items' => [['sku' => 'SHOP-1', 'title' => 'Denim Jacket', 'quantity' => 1, 'price' => '2200.00']],
    ];

    $body = json_encode($payload);
    $signature = base64_encode(hash_hmac('sha256', $body, $connection->credentials['webhook_secret'], true));

    $this->call('POST', route('webhooks.channels', $connection), server: [
        'HTTP_X-Shopify-Hmac-Sha256' => $signature,
        'CONTENT_TYPE' => 'application/json',
    ], content: $body)->assertOk();

    $order = Order::query()->firstOrFail();

    expect($order->channel)->toBe(OrderChannel::Shopify)
        ->and($order->external_ref)->toBe('987654321')
        ->and($order->payment_method->value)->toBe('cod')
        ->and($order->subtotal_paisa)->toBe(220000)
        ->and($order->delivery_charge_paisa)->toBe(7000)
        ->and($order->ship_phone)->toBe('01912345678');
});

test('cross-channel refs do not collide', function () {
    [$admin, $wooConnection] = channelSetup();
    $shopifyConnection = ChannelConnection::factory()->shopify()->create(['tenant_id' => $admin->tenant_id]);

    signedWooRequest($wooConnection, wooOrderPayload(555))->assertOk();

    $payload = [
        'id' => 555, // same external id, different channel
        'financial_status' => 'paid',
        'payment_gateway_names' => ['shopify_payments'],
        'shipping_address' => ['name' => 'X', 'phone' => '01755556666', 'address1' => 'A', 'city' => 'Dhaka'],
        'line_items' => [['sku' => null, 'title' => 'Item', 'quantity' => 1, 'price' => '100.00']],
    ];
    $body = json_encode($payload);
    $signature = base64_encode(hash_hmac('sha256', $body, $shopifyConnection->credentials['webhook_secret'], true));

    $this->call('POST', route('webhooks.channels', $shopifyConnection), server: [
        'HTTP_X-Shopify-Hmac-Sha256' => $signature,
        'CONTENT_TYPE' => 'application/json',
    ], content: $body)->assertOk();

    expect(Order::query()->count())->toBe(2);
});
