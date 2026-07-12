<?php

namespace App\Models;

use Database\Factories\PlanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $monthly_price_paisa
 * @property int|null $monthly_order_limit
 * @property int|null $user_limit
 * @property int|null $monthly_po_limit
 * @property int|null $sku_limit
 */
class Plan extends Model
{
    /** @use HasFactory<PlanFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'monthly_price_paisa',
        'monthly_order_limit',
        'user_limit',
        'monthly_po_limit',
        'sku_limit',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'monthly_price_paisa' => 'integer',
            'monthly_order_limit' => 'integer',
            'user_limit' => 'integer',
            'monthly_po_limit' => 'integer',
            'sku_limit' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Subscription, $this>
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * The limit for a metering metric (null = unlimited).
     */
    public function limitFor(string $metric): ?int
    {
        return match ($metric) {
            'orders' => $this->monthly_order_limit,
            'users' => $this->user_limit,
            'purchase_orders' => $this->monthly_po_limit,
            'skus' => $this->sku_limit,
            default => null,
        };
    }

    public function priceInBdt(): string
    {
        return number_format($this->monthly_price_paisa / 100, 0);
    }
}
