<?php

use App\Enums\OrderChannel;
use App\Enums\OrderStatus;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;

test('order list filters by status, channel, assignee, date range, and customer tag', function () {
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());
    $tenantId = $admin->tenant_id;

    $vip = Customer::factory()->create(['tenant_id' => $tenantId, 'tags' => ['vip']]);

    $pendingManual = Order::factory()->create([
        'tenant_id' => $tenantId, 'order_number' => 'SD-PENDING-1',
        'status' => OrderStatus::Pending, 'channel' => OrderChannel::Manual,
    ]);
    $deliveredApi = Order::factory()->create([
        'tenant_id' => $tenantId, 'order_number' => 'SD-DELIV-1',
        'status' => OrderStatus::Delivered, 'channel' => OrderChannel::Api,
        'customer_id' => $vip->id, 'assignee_id' => $admin->id,
        'created_at' => now()->subDays(10),
    ]);

    // status filter
    $this->actingAs($admin)->get(route('orders.index', ['status' => 'pending']))
        ->assertSee('SD-PENDING-1')->assertDontSee('SD-DELIV-1');

    // channel filter
    $this->actingAs($admin)->get(route('orders.index', ['channel' => 'api']))
        ->assertSee('SD-DELIV-1')->assertDontSee('SD-PENDING-1');

    // assignee + mine filter
    $this->actingAs($admin)->get(route('orders.index', ['assignee' => $admin->id]))
        ->assertSee('SD-DELIV-1')->assertDontSee('SD-PENDING-1');
    $this->actingAs($admin)->get(route('orders.index', ['mine' => 1]))
        ->assertSee('SD-DELIV-1')->assertDontSee('SD-PENDING-1');

    // date range
    $this->actingAs($admin)->get(route('orders.index', ['from' => now()->subDay()->toDateString()]))
        ->assertSee('SD-PENDING-1')->assertDontSee('SD-DELIV-1');
    $this->actingAs($admin)->get(route('orders.index', ['to' => now()->subDays(5)->toDateString()]))
        ->assertSee('SD-DELIV-1')->assertDontSee('SD-PENDING-1');

    // customer tag
    $this->actingAs($admin)->get(route('orders.index', ['customer_tag' => 'vip']))
        ->assertSee('SD-DELIV-1')->assertDontSee('SD-PENDING-1');

    // search by number
    $this->actingAs($admin)->get(route('orders.index', ['q' => 'SD-PENDING']))
        ->assertSee('SD-PENDING-1')->assertDontSee('SD-DELIV-1');
});

test('order list is tenant isolated', function () {
    $adminA = createTenantUser('admin');
    $adminB = createTenantUser('admin');

    Order::factory()->create(['tenant_id' => $adminB->tenant_id, 'order_number' => 'SD-FOREIGN-1']);

    $this->actingAs($adminA)->get(route('orders.index'))
        ->assertOk()
        ->assertDontSee('SD-FOREIGN-1');
});

test('assignment can be changed by admins but not staff', function () {
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());
    $staff = createTenantUser('staff', $admin->tenant()->firstOrFail());

    $order = Order::factory()->create(['tenant_id' => $admin->tenant_id]);

    $this->actingAs($staff)->patch(route('orders.assign', $order), [
        'assignee_id' => $staff->id,
    ])->assertForbidden();

    $this->actingAs($admin)->patch(route('orders.assign', $order), [
        'assignee_id' => $staff->id,
    ])->assertRedirect();

    expect($order->fresh()->assignee_id)->toBe($staff->id);

    // Deactivated members cannot be assigned.
    $staff->update(['is_active' => false]);
    $this->actingAs($admin)->patch(route('orders.assign', $order), [
        'assignee_id' => $staff->id,
    ])->assertSessionHasErrors('assignee_id');
});

test('invoice and packing slip PDFs render', function () {
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $order = Order::factory()->create(['tenant_id' => $admin->tenant_id]);
    OrderItem::factory()->count(2)->create(['tenant_id' => $admin->tenant_id, 'order_id' => $order->id]);

    $invoice = $this->actingAs($admin)->get(route('orders.invoice', $order));
    $invoice->assertOk();
    $invoice->assertHeader('content-type', 'application/pdf');
    expect($invoice->headers->get('content-disposition'))->toContain('invoice-'.$order->order_number);

    $slip = $this->actingAs($admin)->get(route('orders.packing-slip', $order));
    $slip->assertOk();
    $slip->assertHeader('content-type', 'application/pdf');
});

test('customer profile shows order history, lifetime value, and return rate', function () {
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $customer = Customer::factory()->create(['tenant_id' => $admin->tenant_id]);

    Order::factory()->delivered()->count(3)->create([
        'tenant_id' => $admin->tenant_id,
        'customer_id' => $customer->id,
        'total_paisa' => 100000, // ৳1000 each
        'cod_amount_paisa' => 100000,
    ]);
    Order::factory()->returned()->create([
        'tenant_id' => $admin->tenant_id,
        'customer_id' => $customer->id,
    ]);

    expect($customer->lifetimeValuePaisa())->toBe(300000)
        ->and($customer->returnRate())->toBe(0.25);

    $this->actingAs($admin)->get(route('customers.show', $customer))
        ->assertOk()
        ->assertSee('৳3,000')      // LTV
        ->assertSee('25.0%');      // return rate
});
