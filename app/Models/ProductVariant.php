<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Database\Factories\ProductVariantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $cost_price_paisa
 * @property int $selling_price_paisa
 * @property int $low_stock_threshold
 */
class ProductVariant extends Model
{
    use BelongsToTenant;

    /** @use HasFactory<ProductVariantFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'product_id',
        'sku',
        'name',
        'cost_price_paisa',
        'selling_price_paisa',
        'low_stock_threshold',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cost_price_paisa' => 'integer',
            'selling_price_paisa' => 'integer',
            'low_stock_threshold' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return HasMany<StockLevel, $this>
     */
    public function stockLevels(): HasMany
    {
        return $this->hasMany(StockLevel::class);
    }

    /**
     * @return HasMany<StockMovement, $this>
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function totalStock(): int
    {
        return (int) $this->stockLevels()->sum('quantity');
    }

    public function displayName(): string
    {
        $product = $this->product()->first();

        return $product?->name.($this->name ? ' — '.$this->name : '');
    }
}
