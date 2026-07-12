<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Settlement') }} {{ $settlement->reference }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'settlement-created')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Payout reconciled.') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">{{ __('Courier') }}</p>
                        <p class="font-medium">{{ $settlement->courierAccount ? ucfirst($settlement->courierAccount->courier) : '—' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">{{ __('Payout date') }}</p>
                        <p class="font-medium">{{ $settlement->payout_date->toFormattedDateString() }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">{{ __('Expected') }}</p>
                        <p class="font-medium">৳{{ number_format($settlement->expected_amount_paisa / 100, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">{{ __('Paid out') }}</p>
                        <p class="font-medium">৳{{ number_format($settlement->payout_amount_paisa / 100, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">{{ __('Variance') }}</p>
                        <p class="font-bold {{ $settlement->variance_paisa === 0 ? 'text-green-700' : 'text-red-700' }}">
                            {{ $settlement->variance_paisa >= 0 ? '+' : '−' }}৳{{ number_format(abs($settlement->variance_paisa) / 100, 2) }}
                        </p>
                    </div>
                </div>
                @if ($settlement->notes)
                    <p class="mt-4 text-sm text-gray-600 border-t pt-3">{{ $settlement->notes }}</p>
                @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Shipments in this settlement') }}</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="py-2">{{ __('Order') }}</th>
                            <th class="py-2">{{ __('Tracking') }}</th>
                            <th class="py-2 text-right">{{ __('COD collected') }}</th>
                            <th class="py-2 text-right">{{ __('Delivery fee') }}</th>
                            <th class="py-2 text-right">{{ __('Expected') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($settlement->shipments as $shipment)
                            <tr>
                                <td class="py-2">
                                    <a href="{{ route('orders.show', $shipment->order_id) }}" class="text-indigo-600 hover:underline font-mono text-xs">
                                        {{ $shipment->order?->order_number }}
                                    </a>
                                </td>
                                <td class="py-2 font-mono text-xs">{{ $shipment->tracking_id }}</td>
                                <td class="py-2 text-right">৳{{ number_format($shipment->cod_amount_paisa / 100, 2) }}</td>
                                <td class="py-2 text-right">৳{{ number_format(($shipment->delivery_fee_paisa ?? 0) / 100, 2) }}</td>
                                <td class="py-2 text-right font-medium">৳{{ number_format(\App\Models\CodSettlement::expectedForShipment($shipment) / 100, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
