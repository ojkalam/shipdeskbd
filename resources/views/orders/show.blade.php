<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Order') }} {{ $order->order_number }}
                <x-order-status :status="$order->status" />
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('orders.invoice', $order) }}" class="px-3 py-2 text-sm border border-gray-300 rounded-md hover:bg-gray-50">{{ __('Invoice PDF') }}</a>
                <a href="{{ route('orders.packing-slip', $order) }}" class="px-3 py-2 text-sm border border-gray-300 rounded-md hover:bg-gray-50">{{ __('Packing Slip') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'shipment-queued')
                <div class="p-4 bg-blue-100 text-blue-800 rounded-md">{{ __('Shipment queued — the consignment is being booked with the courier.') }}</div>
            @elseif (session('status') === 'shipment-synced')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Shipment status refreshed from the courier.') }}</div>
            @elseif (session('status') === 'order-created')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Order created.') }}</div>
            @elseif (session('status') === 'order-transitioned')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Order status updated.') }}</div>
            @elseif (session('status') === 'order-assigned')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Order assignment updated.') }}</div>
            @endif
            @if ($errors->has('status'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ $errors->first('status') }}</div>
            @endif
            @if ($errors->has('stock'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ $errors->first('stock') }}</div>
            @endif
            @if ($errors->has('dispatch'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ $errors->first('dispatch') }}</div>
            @endif
            @if ($errors->has('risk'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ $errors->first('risk') }}</div>
            @endif

            @if ($fraudScore !== null || $duplicates->isNotEmpty())
                <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                    @if ($fraudScore !== null)
                        <div class="flex items-center gap-3">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('Delivery success meter') }}</h3>
                            @php $band = $fraudScore->band(); @endphp
                            <span @class([
                                'px-3 py-1 text-sm rounded-full font-medium',
                                'bg-green-100 text-green-800' => $band === 'green',
                                'bg-yellow-100 text-yellow-800' => $band === 'yellow',
                                'bg-red-100 text-red-800' => $band === 'red',
                                'bg-gray-200 text-gray-600' => $band === 'unknown',
                            ])>
                                @if ($band === 'unknown')
                                    {{ __('No history') }}
                                @else
                                    {{ number_format($fraudScore->successRate * 100) }}% {{ __('success') }}
                                @endif
                            </span>
                            @if ($fraudScore->total > 0)
                                <span class="text-sm text-gray-500">
                                    {{ $fraudScore->delivered }}/{{ $fraudScore->total }} {{ __('delivered') }},
                                    {{ $fraudScore->returned }} {{ __('returned') }}
                                </span>
                            @endif
                        </div>
                    @endif

                    @if ($duplicates->isNotEmpty())
                        <div class="p-3 bg-yellow-50 text-yellow-800 rounded-md text-sm">
                            <p class="font-medium">{{ __('Possible duplicate order!') }}</p>
                            <ul class="mt-1 space-y-0.5">
                                @foreach ($duplicates as $duplicate)
                                    <li>
                                        <a href="{{ route('orders.show', $duplicate) }}" class="underline font-mono text-xs">{{ $duplicate->order_number }}</a>
                                        — ৳{{ number_format($duplicate->total_paisa / 100, 2) }},
                                        {{ $duplicate->created_at->diffForHumans() }},
                                        {{ ucfirst($duplicate->status->value) }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Items') }}</h3>
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead>
                                <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                                    <th class="py-2">{{ __('Item') }}</th>
                                    <th class="py-2">{{ __('SKU') }}</th>
                                    <th class="py-2 text-right">{{ __('Qty') }}</th>
                                    <th class="py-2 text-right">{{ __('Unit') }}</th>
                                    <th class="py-2 text-right">{{ __('Total') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td class="py-2">{{ $item->name }}</td>
                                        <td class="py-2 font-mono text-xs">{{ $item->sku ?? '—' }}</td>
                                        <td class="py-2 text-right">{{ $item->quantity }}</td>
                                        <td class="py-2 text-right">৳{{ number_format($item->unit_price_paisa / 100, 2) }}</td>
                                        <td class="py-2 text-right">৳{{ number_format($item->lineTotalPaisa() / 100, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="text-sm">
                                <tr><td colspan="4" class="py-1 text-right text-gray-500">{{ __('Subtotal') }}</td><td class="py-1 text-right">৳{{ number_format($order->subtotal_paisa / 100, 2) }}</td></tr>
                                <tr><td colspan="4" class="py-1 text-right text-gray-500">{{ __('Delivery') }}</td><td class="py-1 text-right">৳{{ number_format($order->delivery_charge_paisa / 100, 2) }}</td></tr>
                                <tr><td colspan="4" class="py-1 text-right text-gray-500">{{ __('Discount') }}</td><td class="py-1 text-right">−৳{{ number_format($order->discount_paisa / 100, 2) }}</td></tr>
                                <tr class="font-semibold"><td colspan="4" class="py-1 text-right">{{ __('Total') }}</td><td class="py-1 text-right">৳{{ number_format($order->total_paisa / 100, 2) }}</td></tr>
                                @if ($order->payment_method === \App\Enums\PaymentMethod::Cod)
                                    <tr class="text-red-700"><td colspan="4" class="py-1 text-right">{{ __('COD to collect') }}</td><td class="py-1 text-right">৳{{ number_format($order->cod_amount_paisa / 100, 2) }}</td></tr>
                                @endif
                            </tfoot>
                        </table>
                    </div>

                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('Shipments') }}</h3>
                            @if (in_array($order->status, [\App\Enums\OrderStatus::Approved, \App\Enums\OrderStatus::Packed], true))
                                @can('create', \App\Models\Shipment::class)
                                    <a href="{{ route('orders.dispatch.create', $order) }}" class="px-3 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                                        {{ __('Dispatch to Courier') }}
                                    </a>
                                @endcan
                            @endif
                        </div>
                        @if ($order->shipments->isEmpty())
                            <p class="text-sm text-gray-500">{{ __('Not dispatched yet.') }}</p>
                        @else
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead>
                                    <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                                        <th class="py-2">{{ __('Courier') }}</th>
                                        <th class="py-2">{{ __('Tracking') }}</th>
                                        <th class="py-2">{{ __('Status') }}</th>
                                        <th class="py-2 text-right">{{ __('Fee') }}</th>
                                        <th class="py-2"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($order->shipments as $shipment)
                                        <tr>
                                            <td class="py-3">{{ ucfirst($shipment->courier) }}</td>
                                            <td class="py-3 font-mono text-xs">{{ $shipment->tracking_id ?? '—' }}</td>
                                            <td class="py-3">
                                                <span @class([
                                                    'px-2 py-1 text-xs rounded-full',
                                                    'bg-yellow-100 text-yellow-800' => $shipment->status === \App\Enums\ShipmentStatus::Pending,
                                                    'bg-blue-100 text-blue-800' => $shipment->status === \App\Enums\ShipmentStatus::Booked,
                                                    'bg-indigo-100 text-indigo-800' => $shipment->status === \App\Enums\ShipmentStatus::InTransit,
                                                    'bg-green-100 text-green-800' => $shipment->status === \App\Enums\ShipmentStatus::Delivered,
                                                    'bg-orange-100 text-orange-800' => $shipment->status === \App\Enums\ShipmentStatus::Returned,
                                                    'bg-red-100 text-red-800' => $shipment->status === \App\Enums\ShipmentStatus::Failed,
                                                    'bg-gray-200 text-gray-600' => $shipment->status === \App\Enums\ShipmentStatus::Cancelled,
                                                ])>{{ ucfirst(str_replace('_', ' ', $shipment->status->value)) }}</span>
                                                @if ($shipment->error_message)
                                                    <p class="text-xs text-red-600 mt-1">{{ $shipment->error_message }}</p>
                                                @endif
                                            </td>
                                            <td class="py-3 text-right">{{ $shipment->delivery_fee_paisa !== null ? '৳'.number_format($shipment->delivery_fee_paisa / 100, 2) : '—' }}</td>
                                            <td class="py-3 text-right space-x-2 whitespace-nowrap">
                                                @if ($shipment->tracking_id)
                                                    <a href="{{ route('shipments.label', $shipment) }}" class="text-indigo-600 hover:underline text-xs">{{ __('Label') }}</a>
                                                @endif
                                                @can('sync', $shipment)
                                                    @if ($shipment->status->isTrackable())
                                                        <form method="POST" action="{{ route('shipments.sync', $shipment) }}" class="inline">
                                                            @csrf
                                                            <button type="submit" class="text-indigo-600 hover:underline text-xs">{{ __('Sync') }}</button>
                                                        </form>
                                                    @elseif ($shipment->status === \App\Enums\ShipmentStatus::Failed)
                                                        <form method="POST" action="{{ route('shipments.retry', $shipment) }}" class="inline">
                                                            @csrf
                                                            <button type="submit" class="text-indigo-600 hover:underline text-xs">{{ __('Retry') }}</button>
                                                        </form>
                                                    @endif
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>

                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Timeline') }}</h3>
                        <ol class="space-y-3 text-sm">
                            @forelse ($activities as $activity)
                                <li class="flex gap-3">
                                    <span class="text-gray-400 whitespace-nowrap">{{ $activity->created_at->format('d M H:i') }}</span>
                                    <div>
                                        <span class="font-medium">{{ $activity->causer?->name ?? __('System') }}</span>
                                        <span class="text-gray-600">{{ $activity->description }}</span>
                                        @if ($activity->attribute_changes && $activity->attribute_changes->has('attributes'))
                                            <span class="text-gray-500">
                                                @foreach ($activity->attribute_changes['attributes'] as $key => $value)
                                                    @if (($activity->attribute_changes['old'][$key] ?? null) !== $value)
                                                        · {{ $key }}: {{ $activity->attribute_changes['old'][$key] ?? '—' }} → {{ $value ?? '—' }}
                                                    @endif
                                                @endforeach
                                            </span>
                                        @endif
                                    </div>
                                </li>
                            @empty
                                <li class="text-gray-500">{{ __('No activity yet.') }}</li>
                            @endforelse
                        </ol>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 text-sm space-y-2">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('Customer') }}</h3>
                        <p class="font-medium">
                            <a href="{{ route('customers.show', $order->customer) }}" class="text-indigo-600 hover:underline">{{ $order->ship_name }}</a>
                        </p>
                        <p class="font-mono text-xs">{{ $order->ship_phone }}</p>
                        <p class="text-gray-600">{{ $order->shippingAddress() ?: '—' }}</p>
                        <p class="text-gray-500">{{ __('Channel') }}: {{ ucfirst($order->channel->value) }}</p>
                        <p class="text-gray-500">{{ __('Warehouse') }}: {{ $order->warehouse?->name }}</p>
                        @if ($order->notes)
                            <p class="text-gray-600 border-t pt-2 whitespace-pre-line">{{ $order->notes }}</p>
                        @endif
                    </div>

                    <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Actions') }}</h3>

                        @foreach ($order->status->allowedTransitions() as $target)
                            @can('transition', [$order, $target])
                                <form method="POST" action="{{ route('orders.transition', $order) }}" class="space-y-2">
                                    @csrf
                                    <input type="hidden" name="status" value="{{ $target->value }}">
                                    @if ($target === \App\Enums\OrderStatus::Approved && $fraudScore?->band() === 'red')
                                        <label class="flex items-center text-sm text-red-700">
                                            <input type="checkbox" name="override_risk" value="1" class="rounded border-red-300 me-2">
                                            {{ __('Approve anyway despite poor delivery history') }}
                                        </label>
                                    @endif
                                    @if ($target === \App\Enums\OrderStatus::Returned)
                                        <select name="restore_warehouse_id" class="block w-full border-gray-300 rounded-md shadow-sm text-sm">
                                            @foreach ($warehouses as $warehouse)
                                                <option value="{{ $warehouse->id }}" @selected($order->warehouse_id === $warehouse->id)>{{ __('Restock to') }}: {{ $warehouse->name }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                    <button type="submit" @class([
                                        'w-full px-3 py-2 text-sm rounded-md border',
                                        'border-green-600 text-green-700 hover:bg-green-50' => $target === \App\Enums\OrderStatus::Approved || $target === \App\Enums\OrderStatus::Delivered,
                                        'border-red-500 text-red-600 hover:bg-red-50' => $target === \App\Enums\OrderStatus::Cancelled,
                                        'border-indigo-500 text-indigo-600 hover:bg-indigo-50' => ! in_array($target, [\App\Enums\OrderStatus::Approved, \App\Enums\OrderStatus::Delivered, \App\Enums\OrderStatus::Cancelled]),
                                    ])>
                                        {{ __('Mark as') }} {{ ucfirst($target->value) }}
                                    </button>
                                </form>
                            @endcan
                        @endforeach

                        @can('assign', $order)
                            <form method="POST" action="{{ route('orders.assign', $order) }}" class="flex gap-2 pt-2 border-t">
                                @csrf
                                @method('PATCH')
                                <select name="assignee_id" class="block flex-1 border-gray-300 rounded-md shadow-sm text-sm">
                                    <option value="">{{ __('Unassigned') }}</option>
                                    @foreach ($members as $member)
                                        <option value="{{ $member->id }}" @selected($order->assignee_id === $member->id)>{{ $member->name }}</option>
                                    @endforeach
                                </select>
                                <x-secondary-button type="submit">{{ __('Assign') }}</x-secondary-button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
