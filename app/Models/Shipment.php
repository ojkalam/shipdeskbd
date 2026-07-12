<?php

namespace App\Models;

use App\Enums\ShipmentStatus;
use App\Models\Concerns\BelongsToTenant;
use Database\Factories\ShipmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * @property ShipmentStatus $status
 * @property int|null $delivery_fee_paisa
 * @property int $cod_amount_paisa
 * @property array<string, mixed>|null $meta
 * @property Carbon|null $cod_collected_at
 * @property Carbon|null $last_synced_at
 */
class Shipment extends Model
{
    use BelongsToTenant;

    /** @use HasFactory<ShipmentFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'order_id',
        'courier_account_id',
        'courier',
        'status',
        'consignment_id',
        'tracking_id',
        'courier_status',
        'delivery_fee_paisa',
        'cod_amount_paisa',
        'cod_collected_at',
        'last_synced_at',
        'error_message',
        'meta',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ShipmentStatus::class,
            'delivery_fee_paisa' => 'integer',
            'cod_amount_paisa' => 'integer',
            'cod_collected_at' => 'datetime',
            'last_synced_at' => 'datetime',
            'meta' => 'array',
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
     * @return BelongsTo<CourierAccount, $this>
     */
    public function courierAccount(): BelongsTo
    {
        return $this->belongsTo(CourierAccount::class);
    }

    /**
     * @return BelongsToMany<CodSettlement, $this>
     */
    public function codSettlements(): BelongsToMany
    {
        return $this->belongsToMany(CodSettlement::class, 'cod_settlement_shipment');
    }
}
