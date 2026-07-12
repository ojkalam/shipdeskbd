<?php

namespace App\Services\Couriers;

use App\Enums\ShipmentStatus;

class ShipmentStatusResult
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ShipmentStatus $status,
        public readonly ?string $courierStatus = null,
        public readonly ?int $deliveryFeePaisa = null,
        public readonly array $raw = [],
    ) {}
}
