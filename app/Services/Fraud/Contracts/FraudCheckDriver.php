<?php

namespace App\Services\Fraud\Contracts;

use App\Services\Couriers\DeliveryHistory;

interface FraudCheckDriver
{
    /**
     * Fetch delivery history for a phone from the external checker,
     * or null when the driver has no data.
     */
    public function history(string $phone): ?DeliveryHistory;
}
