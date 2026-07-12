<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Database\Factories\CodSettlementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * @property int $payout_amount_paisa
 * @property int $expected_amount_paisa
 * @property int $variance_paisa
 * @property Carbon $payout_date
 */
class CodSettlement extends Model
{
    use BelongsToTenant;

    /** @use HasFactory<CodSettlementFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'courier_account_id',
        'reference',
        'payout_date',
        'payout_amount_paisa',
        'expected_amount_paisa',
        'variance_paisa',
        'notes',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payout_date' => 'date',
            'payout_amount_paisa' => 'integer',
            'expected_amount_paisa' => 'integer',
            'variance_paisa' => 'integer',
        ];
    }

    /**
     * @return BelongsToMany<Shipment, $this>
     */
    public function shipments(): BelongsToMany
    {
        return $this->belongsToMany(Shipment::class, 'cod_settlement_shipment');
    }

    /**
     * @return BelongsTo<CourierAccount, $this>
     */
    public function courierAccount(): BelongsTo
    {
        return $this->belongsTo(CourierAccount::class);
    }

    /**
     * Expected payout for one shipment: COD collected minus the courier's fee.
     */
    public static function expectedForShipment(Shipment $shipment): int
    {
        return $shipment->cod_amount_paisa - ($shipment->delivery_fee_paisa ?? 0);
    }
}
