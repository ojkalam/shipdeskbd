<?php

namespace Database\Factories;

use App\Enums\ShipmentStatus;
use App\Models\CourierAccount;
use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Shipment>
 */
class ShipmentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'tenant_id' => fn (array $attributes) => Order::withoutGlobalScopes()
                ->findOrFail($attributes['order_id'])->tenant_id,
            'courier_account_id' => fn (array $attributes) => CourierAccount::factory()->create([
                'tenant_id' => $attributes['tenant_id'],
            ])->id,
            'courier' => 'steadfast',
            'status' => ShipmentStatus::Pending,
            'cod_amount_paisa' => 150000,
        ];
    }

    public function booked(): static
    {
        return $this->state(fn () => [
            'status' => ShipmentStatus::Booked,
            'consignment_id' => (string) fake()->numberBetween(100000, 999999),
            'tracking_id' => strtoupper(fake()->bothify('??########')),
        ]);
    }
}
