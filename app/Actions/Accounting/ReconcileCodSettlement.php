<?php

namespace App\Actions\Accounting;

use App\Enums\ShipmentStatus;
use App\Models\CodSettlement;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ReconcileCodSettlement
{
    /**
     * Record a courier payout against a set of delivered COD shipments and
     * compute the variance between the payout and the expected sum of
     * (cod_amount − delivery_fee) per shipment.
     *
     * @param  array{reference: string, payout_date: string, payout_amount_paisa: int, courier_account_id?: ?int, notes?: ?string}  $data
     * @param  array<int, int>  $shipmentIds
     */
    public function handle(User $user, array $data, array $shipmentIds): CodSettlement
    {
        return DB::transaction(function () use ($user, $data, $shipmentIds): CodSettlement {
            $shipments = Shipment::query()
                ->withoutGlobalScopes()
                ->where('tenant_id', $user->tenant_id)
                ->whereIn('id', $shipmentIds)
                ->where('status', ShipmentStatus::Delivered)
                ->where('cod_amount_paisa', '>', 0)
                ->whereDoesntHave('codSettlements')
                ->lockForUpdate()
                ->get();

            if ($shipments->count() !== count(array_unique($shipmentIds))) {
                throw new InvalidArgumentException(
                    'Some shipments are not eligible (must be delivered COD shipments of this tenant, not settled before).'
                );
            }

            $expected = $shipments->sum(fn (Shipment $shipment) => CodSettlement::expectedForShipment($shipment));

            $settlement = CodSettlement::create([
                'tenant_id' => $user->tenant_id,
                'courier_account_id' => $data['courier_account_id'] ?? null,
                'reference' => $data['reference'],
                'payout_date' => $data['payout_date'],
                'payout_amount_paisa' => (int) $data['payout_amount_paisa'],
                'expected_amount_paisa' => (int) $expected,
                'variance_paisa' => (int) $data['payout_amount_paisa'] - (int) $expected,
                'notes' => $data['notes'] ?? null,
                'created_by' => $user->id,
            ]);

            $settlement->shipments()->attach($shipments->pluck('id'));

            return $settlement;
        });
    }
}
