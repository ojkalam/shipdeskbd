<?php

use App\Models\TenantInvitation;
use App\Models\User;
use App\Support\Tenancy\TenantContext;

test('tenant scope limits queries to the current tenant', function () {
    $tenantA = createTenant();
    $tenantB = createTenant();

    User::factory()->count(2)->create(['tenant_id' => $tenantA->id]);
    User::factory()->count(3)->create(['tenant_id' => $tenantB->id]);

    setTenant($tenantA);
    expect(User::query()->count())->toBe(2);

    setTenant($tenantB);
    expect(User::query()->count())->toBe(3);

    setTenant(null);
    expect(User::query()->count())->toBe(5);
});

test('models created under a tenant context get the tenant id automatically', function () {
    $tenant = createTenant();
    setTenant($tenant);

    $invitation = TenantInvitation::factory()->create(['tenant_id' => null]);

    expect($invitation->tenant_id)->toBe($tenant->id);
});

test('a user of tenant A cannot see tenant B members', function () {
    $userA = createTenantUser('owner');
    $userB = createTenantUser('owner');

    $response = $this->actingAs($userA)->get(route('members.index'));

    $response->assertOk();
    $response->assertSee($userA->email);
    $response->assertDontSee($userB->email);
});

test('a user of tenant A cannot deactivate a tenant B member', function () {
    $userA = createTenantUser('owner');
    $userB = createTenantUser('owner');
    $memberB = createTenantUser('staff', $userB->tenant()->first());

    $response = $this->actingAs($userA)->patch(route('members.deactivate', $memberB));

    // Route model binding is tenant-scoped, so the target is simply not found.
    $response->assertNotFound();
    expect($memberB->fresh()->is_active)->toBeTrue();
});

test('a user of tenant A cannot cancel a tenant B invitation', function () {
    $userA = createTenantUser('owner');
    $userB = createTenantUser('owner');

    $invitationB = app(TenantContext::class)->runAs(
        $userB->tenant()->first(),
        fn () => TenantInvitation::factory()->create(['tenant_id' => $userB->tenant_id]),
    );

    $response = $this->actingAs($userA)->delete(route('members.invitations.destroy', $invitationB));

    $response->assertNotFound();
    expect(TenantInvitation::withoutGlobalScopes()->whereKey($invitationB->id)->exists())->toBeTrue();
});
