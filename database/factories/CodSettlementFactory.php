<?php

namespace Database\Factories;

use App\Models\CodSettlement;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CodSettlement>
 */
class CodSettlementFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $expected = fake()->numberBetween(1000, 100000) * 100;

        return [
            'tenant_id' => Tenant::factory(),
            'reference' => 'PAYOUT-'.Str::upper(Str::random(8)),
            'payout_date' => now()->toDateString(),
            'payout_amount_paisa' => $expected,
            'expected_amount_paisa' => $expected,
            'variance_paisa' => 0,
        ];
    }
}
