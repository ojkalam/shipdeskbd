<?php

namespace App\Http\Controllers\Webhooks;

use App\Actions\Shipments\ApplyShipmentStatus;
use App\Http\Controllers\Controller;
use App\Models\CourierAccount;
use App\Models\Shipment;
use App\Services\Couriers\CourierManager;
use App\Services\Couriers\ShipmentStatusResult;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CourierWebhookController extends Controller
{
    /**
     * Generic courier status webhook. Configure the courier to POST
     * {consignment_id | tracking_id, status} with the account's
     * webhook_secret credential in the X-Webhook-Secret header.
     * Processing is idempotent: replays re-apply the same status.
     */
    public function __invoke(
        Request $request,
        CourierAccount $courierAccount,
        CourierManager $couriers,
        ApplyShipmentStatus $applyStatus,
    ): Response {
        $secret = $courierAccount->credential('webhook_secret');

        abort_if(
            $secret === null || ! hash_equals($secret, (string) $request->header('X-Webhook-Secret')),
            401,
            'Invalid webhook secret.',
        );

        $validated = $request->validate([
            'consignment_id' => ['required_without:tracking_id', 'nullable', 'string'],
            'tracking_id' => ['required_without:consignment_id', 'nullable', 'string'],
            'status' => ['required', 'string', 'max:100'],
        ]);

        $shipment = Shipment::withoutGlobalScopes()
            ->where('tenant_id', $courierAccount->tenant_id)
            ->where('courier', $courierAccount->courier)
            ->where(function ($query) use ($validated) {
                $query->when(! empty($validated['consignment_id']), fn ($q) => $q->orWhere('consignment_id', $validated['consignment_id']))
                    ->when(! empty($validated['tracking_id']), fn ($q) => $q->orWhere('tracking_id', $validated['tracking_id']));
            })
            ->firstOrFail();

        $adapter = $couriers->adapterFor($courierAccount);

        $applyStatus->handle($shipment, new ShipmentStatusResult(
            status: $adapter->normalizeStatus($validated['status']),
            courierStatus: $validated['status'],
            raw: $request->all(),
        ));

        return response('Webhook processed');
    }
}
