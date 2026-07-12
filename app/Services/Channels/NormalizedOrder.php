<?php

namespace App\Services\Channels;

class NormalizedOrder
{
    /**
     * @param  array{name: string, phone: ?string, email: ?string, address_line: ?string, city: ?string}  $customer
     * @param  array<int, array{sku: ?string, name: string, quantity: int, unit_price_paisa: int}>  $items
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly string $externalRef,
        public readonly array $customer,
        public readonly array $items,
        public readonly int $deliveryChargePaisa,
        public readonly int $discountPaisa,
        public readonly string $paymentMethod, // cod | prepaid
        public readonly ?string $notes,
        public readonly ?string $sourceIp = null,
        public readonly array $raw = [],
    ) {}
}
