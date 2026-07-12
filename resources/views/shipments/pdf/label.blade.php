<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Label {{ $shipment->tracking_id }}</title>
    <style>
        @page { margin: 12px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        .label { border: 2px solid #111; padding: 14px; width: 100%; }
        .row { width: 100%; }
        .big { font-size: 18px; font-weight: bold; }
        .muted { color: #555; font-size: 10px; text-transform: uppercase; }
        .cod { font-size: 16px; font-weight: bold; border: 2px solid #111; display: inline-block; padding: 4px 10px; margin-top: 8px; }
        .barcode { text-align: center; margin: 14px 0 4px; }
        .barcode img { height: 60px; }
        .tracking { text-align: center; font-family: monospace; font-size: 13px; letter-spacing: 2px; }
        hr { border: none; border-top: 1px dashed #999; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="label">
        <table class="row">
            <tr>
                <td>
                    <div class="muted">From</div>
                    <div class="big">{{ $order->tenant?->name }}</div>
                </td>
                <td style="text-align: right;">
                    <div class="muted">Courier</div>
                    <div class="big">{{ strtoupper($shipment->courier) }}</div>
                </td>
            </tr>
        </table>

        <hr>

        <div class="muted">Deliver to</div>
        <div class="big">{{ $order->ship_name }}</div>
        <div class="big">{{ $order->ship_phone }}</div>
        <div>{{ $order->shippingAddress() }}</div>

        @if ($shipment->cod_amount_paisa > 0)
            <div class="cod">COD: Tk {{ number_format($shipment->cod_amount_paisa / 100, 2) }}</div>
        @endif

        <hr>

        <table class="row">
            <tr>
                <td>
                    <div class="muted">Order</div>
                    <div>{{ $order->order_number }}</div>
                </td>
                <td>
                    <div class="muted">Consignment</div>
                    <div>{{ $shipment->consignment_id }}</div>
                </td>
                <td>
                    <div class="muted">Items</div>
                    <div>{{ $order->items->sum('quantity') }} pc(s)</div>
                </td>
            </tr>
        </table>

        <div class="barcode">
            <img src="data:image/png;base64,{{ $barcode }}" alt="{{ $shipment->tracking_id }}">
        </div>
        <div class="tracking">{{ $shipment->tracking_id }}</div>
    </div>
</body>
</html>
