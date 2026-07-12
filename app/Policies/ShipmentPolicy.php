<?php

namespace App\Policies;

use App\Models\Shipment;
use App\Models\User;

class ShipmentPolicy
{
    public function view(User $user, Shipment $shipment): bool
    {
        return $user->tenant_id === $shipment->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('shipments.manage');
    }

    public function sync(User $user, Shipment $shipment): bool
    {
        return $user->can('shipments.manage')
            && $user->tenant_id === $shipment->tenant_id;
    }
}
