<?php

namespace App\Services\Payments;

class PaymentResult
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly bool $successful,
        public readonly ?string $invoiceNumber = null,
        public readonly ?string $gatewayTrxId = null,
        public readonly ?string $gatewayPaymentId = null,
        public readonly int $amountPaisa = 0,
        public readonly ?string $currency = null,
        public readonly ?string $message = null,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $raw
     */
    public static function failed(?string $message = null, array $raw = [], ?string $invoiceNumber = null): self
    {
        return new self(successful: false, invoiceNumber: $invoiceNumber, message: $message, raw: $raw);
    }
}
