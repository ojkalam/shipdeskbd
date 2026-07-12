<?php

namespace App\Services\Couriers;

class CourierResponse
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly bool $successful,
        public readonly ?string $consignmentId = null,
        public readonly ?string $trackingId = null,
        public readonly ?int $deliveryFeePaisa = null,
        public readonly ?string $message = null,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $raw
     */
    public static function failed(string $message, array $raw = []): self
    {
        return new self(successful: false, message: $message, raw: $raw);
    }
}
