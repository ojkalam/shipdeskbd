<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Models\Concerns\BelongsToTenant;
use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property array<int, string>|null $tags
 * @property array<string, mixed>|null $courier_area_map
 */
class Customer extends Model
{
    use BelongsToTenant;

    /** @use HasFactory<CustomerFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'phone',
        'email',
        'address_line',
        'city',
        'zone',
        'area',
        'courier_area_map',
        'tags',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'courier_area_map' => 'array',
            'tags' => 'array',
        ];
    }

    /**
     * @return HasMany<Order, $this>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Lifetime value: total of delivered orders, in paisa.
     */
    public function lifetimeValuePaisa(): int
    {
        return (int) $this->orders()
            ->where('status', OrderStatus::Delivered)
            ->sum('total_paisa');
    }

    /**
     * Returned orders as a fraction of completed (delivered + returned) orders.
     */
    public function returnRate(): ?float
    {
        $completed = $this->orders()
            ->whereIn('status', [OrderStatus::Delivered, OrderStatus::Returned])
            ->count();

        if ($completed === 0) {
            return null;
        }

        $returned = $this->orders()->where('status', OrderStatus::Returned)->count();

        return $returned / $completed;
    }

    public function fullAddress(): string
    {
        return implode(', ', array_filter([
            $this->address_line,
            $this->area,
            $this->zone,
            $this->city,
        ]));
    }
}
