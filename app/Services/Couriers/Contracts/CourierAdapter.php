<?php

namespace App\Services\Couriers\Contracts;

use App\Enums\ShipmentStatus;
use App\Models\Shipment;
use App\Services\Couriers\CourierResponse;
use App\Services\Couriers\DeliveryHistory;
use App\Services\Couriers\ShipmentStatusResult;
use Illuminate\Support\Collection;

interface CourierAdapter
{
    /**
     * The courier's identifier (e.g. "steadfast", "pathao", "redx").
     */
    public function name(): string;

    /**
     * Book a consignment for the shipment. Returns consignment/tracking id + fee.
     */
    public function createShipment(Shipment $shipment): CourierResponse;

    /**
     * Fetch and normalize the courier-side status for a booked shipment.
     */
    public function getStatus(Shipment $shipment): ShipmentStatusResult;

    /**
     * Cancel a booked shipment (couriers without a cancel API return an
     * unsuccessful response with an explanatory message).
     */
    public function cancelShipment(Shipment $shipment): CourierResponse;

    /**
     * Coverage areas (cities/zones/areas) to cache locally. Couriers with a
     * free-text address model return an empty collection.
     *
     * @return Collection<int, array{type: string, external_id: string, name: string, parent_external_id: ?string, raw: array<string, mixed>}>
     */
    public function coverageAreas(): Collection;

    /**
     * Delivery success history for a phone number, or null if unsupported.
     */
    public function successRate(string $phone): ?DeliveryHistory;

    /**
     * Whether shipments need a cached area mapping (ids) before dispatch.
     */
    public function requiresAreaMapping(): bool;

    /**
     * Map a courier-side status string to the internal shipment status.
     */
    public function normalizeStatus(string $courierStatus): ShipmentStatus;
}
