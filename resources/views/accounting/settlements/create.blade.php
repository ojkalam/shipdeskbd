<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Record COD Payout') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if ($errors->has('shipment_ids'))
                    <div class="p-4 mb-4 bg-red-100 text-red-800 rounded-md">{{ $errors->first('shipment_ids') }}</div>
                @endif

                <form method="POST" action="{{ route('settlements.store') }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <x-input-label for="reference" :value="__('Payout reference')" />
                            <x-text-input id="reference" name="reference" type="text" class="mt-1 block w-full" :value="old('reference')" required />
                            <x-input-error :messages="$errors->get('reference')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="payout_date" :value="__('Payout date')" />
                            <x-text-input id="payout_date" name="payout_date" type="date" class="mt-1 block w-full" :value="old('payout_date', now()->toDateString())" required />
                            <x-input-error :messages="$errors->get('payout_date')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="payout_amount" :value="__('Amount received ৳')" />
                            <x-text-input id="payout_amount" name="payout_amount" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('payout_amount')" required />
                            <x-input-error :messages="$errors->get('payout_amount')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="courier_account_id" :value="__('Courier account')" />
                            <select id="courier_account_id" name="courier_account_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">{{ __('Mixed / other') }}</option>
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}" @selected(old('courier_account_id') == $account->id)>{{ ucfirst($account->courier) }} — {{ $account->label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <x-input-label for="notes" :value="__('Notes')" />
                        <x-text-input id="notes" name="notes" type="text" class="mt-1 block w-full" :value="old('notes')" />
                    </div>

                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('Unsettled delivered COD shipments') }}</h3>
                        @if ($shipments->isEmpty())
                            <p class="text-sm text-gray-500">{{ __('Nothing to settle — all delivered COD shipments are reconciled.') }}</p>
                        @else
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead>
                                    <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                                        <th class="py-2 w-8"></th>
                                        <th class="py-2">{{ __('Order') }}</th>
                                        <th class="py-2">{{ __('Courier') }}</th>
                                        <th class="py-2">{{ __('Tracking') }}</th>
                                        <th class="py-2 text-right">{{ __('COD') }}</th>
                                        <th class="py-2 text-right">{{ __('Fee') }}</th>
                                        <th class="py-2 text-right">{{ __('Expected') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($shipments as $shipment)
                                        <tr>
                                            <td class="py-2">
                                                <input type="checkbox" name="shipment_ids[]" value="{{ $shipment->id }}" class="rounded border-gray-300"
                                                       @checked(collect(old('shipment_ids', []))->contains($shipment->id))>
                                            </td>
                                            <td class="py-2 font-mono text-xs">{{ $shipment->order?->order_number }}</td>
                                            <td class="py-2">{{ ucfirst($shipment->courier) }}</td>
                                            <td class="py-2 font-mono text-xs">{{ $shipment->tracking_id }}</td>
                                            <td class="py-2 text-right">৳{{ number_format($shipment->cod_amount_paisa / 100, 2) }}</td>
                                            <td class="py-2 text-right">৳{{ number_format(($shipment->delivery_fee_paisa ?? 0) / 100, 2) }}</td>
                                            <td class="py-2 text-right font-medium">৳{{ number_format(\App\Models\CodSettlement::expectedForShipment($shipment) / 100, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('settlements.index') }}" class="px-4 py-2 text-sm text-gray-600">{{ __('Cancel') }}</a>
                        <x-primary-button>{{ __('Reconcile') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
