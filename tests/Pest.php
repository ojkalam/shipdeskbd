<?php

use App\Actions\Tenancy\SetupTenantRoles;
use App\Models\Tenant;
use App\Models\User;
use App\Support\Tenancy\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

pest()->extend(TestCase::class)
    ->in('Unit');

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
*/

/**
 * Set (or clear) the current tenant context for the test process.
 */
function setTenant(?Tenant $tenant): void
{
    app(TenantContext::class)->set($tenant);
}

/**
 * Create a tenant with its standard roles set up.
 */
function createTenant(array $attributes = []): Tenant
{
    $tenant = Tenant::factory()->create($attributes);

    app(SetupTenantRoles::class)->handle($tenant);

    return $tenant;
}

/**
 * Create a user with the given role inside a tenant (created if not given),
 * and set the current tenant context to that tenant.
 */
function createTenantUser(string $role = 'owner', ?Tenant $tenant = null, array $attributes = []): User
{
    $tenant ??= createTenant();

    return app(TenantContext::class)->runAs($tenant, function () use ($tenant, $role, $attributes): User {
        $user = User::factory()->create([...$attributes, 'tenant_id' => $tenant->id]);
        $user->assignRole($role);

        return $user;
    });
}
