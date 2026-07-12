<?php

namespace App\Services\Payments;

class RefundResult
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly bool $successful,
        public readonly ?string $refundRef = null,
        public readonly ?string $message = null,
        public readonly array $raw = [],
    ) {}
}
