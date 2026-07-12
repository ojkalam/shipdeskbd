<?php

namespace App\Services\Fraud;

use App\Models\PhoneRiskCache;
use App\Rules\BangladeshiPhone;
use App\Services\Couriers\DeliveryHistory;
use App\Services\Fraud\Contracts\FraudCheckDriver;
use Throwable;

class FraudScoreService
{
    public function __construct(protected FraudCheckDriver $driver) {}

    /**
     * Delivery success score for a phone, served from the TTL cache and
     * refreshed from the configured checker driver when stale.
     */
    public function score(string $phone): FraudScore
    {
        $phone = (string) BangladeshiPhone::normalize($phone);

        if ($phone === '') {
            return FraudScore::unknown();
        }

        $cached = PhoneRiskCache::query()->where('phone', $phone)->first();

        if ($cached !== null && $cached->isFresh()) {
            return $this->fromCache($cached);
        }

        try {
            $history = $this->driver->history($phone);
        } catch (Throwable) {
            // Checker down: fall back to stale cache rather than blocking approvals.
            return $cached !== null ? $this->fromCache($cached) : FraudScore::unknown();
        }

        if ($history === null) {
            return $cached !== null ? $this->fromCache($cached) : FraudScore::unknown();
        }

        $cached = PhoneRiskCache::query()->updateOrCreate(
            ['phone' => $phone],
            [
                'total_parcels' => $history->total,
                'delivered' => $history->delivered,
                'returned' => $history->returned,
                'raw' => ['total' => $history->total, 'delivered' => $history->delivered, 'returned' => $history->returned],
                'fetched_at' => now(),
            ],
        );

        return $this->fromCache($cached);
    }

    protected function fromCache(PhoneRiskCache $cached): FraudScore
    {
        $history = new DeliveryHistory($cached->total_parcels, $cached->delivered, $cached->returned);

        return new FraudScore(
            total: $cached->total_parcels,
            delivered: $cached->delivered,
            returned: $cached->returned,
            successRate: $history->successRate(),
        );
    }
}
