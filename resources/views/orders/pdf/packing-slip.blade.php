<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Packing Slip {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .muted { color: #666; }
        .box { border: 1px solid #333; padding: 10px; margin-top: 12px; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 16px; }
        table.items th, table.items td { padding: 6px 8px; border-bottom: 1px solid #ddd; text-align: left; }
        table.items th { background: #f3f4f6; font-size: 11px; text-transform: uppercase; }
        .right { text-align: right !important; }
        .big { font-size: 16px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>{{ $order->tenant?->name }} — Packing Slip</h1>
    <div class="muted">{{ $order->order_number }} · {{ $order->created_at->format('d M Y') }} · Warehouse: {{ $order->warehouse?->name }}</div>

    <div class="box">
        <strong>Deliver to</strong><br>
        <span class="big">{{ $order->ship_name }}</span><br>
        <span class="big">{{ $order->ship_phone }}</span><br>
        {{ $order->shippingAddress() }}
    </div>

    @if ($order->cod_amount_paisa > 0)
        <div class="box">
            <span class="big">COD: Tk {{ number_format($order->cod_amount_paisa / 100, 2) }}</span>
        </div>
    @endif

    <table class="items">
        <thead>
            <tr>
                <th>Item</th>
                <th>SKU</th>
                <th class="right">Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->sku ?? '—' }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if ($order->notes)
        <div class="box">
            <strong>Notes</strong><br>
            {{ $order->notes }}
        </div>
    @endif
</body>
</html>
