<?php

namespace App\Jobs;

use App\Models\CourierAccount;
use App\Models\CourierArea;
use App\Services\Couriers\CourierManager;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncCourierAreas implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public int $timeout = 600; // Pathao hierarchy walk is slow

    public function __construct(public int $courierAccountId) {}

    public function handle(CourierManager $couriers): void
    {
        $account = CourierAccount::withoutGlobalScopes()->findOrFail($this->courierAccountId);

        $areas = $couriers->adapterFor($account)->coverageAreas();

        foreach ($areas as $area) {
            CourierArea::query()->updateOrCreate(
                [
                    'courier' => $account->courier,
                    'type' => $area['type'],
                    'external_id' => $area['external_id'],
                ],
                [
                    'name' => $area['name'],
                    'parent_external_id' => $area['parent_external_id'],
                    'raw' => $area['raw'],
                ],
            );
        }
    }
}
