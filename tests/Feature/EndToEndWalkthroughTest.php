<?php

use App\Enums\InvoiceStatus;
use App\Enums\OrderChannel;
use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Enums\SubscriptionStatus;
use App\Jobs\PollShipmentStatus;
use App\Models\ChannelConnection;
use App\Models\CodSettlement;
use App\Models\CourierAccount;
use App\Models\Order;
use App\Models\PhoneRiskCache;
use App\Models\ProductVariant;
use App\Models\Shipment;
use App\Models\SubscriptionInvoice;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\Accounting\ProfitabilityReport;
use Database\Seeders\PlanSeeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * The full product loop from the spec's Final Completion Gate, exercised
 * end-to-end with every external API faked.
 */
test('a merchant can run the entire fulfillment lifecycle', function () {
    Http::fake([
        // SSLCommerz subscription payment
        'sandbox.sslcommerz.com/gwprocess/v4/api.php' => Http::response([
            'status' => 'SUCCESS', 'sessionkey' => 'S1',
            'GatewayPageURL' => 'https://sandbox.sslcommerz.com/pay/s1',
        ]),
        // WooCommerce webhook registration
        'bd-shop.test/wp-json/wc/v3/webhooks' => Http::response(['id' => 1]),
        // Pathao booking + tracking
        '*/aladdin/api/v1/issue-token' => Http::response(['access_token' => 'PT-1']),
        '*/aladdin/api/v1/orders' => Http::response([
            'code' => 200,
            'data' => ['consignment_id' => 'DL-E2E-1', 'delivery_fee' => 80],
        ]),
        '*/aladdin/api/v1/orders/DL-E2E-1/info' => Http::response([
            'code' => 200,
            'data' => ['order_status' => 'Delivered'],
        ]),
    ]);
    Log::spy();

    // 1. Register a tenant (plans seeded → trial starts).
    $this->seed(PlanSeeder::class);

    $this->post('/register', [
        'business_name' => 'E2E Traders',
        'name' => 'E2E Owner',
        'email' => 'owner@e2e.test',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('dashboard', absolute: false));

    $tenant = Tenant::query()->where('name', 'E2E Traders')->firstOrFail();
    $owner = User::query()->where('email', 'owner@e2e.test')->firstOrFail();
    setTenant($tenant);

    expect($tenant->currentSubscription()->status)->toBe(SubscriptionStatus::Trialing);

    // 2. Subscribe to Basic via faked SSLCommerz (server-side validated).
    $this->actingAs($owner)->post(route('billing.checkout'), [
        'plan' => 'basic', 'gateway' => 'sslcommerz',
    ])->assertRedirect('https://sandbox.sslcommerz.com/pay/s1');

    $invoice = SubscriptionInvoice::query()->firstOrFail();

    // Register the validator fake now that the real tran_id exists.
    Http::fake([
        'sandbox.sslcommerz.com/validator/api/validationserverAPI.php*' => Http::response([
            'status' => 'VALID', 'tran_id' => $invoice->invoice_number, 'bank_tran_id' => 'BANK-1',
            'amount' => '5000.00', 'currency' => 'BDT',
        ]),
    ]);

    $this->post(route('billing.callbacks.sslcommerz', ['outcome' => 'success']), [
        'tran_id' => $invoice->invoice_number, 'val_id' => 'VAL-1',
    ]);

    expect($invoice->fresh()->status)->toBe(InvoiceStatus::Paid)
        ->and($tenant->currentSubscription()->status)->toBe(SubscriptionStatus::Active)
        ->and($tenant->currentSubscription()->plan()->firstOrFail()->slug)->toBe('basic');

    // 3. Create a product with stock.
    $this->actingAs($owner)->post(route('products.store'), [
        'name' => 'E2E Panjabi',
        'variants' => [['sku' => 'E2E-1', 'cost_price' => '700', 'selling_price' => '1500']],
    ])->assertRedirect(route('products.index'));

    $variant = ProductVariant::query()->where('sku', 'E2E-1')->firstOrFail();
    $warehouse = Warehouse::query()->where('is_default', true)->firstOrFail();

    $this->actingAs($owner)->post(route('inventory.adjust'), [
        'product_variant_id' => $variant->id,
        'warehouse_id' => $warehouse->id,
        'quantity' => 10,
    ])->assertRedirect();

    // 4. Connect a faked WooCommerce store (webhooks registered).
    $this->actingAs($owner)->post(route('channels.store'), [
        'type' => 'woocommerce',
        'label' => 'BD Shop',
        'credentials' => [
            'store_url' => 'https://bd-shop.test',
            'consumer_key' => 'ck', 'consumer_secret' => 'cs',
            'webhook_secret' => 'e2e-hook-secret',
        ],
    ])->assertSessionHas('status', 'channel-connected');

    $connection = ChannelConnection::query()->firstOrFail();

    // 5. Ingest a webhook order (signed) for a phone with poor history.
    PhoneRiskCache::factory()->create([
        'phone' => '01799887766', 'total_parcels' => 10, 'delivered' => 3, 'returned' => 7,
    ]);

    $payload = [
        'id' => 70001, 'payment_method' => 'cod',
        'shipping_total' => '60.00', 'discount_total' => '0.00',
        'billing' => ['first_name' => 'Risky', 'last_name' => 'Buyer', 'phone' => '01799887766', 'address_1' => 'Mirpur 10', 'city' => 'Dhaka'],
        'shipping' => [],
        'line_items' => [['sku' => 'E2E-1', 'name' => 'E2E Panjabi', 'quantity' => 1, 'total' => '1500.00']],
    ];
    $body = json_encode($payload);
    $signature = base64_encode(hash_hmac('sha256', $body, 'e2e-hook-secret', true));

    $this->call('POST', route('webhooks.channels', $connection), server: [
        'HTTP_X-WC-Webhook-Signature' => $signature, 'CONTENT_TYPE' => 'application/json',
    ], content: $body)->assertOk();

    $order = Order::query()->where('channel', OrderChannel::WooCommerce)->firstOrFail();
    expect($order->status)->toBe(OrderStatus::Pending);

    // 6. The approval screen shows the red fraud badge; approval needs an override.
    $this->actingAs($owner)->get(route('orders.show', $order))
        ->assertOk()
        ->assertSee('30% success')
        ->assertSee('Approve anyway');

    $this->actingAs($owner)->post(route('orders.transition', $order), ['status' => 'approved'])
        ->assertSessionHasErrors('risk');

    $this->actingAs($owner)->post(route('orders.transition', $order), [
        'status' => 'approved', 'override_risk' => 1,
    ])->assertRedirect();

    expect($order->fresh()->status)->toBe(OrderStatus::Approved)
        ->and($variant->fresh()->totalStock())->toBe(9); // stock reserved

    // 7. Dispatch to faked Pathao (sync queue books immediately).
    $account = CourierAccount::factory()->pathao()->create(['tenant_id' => $tenant->id]);

    $this->actingAs($owner)->post(route('orders.dispatch.store', $order), [
        'courier_account_id' => $account->id,
        'pathao_city_id' => 1, 'pathao_zone_id' => 5, 'pathao_area_id' => 12,
    ])->assertRedirect(route('orders.show', $order));

    $shipment = Shipment::query()->firstOrFail();
    expect($shipment->status)->toBe(ShipmentStatus::Booked)
        ->and($shipment->consignment_id)->toBe('DL-E2E-1')
        ->and($shipment->delivery_fee_paisa)->toBe(8000)
        ->and($order->fresh()->status)->toBe(OrderStatus::Shipped);

    // 8. Status poll marks it delivered; SMS log driver recorded the sends.
    PollShipmentStatus::dispatchSync($shipment->id);

    expect($shipment->fresh()->status)->toBe(ShipmentStatus::Delivered)
        ->and($order->fresh()->status)->toBe(OrderStatus::Delivered)
        ->and($shipment->fresh()->cod_collected_at)->not->toBeNull();

    Log::shouldHaveReceived('info')
        ->withArgs(fn ($message, $context = []) => $message === 'SMS (log driver)')
        ->atLeast()->once();

    // 9. Reconcile the COD payout (expected 1560 − 80 fee = ৳1480).
    $this->actingAs($owner)->post(route('settlements.store'), [
        'reference' => 'E2E-PAYOUT',
        'payout_date' => now()->toDateString(),
        'payout_amount' => '1480',
        'shipment_ids' => [$shipment->id],
    ])->assertRedirect(route('settlements.show', CodSettlement::query()->firstOrFail()));

    expect(CodSettlement::query()->firstOrFail()->variance_paisa)->toBe(0);

    // 10. The P&L shows the order: revenue 1560, COGS 700, fee 80.
    $report = app(ProfitabilityReport::class)->forMonth(now());
    $woo = $report['channels']['woocommerce'];

    expect($woo['orders'])->toBe(1)
        ->and($woo['revenue_paisa'])->toBe(156000)
        ->and($woo['cogs_paisa'])->toBe(70000)
        ->and($woo['delivery_fees_paisa'])->toBe(8000);

    // 11. The same order is visible through the public API with an API key.
    $this->actingAs($owner)->post(route('api-keys.store'), ['name' => 'E2E Key']);
    $plainKey = session('new_api_key');

    setTenant(null);
    auth()->logout();

    $this->getJson('/api/v1/orders/'.$order->order_number, ['X-API-Key' => $plainKey])
        ->assertOk()
        ->assertJsonPath('data.status', 'delivered')
        ->assertJsonPath('data.total', 1560)
        ->assertJsonPath('data.shipments.0.status', 'delivered');
});
