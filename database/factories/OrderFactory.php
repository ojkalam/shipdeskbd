<?php

namespace Database\Factories;

use App\Enums\OrderChannel;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Tenant;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $total = fake()->numberBetween(500, 5000) * 100;

        return [
            'tenant_id' => Tenant::factory(),
            'customer_id' => fn (array $attributes) => Customer::factory()->create([
                'tenant_id' => $attributes['tenant_id'],
            ])->id,
            'warehouse_id' => fn (array $attributes) => Warehouse::factory()->create([
                'tenant_id' => $attributes['tenant_id'],
            ])->id,
            'order_number' => 'SD-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
            'channel' => OrderChannel::Manual,
            'status' => OrderStatus::Pending,
            'payment_method' => PaymentMethod::Cod,
            'subtotal_paisa' => $total,
            'total_paisa' => $total,
            'cod_amount_paisa' => $total,
            'ship_name' => fake()->name(),
            'ship_phone' => '01'.fake()->numberBetween(3, 9).fake()->numerify('########'),
            'ship_address' => fake()->streetAddress(),
            'ship_city' => 'Dhaka',
        ];
    }

    public function delivered(): static
    {
        return $this->state(fn () => ['status' => OrderStatus::Delivered]);
    }

    public function returned(): static
    {
        return $this->state(fn () => ['status' => OrderStatus::Returned]);
    }
}
