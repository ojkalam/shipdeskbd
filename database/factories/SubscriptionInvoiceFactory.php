<?php

namespace Database\Factories;

use App\Enums\InvoiceStatus;
use App\Models\Plan;
use App\Models\SubscriptionInvoice;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SubscriptionInvoice>
 */
class SubscriptionInvoiceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'plan_id' => Plan::factory(),
            'invoice_number' => 'INV-'.Str::upper(Str::random(12)),
            'amount_paisa' => 250000,
            'currency' => 'BDT',
            'status' => InvoiceStatus::Pending,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn () => [
            'status' => InvoiceStatus::Paid,
            'paid_at' => now(),
        ]);
    }
}
