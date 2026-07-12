<?php

use App\Mail\TenantInvitationMail;
use App\Models\TenantInvitation;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

test('an owner can invite a member and mail is sent', function () {
    Mail::fake();

    $owner = createTenantUser('owner');

    $response = $this->actingAs($owner)->post(route('members.invitations.store'), [
        'email' => 'newstaff@example.com',
        'role' => 'staff',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('status', 'invitation-sent');

    $invitation = TenantInvitation::withoutGlobalScopes()->where('email', 'newstaff@example.com')->firstOrFail();
    expect($invitation->tenant_id)->toBe($owner->tenant_id);
    expect($invitation->role)->toBe('staff');

    Mail::assertQueued(TenantInvitationMail::class, fn ($mail) => $mail->hasTo('newstaff@example.com'));
});

test('staff cannot invite members', function () {
    Mail::fake();

    $staff = createTenantUser('staff');

    $response = $this->actingAs($staff)->post(route('members.invitations.store'), [
        'email' => 'other@example.com',
        'role' => 'staff',
    ]);

    $response->assertForbidden();
    Mail::assertNothingQueued();
});

test('staff cannot view the members page', function () {
    $staff = createTenantUser('staff');

    $this->actingAs($staff)->get(route('members.index'))->assertForbidden();
});

test('invitation requires a valid role and email', function () {
    $owner = createTenantUser('owner');

    $response = $this->actingAs($owner)->post(route('members.invitations.store'), [
        'email' => 'not-an-email',
        'role' => 'superuser',
    ]);

    $response->assertSessionHasErrors(['email', 'role']);
});

test('an invitation cannot target an existing user email', function () {
    $owner = createTenantUser('owner');

    $response = $this->actingAs($owner)->post(route('members.invitations.store'), [
        'email' => $owner->email,
        'role' => 'staff',
    ]);

    $response->assertSessionHasErrors('email');
});

test('an invited user can accept and join the tenant with the invited role', function () {
    Mail::fake();

    $owner = createTenantUser('owner');
    $tenant = $owner->tenant()->first();

    $this->actingAs($owner)->post(route('members.invitations.store'), [
        'email' => 'joiner@example.com',
        'role' => 'admin',
    ]);

    $invitation = TenantInvitation::withoutGlobalScopes()->where('email', 'joiner@example.com')->firstOrFail();

    // Accept as a guest.
    auth()->logout();
    setTenant(null);

    $this->get(route('invitations.accept.show', $invitation->token))->assertOk();

    $response = $this->post(route('invitations.accept.store', $invitation->token), [
        'name' => 'Joiner',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticated();

    $user = User::withoutGlobalScopes()->where('email', 'joiner@example.com')->firstOrFail();
    expect($user->tenant_id)->toBe($tenant->id);

    setTenant($tenant);
    expect($user->hasRole('admin'))->toBeTrue();
    expect($invitation->fresh()->accepted_at)->not->toBeNull();
});

test('an expired invitation cannot be accepted', function () {
    $invitation = TenantInvitation::factory()->expired()->create();

    $this->get(route('invitations.accept.show', $invitation->token))->assertNotFound();

    $this->post(route('invitations.accept.store', $invitation->token), [
        'name' => 'Joiner',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertNotFound();
});

test('an owner can deactivate a member and the member is logged out on next request', function () {
    $owner = createTenantUser('owner');
    $staff = createTenantUser('staff', $owner->tenant()->first());

    $response = $this->actingAs($owner)->patch(route('members.deactivate', $staff));

    $response->assertRedirect();
    expect($staff->fresh()->is_active)->toBeFalse();

    // Deactivated member gets kicked out.
    $this->actingAs($staff->fresh())->get(route('dashboard'))
        ->assertRedirect(route('login'));
});

test('a member cannot deactivate themselves or the owner', function () {
    $owner = createTenantUser('owner');
    $admin = createTenantUser('admin', $owner->tenant()->first());

    $this->actingAs($admin)->patch(route('members.deactivate', $admin))->assertForbidden();
    $this->actingAs($admin)->patch(route('members.deactivate', $owner))->assertForbidden();
});

test('a deactivated member can be reactivated', function () {
    $owner = createTenantUser('owner');
    $staff = createTenantUser('staff', $owner->tenant()->first(), ['is_active' => false]);

    $this->actingAs($owner)->patch(route('members.activate', $staff))->assertRedirect();

    expect($staff->fresh()->is_active)->toBeTrue();
});
