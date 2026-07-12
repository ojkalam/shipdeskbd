<?php

use App\Enums\ShipmentStatus;
use App\Models\CourierAccount;
use App\Models\Order;
use App\Models\Shipment;
use App\Services\Couriers\CourierManager;
use Illuminate\Support\Facades\Http;

function adapterShipment(string $courier = 'steadfast', array $meta = []): Shipment
{
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $factory = CourierAccount::factory();
    $factory = match ($courier) {
        'pathao' => $factory->pathao(),
        'redx' => $factory->redx(),
        default => $factory,
    };

    $account = $factory->create(['tenant_id' => $admin->tenant_id]);

    $order = Order::factory()->create(['tenant_id' => $admin->tenant_id]);

    return Shipment::factory()->create([
        'order_id' => $order->id,
        'tenant_id' => $admin->tenant_id,
        'courier_account_id' => $account->id,
        'courier' => $courier,
        'cod_amount_paisa' => 150000, // ৳1500
        'meta' => $meta,
    ]);
}

// ---------------------------------------------------------------- Steadfast

test('steadfast createShipment books a consignment', function () {
    Http::fake([
        'portal.packzy.com/api/v1/create_order' => Http::response([
            'status' => 200,
            'consignment' => ['consignment_id' => 11111, 'tracking_code' => 'TRK11111', 'status' => 'in_review'],
        ]),
    ]);

    $shipment = adapterShipment('steadfast');
    $adapter = app(CourierManager::class)->adapterFor($shipment->courierAccount()->firstOrFail());

    $response = $adapter->createShipment($shipment);

    expect($response->successful)->toBeTrue()
        ->and($response->consignmentId)->toBe('11111')
        ->and($response->trackingId)->toBe('TRK11111');

    Http::assertSent(function ($request) {
        return str_contains($request->url(), 'create_order')
            && $request->hasHeader('Api-Key', 'test-api-key')
            && $request['cod_amount'] === 1500;
    });
});

test('steadfast maps courier statuses to internal ones', function (string $courierStatus, ShipmentStatus $expected) {
    $shipment = adapterShipment('steadfast');
    $adapter = app(CourierManager::class)->adapterFor($shipment->courierAccount()->firstOrFail());

    expect($adapter->normalizeStatus($courierStatus))->toBe($expected);
})->with([
    ['delivered', ShipmentStatus::Delivered],
    ['partial_delivered', ShipmentStatus::Delivered],
    ['cancelled', ShipmentStatus::Returned],
    ['pending', ShipmentStatus::Booked],
    ['hold', ShipmentStatus::InTransit],
    ['something_new', ShipmentStatus::InTransit],
]);

test('steadfast booking failure returns an unsuccessful response', function () {
    Http::fake([
        'portal.packzy.com/api/v1/create_order' => Http::response([
            'status' => 400,
            'errors' => ['recipient_phone' => ['invalid']],
        ]),
    ]);

    $shipment = adapterShipment('steadfast');
    $adapter = app(CourierManager::class)->adapterFor($shipment->courierAccount()->firstOrFail());

    $response = $adapter->createShipment($shipment);

    expect($response->successful)->toBeFalse()
        ->and($response->message)->toContain('recipient_phone');
});

// ------------------------------------------------------------------- Pathao

test('pathao createShipment grants a token once and books with area ids', function () {
    Http::fake([
        '*/aladdin/api/v1/issue-token' => Http::response(['access_token' => 'PATHAO-TOKEN', 'expires_in' => 43200]),
        '*/aladdin/api/v1/orders' => Http::response([
            'code' => 200,
            'data' => ['consignment_id' => 'DL120824', 'delivery_fee' => 80.0, 'order_status' => 'Pending'],
        ]),
    ]);

    $shipment = adapterShipment('pathao', [
        'pathao_city_id' => 1,
        'pathao_zone_id' => 5,
        'pathao_area_id' => 12,
    ]);
    $adapter = app(CourierManager::class)->adapterFor($shipment->courierAccount()->firstOrFail());

    $response = $adapter->createShipment($shipment);

    expect($response->successful)->toBeTrue()
        ->and($response->consignmentId)->toBe('DL120824')
        ->and($response->deliveryFeePaisa)->toBe(8000);

    Http::assertSent(function ($request) {
        return str_contains($request->url(), '/aladdin/api/v1/orders')
            && $request['recipient_city'] === 1
            && $request['recipient_zone'] === 5
            && $request['recipient_area'] === 12
            && $request['delivery_type'] === 48
            && $request['amount_to_collect'] === 1500
            && $request->hasHeader('Authorization', 'Bearer PATHAO-TOKEN');
    });
});

test('pathao getStatus normalizes order_status', function () {
    Http::fake([
        '*/aladdin/api/v1/issue-token' => Http::response(['access_token' => 'PATHAO-TOKEN']),
        '*/aladdin/api/v1/orders/DL1/info' => Http::response([
            'code' => 200,
            'data' => ['order_status' => 'Delivered'],
        ]),
    ]);

    $shipment = adapterShipment('pathao');
    $shipment->update(['consignment_id' => 'DL1']);

    $adapter = app(CourierManager::class)->adapterFor($shipment->courierAccount()->firstOrFail());
    $result = $adapter->getStatus($shipment);

    expect($result->status)->toBe(ShipmentStatus::Delivered)
        ->and($result->courierStatus)->toBe('Delivered');
});

test('pathao coverageAreas walks the city, zone, area hierarchy', function () {
    Http::fake([
        '*/aladdin/api/v1/city-list' => Http::response(['data' => ['data' => [['city_id' => 1, 'city_name' => 'Dhaka']]]]),
        '*/aladdin/api/v1/cities/1/zone-list' => Http::response(['data' => ['data' => [['zone_id' => 5, 'zone_name' => 'Dhanmondi']]]]),
        '*/aladdin/api/v1/zones/5/area-list' => Http::response(['data' => ['data' => [['area_id' => 12, 'area_name' => 'Road 27']]]]),
        '*/aladdin/api/v1/issue-token' => Http::response(['access_token' => 'PATHAO-TOKEN']),
    ]);

    $shipment = adapterShipment('pathao');
    $adapter = app(CourierManager::class)->adapterFor($shipment->courierAccount()->firstOrFail());

    $areas = $adapter->coverageAreas();

    expect($areas)->toHaveCount(3)
        ->and($areas->firstWhere('type', 'city')['name'])->toBe('Dhaka')
        ->and($areas->firstWhere('type', 'zone')['parent_external_id'])->toBe('1')
        ->and($areas->firstWhere('type', 'area')['parent_external_id'])->toBe('5');
});

// --------------------------------------------------------------------- RedX

test('redx createShipment books a parcel with area id', function () {
    Http::fake([
        'sandbox.redx.com.bd/v1.0.0-beta/parcel' => Http::response(['tracking_id' => '24RDX999']),
    ]);

    $shipment = adapterShipment('redx', ['redx_area_id' => 3, 'redx_area_name' => 'Banani']);
    $adapter = app(CourierManager::class)->adapterFor($shipment->courierAccount()->firstOrFail());

    $response = $adapter->createShipment($shipment);

    expect($response->successful)->toBeTrue()
        ->and($response->trackingId)->toBe('24RDX999');

    Http::assertSent(function ($request) {
        return str_contains($request->url(), '/parcel')
            && $request['delivery_area_id'] === 3
            && $request['delivery_area'] === 'Banani'
            && $request->hasHeader('API-ACCESS-TOKEN', 'Bearer redx-token');
    });
});

test('redx getStatus reads parcel info and fee', function () {
    Http::fake([
        'sandbox.redx.com.bd/v1.0.0-beta/parcel/info/24RDX999' => Http::response([
            'parcel' => ['status' => 'delivered', 'charge' => 60.5],
        ]),
    ]);

    $shipment = adapterShipment('redx');
    $shipment->update(['tracking_id' => '24RDX999']);

    $adapter = app(CourierManager::class)->adapterFor($shipment->courierAccount()->firstOrFail());
    $result = $adapter->getStatus($shipment);

    expect($result->status)->toBe(ShipmentStatus::Delivered)
        ->and($result->deliveryFeePaisa)->toBe(6050);
});

test('redx coverageAreas maps the flat area list', function () {
    Http::fake([
        'sandbox.redx.com.bd/v1.0.0-beta/areas' => Http::response([
            'areas' => [
                ['id' => 1, 'name' => 'Banani', 'post_code' => 1213, 'division_name' => 'Dhaka'],
                ['id' => 2, 'name' => 'Gulshan', 'post_code' => 1212, 'division_name' => 'Dhaka'],
            ],
        ]),
    ]);

    $shipment = adapterShipment('redx');
    $adapter = app(CourierManager::class)->adapterFor($shipment->courierAccount()->firstOrFail());

    $areas = $adapter->coverageAreas();

    expect($areas)->toHaveCount(2)
        ->and($areas->first()['name'])->toBe('Banani')
        ->and($areas->first()['type'])->toBe('area');
});

test('cancelShipment reports unsupported for all three couriers', function (string $courier) {
    $shipment = adapterShipment($courier);
    $adapter = app(CourierManager::class)->adapterFor($shipment->courierAccount()->firstOrFail());

    $response = $adapter->cancelShipment($shipment);

    expect($response->successful)->toBeFalse()
        ->and($response->message)->toContain('cancel');
})->with(['steadfast', 'pathao', 'redx']);
