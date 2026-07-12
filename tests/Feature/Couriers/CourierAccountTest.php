<?php

use App\Models\CourierAccount;
use Illuminate\Support\Facades\DB;

test('an admin can connect a courier account and credentials are encrypted at rest', function () {
    $admin = createTenantUser('admin');

    $response = $this->actingAs($admin)->post(route('couriers.store'), [
        'courier' => 'steadfast',
        'label' => 'Main',
        'credentials' => [
            'api_key' => 'sf-key-123',
            'secret_key' => 'sf-secret-456',
        ],
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('status', 'courier-account-created');

    setTenant($admin->tenant()->firstOrFail());
    $account = CourierAccount::query()->firstOrFail();

    expect($account->credentials['api_key'])->toBe('sf-key-123');

    // Encrypted at rest: the raw column must not contain the secret.
    $rawValue = DB::table('courier_accounts')->where('id', $account->id)->value('credentials');
    expect($rawValue)->not->toContain('sf-key-123')
        ->and($rawValue)->not->toContain('sf-secret-456');
});

test('courier-specific credential fields are required', function () {
    $admin = createTenantUser('admin');

    $this->actingAs($admin)->post(route('couriers.store'), [
        'courier' => 'pathao',
        'label' => 'Main',
        'credentials' => ['client_id' => 'only-this'],
    ])->assertSessionHasErrors([
        'credentials.client_secret',
        'credentials.username',
        'credentials.password',
        'credentials.store_id',
    ]);

    expect(CourierAccount::withoutGlobalScopes()->count())->toBe(0);
});

test('staff cannot manage courier accounts', function () {
    $staff = createTenantUser('staff');

    $this->actingAs($staff)->post(route('couriers.store'), [
        'courier' => 'steadfast',
        'label' => 'Nope',
        'credentials' => ['api_key' => 'x', 'secret_key' => 'y'],
    ])->assertForbidden();

    $account = CourierAccount::factory()->create(['tenant_id' => $staff->tenant_id]);
    $this->actingAs($staff)->patch(route('couriers.toggle', $account))->assertForbidden();
});

test('courier accounts are tenant isolated', function () {
    $adminA = createTenantUser('admin');
    $adminB = createTenantUser('admin');

    $accountB = CourierAccount::factory()->create(['tenant_id' => $adminB->tenant_id, 'label' => 'B Account']);

    $this->actingAs($adminA)->get(route('couriers.index'))
        ->assertOk()
        ->assertDontSee('B Account');

    $this->actingAs($adminA)->patch(route('couriers.toggle', $accountB))->assertNotFound();
});
