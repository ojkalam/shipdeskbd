<?php

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Models\SubscriptionInvoice;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'subscription_invoice_id' => SubscriptionInvoice::factory(),
            'gateway' => 'sslcommerz',
            'amount_paisa' => 250000,
            'status' => PaymentStatus::Initiated,
            'trx_id' => Str::upper(Str::random(10)),
        ];
    }
}
