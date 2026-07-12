<?php

namespace App\Jobs;

use App\Actions\Shipments\ApplyShipmentStatus;
use App\Models\Shipment;
use App\Services\Couriers\CourierManager;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class PollShipmentStatus implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [60, 300];
    }

    public function __construct(public int $shipmentId) {}

    public function handle(CourierManager $couriers, ApplyShipmentStatus $applyStatus): void
    {
        $shipment = Shipment::withoutGlobalScopes()->findOrFail($this->shipmentId);

        if (! $shipment->status->isTrackable()) {
            return;
        }

        $adapter = $couriers->adapterFor($shipment->courierAccount()->firstOrFail());

        $applyStatus->handle($shipment, $adapter->getStatus($shipment));
    }
}
