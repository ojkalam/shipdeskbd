<?php

namespace App\Services\Couriers;

class DeliveryHistory
{
    public function __construct(
        public readonly int $total,
        public readonly int $delivered,
        public readonly int $returned,
    ) {}

    /**
     * Delivery success as a fraction (null when there is no history).
     */
    public function successRate(): ?float
    {
        if ($this->total === 0) {
            return null;
        }

        return $this->delivered / $this->total;
    }
}
