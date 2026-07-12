<?php

use App\Actions\Inventory\AdjustStock;
use App\Actions\Orders\TransitionOrderStatus;
use App\Enums\OrderStatus;
use App\Enums\StockMovementType;
use App\Jobs\SendOrderSms;
use App\Models\CourierAccount;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Shipment;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\Sms\SmsTemplateRenderer;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;

/**
 * @return array{0: User, 1: Order}
 */
function smsSetup(int $credits = 20): array
{
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());
    $admin->tenant()->firstOrFail()->update(['sms_credits' => $credits, 'name' => 'Dhaka Trends']);

    $variant = ProductVariant::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'product_id' => Product::factory()->create(['tenant_id' => $admin->tenant_id])->id,
    ]);
    app(AdjustStock::class)->handle($variant, Warehouse::query()->firstOrFail(), 10, StockMovementType::Adjustment);

    $order = Order::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'warehouse_id' => Warehouse::query()->firstOrFail()->id,
        'ship_name' => 'Nusrat Jahan',
        'ship_phone' => '01712345678',
        'total_paisa' => 150000,
        'order_number' => 'SD-SMS-1',
    ]);
    OrderItem::factory()->forVariant($variant)->create([
        'tenant_id' => $admin->tenant_id,
        'order_id' => $order->id,
        'quantity' => 1,
    ]);

    return [$admin, $order];
}

test('templates render placeholders from the order and shipment', function () {
    [, $order] = smsSetup();

    $shipment = Shipment::factory()->booked()->create([
        'tenant_id' => $order->tenant_id,
        'order_id' => $order->id,
        'courier' => 'pathao',
        'tracking_id' => 'TRK-1',
    ]);

    $rendered = app(SmsTemplateRenderer::class)->render(
        'Hi {customer_name}, order {order_number} (Tk {total}) from {shop_name} via {courier}: {tracking_id}',
        $order,
        $shipment,
    );

    expect($rendered)->toBe('Hi Nusrat Jahan, order SD-SMS-1 (Tk 1,500.00) from Dhaka Trends via Pathao: TRK-1');
});

test('approving an order queues a confirmation SMS with the rendered template', function () {
    Queue::fake();

    [$admin, $order] = smsSetup();

    app(TransitionOrderStatus::class)->handle($order, OrderStatus::Approved, userId: $admin->id);

    Queue::assertPushed(SendOrderSms::class, fn ($job) => $job->orderId === $order->id
        && $job->event === 'order_confirmed');
});

test('the log driver sends and decrements a credit', function () {
    [$admin, $order] = smsSetup(credits: 5);

    app(TransitionOrderStatus::class)->handle($order, OrderStatus::Approved, userId: $admin->id);

    expect(Tenant::query()->findOrFail($order->tenant_id)->sms_credits)->toBe(4);
});

test('disabling the toggle sends nothing', function () {
    [$admin, $order] = smsSetup(credits: 5);

    $admin->tenant()->firstOrFail()->update([
        'settings' => ['sms_notifications' => ['order_confirmed' => ['enabled' => false, 'template' => 'x']]],
    ]);

    app(TransitionOrderStatus::class)->handle($order, OrderStatus::Approved, userId: $admin->id);

    // No credit consumed → nothing was sent.
    expect(Tenant::query()->findOrFail($order->tenant_id)->sms_credits)->toBe(5);
});

test('out-of-credit tenants skip sending with a warning', function () {
    Log::spy();

    [$admin, $order] = smsSetup(credits: 0);

    app(TransitionOrderStatus::class)->handle($order, OrderStatus::Approved, userId: $admin->id);

    expect(Tenant::query()->findOrFail($order->tenant_id)->sms_credits)->toBe(0);
    Log::shouldHaveReceived('warning')->atLeast()->once();
});

test('placeholder guest phones are skipped', function () {
    [$admin, $order] = smsSetup(credits: 5);
    $order->update(['ship_phone' => '9991234567890']);

    app(TransitionOrderStatus::class)->handle($order, OrderStatus::Approved, userId: $admin->id);

    expect(Tenant::query()->findOrFail($order->tenant_id)->sms_credits)->toBe(5);
});

test('the http driver posts to the configured endpoint and handles failure', function () {
    config([
        'sms.driver' => 'http',
        'sms.endpoint' => 'https://sms-provider.test/send',
        'sms.api_key' => 'sms-key',
        'sms.sender_id' => 'SHIPDESK',
    ]);

    Http::fake([
        'sms-provider.test/send' => Http::sequence()
            ->push(['status' => 'success', 'message_id' => 'MID-1'])
            ->push(['status' => 'error']),
    ]);

    [$admin, $order] = smsSetup(credits: 3);

    app(TransitionOrderStatus::class)->handle($order, OrderStatus::Approved, userId: $admin->id);

    Http::assertSent(function ($request) {
        return $request->url() === 'https://sms-provider.test/send'
            && $request['api_key'] === 'sms-key'
            && $request['senderid'] === 'SHIPDESK'
            && $request['number'] === '01712345678'
            && str_contains($request['message'], 'SD-SMS-1');
    });

    expect(Tenant::query()->findOrFail($order->tenant_id)->sms_credits)->toBe(2);

    // Gateway error (second faked response): no credit consumed, error logged.
    Log::spy();

    $order2 = Order::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'warehouse_id' => Warehouse::query()->firstOrFail()->id,
        'ship_phone' => '01712345678',
        'status' => OrderStatus::Shipped,
    ]);

    app(TransitionOrderStatus::class)->handle($order2, OrderStatus::Delivered, userId: $admin->id);

    expect(Tenant::query()->findOrFail($order->tenant_id)->sms_credits)->toBe(2);
    Log::shouldHaveReceived('error')->atLeast()->once();
});

test('booking a shipment queues the shipped SMS with tracking info', function () {
    Http::fake([
        'portal.packzy.com/api/v1/create_order' => Http::response([
            'status' => 200,
            'consignment' => ['consignment_id' => 777, 'tracking_code' => 'TRKSMS7'],
        ]),
    ]);
    Log::spy();

    [$admin, $order] = smsSetup(credits: 10);
    app(TransitionOrderStatus::class)->handle($order, OrderStatus::Approved, userId: $admin->id);

    $account = CourierAccount::factory()->create(['tenant_id' => $admin->tenant_id]);

    $this->actingAs($admin)->post(route('orders.dispatch.store', $order), [
        'courier_account_id' => $account->id,
    ]);

    // Sync queue ran booking + SMS jobs: confirmed (1) + shipped (1) = 2 credits used.
    expect(Tenant::query()->findOrFail($order->tenant_id)->sms_credits)->toBe(8);

    Log::shouldHaveReceived('info')->withArgs(function ($message, $context = []) {
        return $message === 'SMS (log driver)'
            && str_contains($context['message'] ?? '', 'TRKSMS7');
    })->atLeast()->once();
});

test('owners can update notification settings and staff cannot', function () {
    $owner = createTenantUser('owner');

    $payload = [
        'events' => [
            'order_confirmed' => ['enabled' => '1', 'template' => 'Custom confirm {order_number}'],
            'order_shipped' => ['enabled' => '0', 'template' => 'Custom ship {tracking_id}'],
            'order_delivered' => ['enabled' => '1', 'template' => 'Custom deliver {order_number}'],
        ],
    ];

    $this->actingAs($owner)->patch(route('notifications.update'), $payload)->assertRedirect();

    $tenant = $owner->tenant()->firstOrFail()->fresh();
    expect($tenant->smsSettingFor('order_confirmed'))->toBe(['enabled' => true, 'template' => 'Custom confirm {order_number}'])
        ->and($tenant->smsSettingFor('order_shipped')['enabled'])->toBeFalse();

    // Validation: template required.
    $this->actingAs($owner)->patch(route('notifications.update'), [
        'events' => ['order_confirmed' => ['enabled' => '1', 'template' => '']],
    ])->assertSessionHasErrors();

    $staff = createTenantUser('staff', $owner->tenant()->firstOrFail());
    $this->actingAs($staff)->get(route('notifications.index'))->assertForbidden();
    $this->actingAs($staff)->patch(route('notifications.update'), $payload)->assertForbidden();
});
