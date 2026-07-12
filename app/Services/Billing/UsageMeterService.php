<?php

namespace App\Services\Billing;

use App\Models\Tenant;
use Closure;

class UsageMeterService
{
    /**
     * Metric name => counter returning current usage for a tenant.
     *
     * @var array<string, Closure(Tenant): int>
     */
    protected array $meters = [];

    /**
     * @param  Closure(Tenant): int  $counter
     */
    public function register(string $metric, Closure $counter): void
    {
        $this->meters[$metric] = $counter;
    }

    public function has(string $metric): bool
    {
        return isset($this->meters[$metric]);
    }

    /**
     * @return array<int, string>
     */
    public function metrics(): array
    {
        return array_keys($this->meters);
    }

    public function usage(string $metric, Tenant $tenant): int
    {
        if (! $this->has($metric)) {
            return 0;
        }

        return ($this->meters[$metric])($tenant);
    }

    /**
     * The tenant's plan limit for a metric. Null means unlimited — including
     * when the tenant has no current subscription (grace state; see DECISIONS.md).
     */
    public function limit(string $metric, Tenant $tenant): ?int
    {
        return $tenant->currentSubscription()?->plan()->first()?->limitFor($metric);
    }

    public function wouldExceed(string $metric, Tenant $tenant, int $increment = 1): bool
    {
        $limit = $this->limit($metric, $tenant);

        if ($limit === null) {
            return false;
        }

        return $this->usage($metric, $tenant) + $increment > $limit;
    }

    /**
     * @throws PlanLimitExceededException
     */
    public function ensureCanAdd(string $metric, Tenant $tenant, int $increment = 1): void
    {
        if ($this->wouldExceed($metric, $tenant, $increment)) {
            throw new PlanLimitExceededException($metric, $this->limit($metric, $tenant));
        }
    }
}
