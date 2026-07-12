<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use App\Observers\StockLevelObserver;
use Database\Factories\StockLevelFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $quantity
 */
#[ObservedBy(StockLevelObserver::class)]
class StockLevel extends Model
{
    use BelongsToTenant;

    /** @use HasFactory<StockLevelFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'warehouse_id',
        'product_variant_id',
        'quantity',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Warehouse, $this>
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * @return BelongsTo<ProductVariant, $this>
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}
