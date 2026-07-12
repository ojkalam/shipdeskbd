<?php

namespace App\Services\Payments;

use App\Services\Payments\Contracts\PaymentGateway;
use InvalidArgumentException;

class PaymentManager
{
    /**
     * @return array<string, string> gateway name => label
     */
    public function available(): array
    {
        return [
            'sslcommerz' => 'SSLCommerz (cards / mobile banking)',
            'bkash' => 'bKash',
        ];
    }

    public function gateway(string $name): PaymentGateway
    {
        return match ($name) {
            'sslcommerz' => app(SslcommerzGateway::class),
            'bkash' => app(BkashGateway::class),
            default => throw new InvalidArgumentException("Unknown payment gateway [{$name}]."),
        };
    }
}
