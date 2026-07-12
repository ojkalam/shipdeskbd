<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Database\Factories\OrderItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $quantity
 * @property int $unit_price_paisa
 */
class OrderItem extends Model
{
    use BelongsToTenant;

    /** @use HasFactory<OrderItemFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'order_id',
        'product_variant_id',
        'name',
        'sku',
        'quantity',
        'unit_price_paisa',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price_paisa' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<ProductVariant, $this>
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function lineTotalPaisa(): int
    {
        return $this->quantity * $this->unit_price_paisa;
    }
}
