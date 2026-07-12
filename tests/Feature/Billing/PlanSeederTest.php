<?php

use App\Models\Plan;
use Database\Seeders\PlanSeeder;

test('plan seeder creates the four Nuport-mirroring tiers', function () {
    $this->seed(PlanSeeder::class);

    expect(Plan::query()->count())->toBe(4);

    $lite = Plan::query()->where('slug', 'lite')->firstOrFail();
    expect($lite->monthly_price_paisa)->toBe(250000)
        ->and($lite->user_limit)->toBe(2);

    expect(Plan::query()->where('slug', 'basic')->firstOrFail()->monthly_price_paisa)->toBe(500000);
    expect(Plan::query()->where('slug', 'pro')->firstOrFail()->monthly_price_paisa)->toBe(1000000);

    $advanced = Plan::query()->where('slug', 'advanced')->firstOrFail();
    expect($advanced->monthly_price_paisa)->toBe(1500000)
        ->and($advanced->monthly_order_limit)->toBeNull()
        ->and($advanced->user_limit)->toBeNull();
});

test('plan seeder is idempotent', function () {
    $this->seed(PlanSeeder::class);
    $this->seed(PlanSeeder::class);

    expect(Plan::query()->count())->toBe(4);
});
