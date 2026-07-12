<?php

namespace App\Http\Controllers\Shipments;

use App\Enums\ShipmentStatus;
use App\Http\Controllers\Controller;
use App\Jobs\CreateConsignment;
use App\Jobs\PollShipmentStatus;
use App\Models\Shipment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Picqer\Barcode\BarcodeGeneratorPNG;

class ShipmentController extends Controller
{
    /**
     * Poll the courier for this shipment's status right now.
     */
    public function sync(Shipment $shipment): RedirectResponse
    {
        Gate::authorize('sync', $shipment);

        PollShipmentStatus::dispatchSync($shipment->id);

        return back()->with('status', 'shipment-synced');
    }

    /**
     * Retry booking a failed shipment.
     */
    public function retry(Shipment $shipment): RedirectResponse
    {
        Gate::authorize('sync', $shipment);

        if ($shipment->status !== ShipmentStatus::Failed) {
            return back()->withErrors(['dispatch' => 'Only failed shipments can be retried.']);
        }

        $shipment->update(['status' => ShipmentStatus::Pending, 'error_message' => null]);
        CreateConsignment::dispatch($shipment->id);

        return back()->with('status', 'shipment-queued');
    }

    /**
     * Shipping label PDF with a Code128 barcode of the tracking id.
     */
    public function label(Shipment $shipment): Response
    {
        Gate::authorize('view', $shipment);
        abort_if($shipment->tracking_id === null, 404);

        $shipment->load(['order.tenant', 'order.items']);

        $barcode = base64_encode(
            (new BarcodeGeneratorPNG)->getBarcode($shipment->tracking_id, BarcodeGeneratorPNG::TYPE_CODE_128, 2, 60)
        );

        return Pdf::loadView('shipments.pdf.label', [
            'shipment' => $shipment,
            'order' => $shipment->order,
            'barcode' => $barcode,
        ])->download('label-'.$shipment->tracking_id.'.pdf');
    }
}
