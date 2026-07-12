<?php

use App\Models\Customer;

test('a staff member can create a customer with a valid BD phone', function () {
    $staff = createTenantUser('staff');

    $response = $this->actingAs($staff)->post(route('customers.store'), [
        'name' => 'Rahim Uddin',
        'phone' => '+880 1712-345678',
        'email' => 'rahim@example.com',
        'address_line' => 'House 7, Road 4',
        'city' => 'Dhaka',
        'tags' => 'vip, repeat',
    ]);

    setTenant($staff->tenant()->firstOrFail());
    $customer = Customer::query()->firstOrFail();

    $response->assertRedirect(route('customers.show', $customer));

    // Phone normalized to canonical 11-digit form.
    expect($customer->phone)->toBe('01712345678')
        ->and($customer->tags)->toBe(['vip', 'repeat']);
});

test('invalid BD phone numbers are rejected', function (string $phone) {
    $staff = createTenantUser('staff');

    $this->actingAs($staff)->post(route('customers.store'), [
        'name' => 'X',
        'phone' => $phone,
    ])->assertSessionHasErrors('phone');

    expect(Customer::withoutGlobalScopes()->count())->toBe(0);
})->with([
    '012 prefix (invalid operator)' => '01212345678',
    'too short' => '0171234567',
    'too long' => '017123456789',
    'not starting 01' => '9171234567',
    'letters' => '01712abc678',
]);

test('creating a customer with an existing phone attaches instead of duplicating', function () {
    $staff = createTenantUser('staff');
    setTenant($staff->tenant()->firstOrFail());

    $existing = Customer::factory()->create([
        'tenant_id' => $staff->tenant_id,
        'phone' => '01712345678',
        'email' => null,
    ]);

    $response = $this->actingAs($staff)->post(route('customers.store'), [
        'name' => 'Different Name',
        'phone' => '8801712345678',
        'email' => 'fills-blank@example.com',
    ]);

    $response->assertRedirect(route('customers.show', $existing));
    $response->assertSessionHas('status', 'customer-attached');

    expect(Customer::query()->count())->toBe(1);

    // Existing name preserved; blank email filled in.
    expect($existing->fresh()->name)->toBe($existing->name)
        ->and($existing->fresh()->email)->toBe('fills-blank@example.com');
});

test('the same phone can exist in different tenants', function () {
    $staffA = createTenantUser('staff');
    $staffB = createTenantUser('staff');

    Customer::factory()->create(['tenant_id' => $staffA->tenant_id, 'phone' => '01712345678']);
    Customer::factory()->create(['tenant_id' => $staffB->tenant_id, 'phone' => '01712345678']);

    expect(Customer::withoutGlobalScopes()->where('phone', '01712345678')->count())->toBe(2);
});

test('merging combines tags and notes, fills blanks, and deletes the duplicate', function () {
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $primary = Customer::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'tags' => ['vip'],
        'notes' => 'Primary note',
        'email' => null,
    ]);
    $duplicate = Customer::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'tags' => ['vip', 'fraud-check'],
        'notes' => 'Dup note',
        'email' => 'dup@example.com',
    ]);

    $this->actingAs($admin)->post(route('customers.merge', $primary), [
        'duplicate_id' => $duplicate->id,
    ])->assertRedirect(route('customers.show', $primary));

    $primary->refresh();

    expect($primary->tags)->toBe(['vip', 'fraud-check'])
        ->and($primary->notes)->toBe("Primary note\nDup note")
        ->and($primary->email)->toBe('dup@example.com')
        ->and(Customer::query()->whereKey($duplicate->id)->exists())->toBeFalse();
});

test('staff cannot merge customers', function () {
    $staff = createTenantUser('staff');
    setTenant($staff->tenant()->firstOrFail());

    $primary = Customer::factory()->create(['tenant_id' => $staff->tenant_id]);
    $duplicate = Customer::factory()->create(['tenant_id' => $staff->tenant_id]);

    $this->actingAs($staff)->post(route('customers.merge', $primary), [
        'duplicate_id' => $duplicate->id,
    ])->assertForbidden();
});

test('a customer cannot be merged into itself or across tenants', function () {
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());
    $primary = Customer::factory()->create(['tenant_id' => $admin->tenant_id]);

    $this->actingAs($admin)->post(route('customers.merge', $primary), [
        'duplicate_id' => $primary->id,
    ])->assertSessionHasErrors('duplicate_id');

    $foreign = Customer::factory()->create(); // other tenant

    $this->actingAs($admin)->post(route('customers.merge', $primary), [
        'duplicate_id' => $foreign->id,
    ])->assertSessionHasErrors('duplicate_id');

    expect(Customer::withoutGlobalScopes()->count())->toBe(2);
});

test('customers are tenant isolated', function () {
    $staffA = createTenantUser('staff');
    $staffB = createTenantUser('staff');

    $customerB = Customer::factory()->create(['tenant_id' => $staffB->tenant_id, 'name' => 'Hidden Customer']);

    $this->actingAs($staffA)->get(route('customers.index'))
        ->assertOk()
        ->assertDontSee('Hidden Customer');

    $this->actingAs($staffA)->get(route('customers.show', $customerB))->assertNotFound();
});

test('customer search matches name, phone, and tag filter works', function () {
    $staff = createTenantUser('staff');
    setTenant($staff->tenant()->firstOrFail());

    Customer::factory()->create(['tenant_id' => $staff->tenant_id, 'name' => 'Karim Traders', 'phone' => '01811111111']);
    Customer::factory()->create(['tenant_id' => $staff->tenant_id, 'name' => 'Other Person', 'phone' => '01922222222', 'tags' => ['vip']]);

    $this->actingAs($staff)->get(route('customers.index', ['q' => 'karim']))
        ->assertSee('Karim Traders')
        ->assertDontSee('Other Person');

    $this->actingAs($staff)->get(route('customers.index', ['q' => '01922']))
        ->assertSee('Other Person')
        ->assertDontSee('Karim Traders');

    $this->actingAs($staff)->get(route('customers.index', ['tag' => 'vip']))
        ->assertSee('Other Person')
        ->assertDontSee('Karim Traders');
});

test('updating a customer validates phone uniqueness within the tenant', function () {
    $staff = createTenantUser('staff');
    setTenant($staff->tenant()->firstOrFail());

    $customer = Customer::factory()->create(['tenant_id' => $staff->tenant_id, 'phone' => '01711111111']);
    Customer::factory()->create(['tenant_id' => $staff->tenant_id, 'phone' => '01722222222']);

    // Own phone is fine.
    $this->actingAs($staff)->patch(route('customers.update', $customer), [
        'name' => 'Updated Name',
        'phone' => '01711111111',
    ])->assertRedirect(route('customers.show', $customer));

    expect($customer->fresh()->name)->toBe('Updated Name');

    // Someone else's phone is not.
    $this->actingAs($staff)->patch(route('customers.update', $customer), [
        'name' => 'Updated Name',
        'phone' => '01722222222',
    ])->assertSessionHasErrors('phone');
});
