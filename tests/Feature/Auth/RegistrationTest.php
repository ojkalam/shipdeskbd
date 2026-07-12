<?php

use App\Enums\TenantRole;
use App\Models\Tenant;
use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register and a tenant is created with them as owner', function () {
    $response = $this->post('/register', [
        'business_name' => 'Dhaka Gadgets',
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));

    $tenant = Tenant::query()->where('name', 'Dhaka Gadgets')->firstOrFail();
    $user = User::query()->where('email', 'test@example.com')->firstOrFail();

    expect($user->tenant_id)->toBe($tenant->id);

    setTenant($tenant);
    expect($user->hasRole(TenantRole::Owner->value))->toBeTrue();
});

test('registration requires a business name', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('business_name');
    $this->assertGuest();
    expect(Tenant::query()->count())->toBe(0);
});
