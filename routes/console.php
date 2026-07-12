<?php

use App\Enums\ShipmentStatus;
use App\Jobs\PollShipmentStatus;
use App\Models\Shipment;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Poll couriers for all trackable shipments.
Schedule::call(function () {
    Shipment::withoutGlobalScopes()
        ->whereIn('status', [ShipmentStatus::Booked, ShipmentStatus::InTransit])
        ->pluck('id')
        ->each(fn (int $id) => PollShipmentStatus::dispatch($id));
})->hourly()->name('poll-shipment-statuses');
