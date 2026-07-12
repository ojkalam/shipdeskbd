<?php

use App\Models\PhoneRiskCache;
use App\Services\Fraud\FraudScore;
use App\Services\Fraud\FraudScoreService;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config([
        'fraud.driver' => 'http',
        'fraud.endpoint' => 'https://checker.test/api/history',
        'fraud.api_key' => 'checker-key',
    ]);
});

test('the scoring math maps success rates to bands', function (int $total, int $delivered, string $expectedBand) {
    $score = new FraudScore(
        total: $total,
        delivered: $delivered,
        returned: $total - $delivered,
        successRate: $total > 0 ? $delivered / $total : null,
    );

    expect($score->band())->toBe($expectedBand);
})->with([
    'perfect' => [10, 10, 'green'],
    'exactly 80%' => [10, 8, 'green'],
    'middling 60%' => [10, 6, 'yellow'],
    'exactly 50%' => [10, 5, 'yellow'],
    'poor 40%' => [10, 4, 'red'],
    'zero deliveries' => [5, 0, 'red'],
    'no history' => [0, 0, 'unknown'],
]);

test('a fresh cache entry is served without calling the checker', function () {
    Http::fake();

    PhoneRiskCache::factory()->create([
        'phone' => '01712345678',
        'total_parcels' => 10,
        'delivered' => 9,
        'returned' => 1,
        'fetched_at' => now()->subHours(2),
    ]);

    $score = app(FraudScoreService::class)->score('+8801712345678');

    expect($score->band())->toBe('green')
        ->and($score->total)->toBe(10);

    Http::assertNothingSent();
});

test('a stale cache entry is refreshed from the checker and re-cached', function () {
    Http::fake([
        'checker.test/api/history*' => Http::response(['total' => 20, 'delivered' => 6, 'returned' => 14]),
    ]);

    PhoneRiskCache::factory()->create([
        'phone' => '01712345678',
        'total_parcels' => 10,
        'delivered' => 9,
        'returned' => 1,
        'fetched_at' => now()->subHours(30), // past 24h TTL
    ]);

    $service = app(FraudScoreService::class);

    $score = $service->score('01712345678');
    expect($score->band())->toBe('red')
        ->and($score->total)->toBe(20);

    // Second call inside TTL: served from cache, still one HTTP call total.
    $service->score('01712345678');
    Http::assertSentCount(1);

    expect(PhoneRiskCache::query()->where('phone', '01712345678')->firstOrFail()->delivered)->toBe(6);
});

test('an unknown phone with no checker data scores unknown', function () {
    Http::fake([
        'checker.test/api/history*' => Http::response([]),
    ]);

    $score = app(FraudScoreService::class)->score('01799999999');

    expect($score->band())->toBe('unknown')
        ->and($score->successRate)->toBeNull();
});

test('a checker outage falls back to the stale cache instead of failing', function () {
    Http::fake([
        'checker.test/api/history*' => Http::response('oops', 500),
    ]);

    PhoneRiskCache::factory()->create([
        'phone' => '01712345678',
        'total_parcels' => 10,
        'delivered' => 3,
        'returned' => 7,
        'fetched_at' => now()->subDays(3),
    ]);

    $score = app(FraudScoreService::class)->score('01712345678');

    expect($score->band())->toBe('red')
        ->and($score->total)->toBe(10);
});

test('the http driver sums per-courier rows', function () {
    Http::fake([
        'checker.test/api/history*' => Http::response([
            'couriers' => [
                ['courier' => 'pathao', 'total' => 5, 'delivered' => 5, 'returned' => 0],
                ['courier' => 'steadfast', 'total' => 5, 'delivered' => 3, 'returned' => 2],
            ],
        ]),
    ]);

    $score = app(FraudScoreService::class)->score('01712345678');

    expect($score->total)->toBe(10)
        ->and($score->delivered)->toBe(8)
        ->and($score->band())->toBe('green');

    Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer checker-key'));
});
