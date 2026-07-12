<?php

namespace App\Services\Fraud;

use App\Services\Couriers\DeliveryHistory;
use App\Services\Fraud\Contracts\FraudCheckDriver;

class NullFraudCheckDriver implements FraudCheckDriver
{
    public function history(string $phone): ?DeliveryHistory
    {
        return null;
    }
}
