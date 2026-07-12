<?php

use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\TenantInvitation;
use App\Models\User;
use App\Services\Billing\PlanLimitExceededException;
use App\Services\Billing\UsageMeterService;
use Database\Seeders\PlanSeeder;
use Illuminate\Support\Facades\Mail;

test('registration starts a trial on the configured plan when plans are seeded', function () {
    $this->seed(PlanSeeder::class);

    $this->post('/register', [
        'business_name' => 'Trial Shop',
        'name' => 'Trial Owner',
        'email' => 'trial@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $tenant = Tenant::query()->where('name', 'Trial Shop')->firstOrFail();
    $subscription = $tenant->currentSubscription();

    expect($subscription)->not->toBeNull()
        ->and($subscription->status)->toBe(SubscriptionStatus::Trialing)
        ->and($subscription->plan()->first()->slug)->toBe('lite')
        ->and($subscription->trial_ends_at->isFuture())->toBeTrue();
});

test('registration still works when no plans exist (no subscription)', function () {
    $this->post('/register', [
        'business_name' => 'Bare Shop',
        'name' => 'Owner',
        'email' => 'bare@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $tenant = Tenant::query()->where('name', 'Bare Shop')->firstOrFail();
    expect($tenant->currentSubscription())->toBeNull();
});

test('inviting beyond the plan user limit is blocked with an upgrade message', function () {
    Mail::fake();

    $owner = createTenantUser('owner');
    $tenant = $owner->tenant()->firstOrFail();
    $plan = Plan::factory()->create(['user_limit' => 2]);
    Subscription::factory()->create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id]);

    // Seat 2 of 2: first invitation fits.
    $this->actingAs($owner)->post(route('members.invitations.store'), [
        'email' => 'first@example.com',
        'role' => 'staff',
    ])->assertSessionHas('status', 'invitation-sent');

    // Seat 3 exceeds the limit.
    $response = $this->actingAs($owner)->post(route('members.invitations.store'), [
        'email' => 'second@example.com',
        'role' => 'staff',
    ]);

    $response->assertSessionHasErrors('plan_limit');
});

test('an expired subscription no longer counts as current', function () {
    $tenant = createTenant();
    Subscription::factory()->expired()->create(['tenant_id' => $tenant->id]);

    expect($tenant->currentSubscription())->toBeNull();
});

test('the usage meter treats missing subscriptions as unlimited', function () {
    $owner = createTenantUser('owner');
    $meters = app(UsageMeterService::class);

    expect($meters->limit('users', $owner->tenant()->firstOrFail()))->toBeNull()
        ->and($meters->wouldExceed('users', $owner->tenant()->firstOrFail()))->toBeFalse();
});

test('the users meter counts active members plus pending invitations', function () {
    $owner = createTenantUser('owner');
    $tenant = $owner->tenant()->firstOrFail();

    User::factory()->create(['tenant_id' => $tenant->id, 'is_active' => false]);
    User::factory()->create(['tenant_id' => $tenant->id]);
    TenantInvitation::factory()->create(['tenant_id' => $tenant->id]);
    TenantInvitation::factory()->expired()->create(['tenant_id' => $tenant->id]);

    $meters = app(UsageMeterService::class);

    // owner + 1 active member + 1 pending (non-expired) invitation
    expect($meters->usage('users', $tenant))->toBe(3);
});

test('the meter service enforces limits from registered fake meters', function () {
    $tenant = createTenant();
    $plan = Plan::factory()->create(['monthly_order_limit' => 5]);
    Subscription::factory()->create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id]);

    $meters = app(UsageMeterService::class);
    $meters->register('orders', fn () => 5);

    expect($meters->wouldExceed('orders', $tenant))->toBeTrue();
    expect(fn () => $meters->ensureCanAdd('orders', $tenant))
        ->toThrow(PlanLimitExceededException::class);
});
