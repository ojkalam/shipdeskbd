<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dispatch Order') }} {{ $order->order_number }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($errors->has('dispatch'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ $errors->first('dispatch') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-sm">
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <p class="text-gray-500">{{ __('Deliver to') }}</p>
                        <p class="font-medium">{{ $order->ship_name }} · {{ $order->ship_phone }}</p>
                        <p class="text-gray-600">{{ $order->shippingAddress() }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">{{ __('COD to collect') }}</p>
                        <p class="font-medium">৳{{ number_format($order->cod_amount_paisa / 100, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">{{ __('Status') }}</p>
                        <x-order-status :status="$order->status" />
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                {{-- Step 1: choose the courier account (GET reload keeps it simple + testable) --}}
                <form method="GET" action="{{ route('orders.dispatch.create', $order) }}" class="flex gap-3 items-end mb-6">
                    <div class="flex-1">
                        <x-input-label for="courier_account" :value="__('Courier account')" />
                        <select id="courier_account" name="courier_account" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" onchange="this.form.submit()">
                            <option value="">{{ __('Select courier') }}</option>
                            @foreach ($accounts as $candidate)
                                <option value="{{ $candidate->id }}" @selected($account?->id === $candidate->id)>
                                    {{ ucfirst($candidate->courier) }} — {{ $candidate->label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <x-secondary-button type="submit">{{ __('Choose') }}</x-secondary-button>
                </form>

                @if ($account)
                    @if ($account->courier === 'pathao')
                        {{-- Cascading city → zone → area (GET) --}}
                        <form method="GET" action="{{ route('orders.dispatch.create', $order) }}" class="grid grid-cols-2 gap-3 mb-6">
                            <input type="hidden" name="courier_account" value="{{ $account->id }}">
                            <div>
                                <x-input-label for="city" :value="__('City')" />
                                <select id="city" name="city" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" onchange="this.form.submit()">
                                    <option value="">{{ __('Select city') }}</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->external_id }}" @selected((string) $cityId === $city->external_id)>{{ $city->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="zone" :value="__('Zone')" />
                                <select id="zone" name="zone" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" onchange="this.form.submit()">
                                    <option value="">{{ __('Select zone') }}</option>
                                    @foreach ($zones as $zone)
                                        <option value="{{ $zone->external_id }}" @selected((string) $zoneId === $zone->external_id)>{{ $zone->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                        @if ($cities->isEmpty())
                            <p class="text-sm text-yellow-700 bg-yellow-50 p-3 rounded-md mb-4">
                                {{ __('No Pathao areas cached yet — run "Sync areas" on the courier account first.') }}
                            </p>
                        @endif
                    @elseif ($account->courier === 'redx')
                        <form method="GET" action="{{ route('orders.dispatch.create', $order) }}" class="flex gap-3 items-end mb-6">
                            <input type="hidden" name="courier_account" value="{{ $account->id }}">
                            <div class="flex-1">
                                <x-input-label for="area_q" :value="__('Search delivery area')" />
                                <x-text-input id="area_q" name="area_q" type="text" class="mt-1 block w-full" :value="request('area_q')" placeholder="{{ $order->ship_area ?? __('Area name') }}" />
                            </div>
                            <x-secondary-button type="submit">{{ __('Search') }}</x-secondary-button>
                        </form>
                    @endif

                    {{-- Step 2: dispatch --}}
                    <form method="POST" action="{{ route('orders.dispatch.store', $order) }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="courier_account_id" value="{{ $account->id }}">

                        @if ($account->courier === 'pathao')
                            <input type="hidden" name="pathao_city_id" value="{{ $cityId }}">
                            <input type="hidden" name="pathao_zone_id" value="{{ $zoneId }}">
                            <div>
                                <x-input-label for="pathao_area_id" :value="__('Area')" />
                                <select id="pathao_area_id" name="pathao_area_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">{{ __('Select area') }}</option>
                                    @foreach ($areas as $area)
                                        <option value="{{ $area->external_id }}" @selected(($cachedMap['pathao_area_id'] ?? null) == $area->external_id)>{{ $area->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @elseif ($account->courier === 'redx')
                            <div>
                                <x-input-label for="redx_area_id" :value="__('Delivery area')" />
                                <select id="redx_area_id" name="redx_area_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                        onchange="document.getElementById('redx_area_name').value = this.options[this.selectedIndex].dataset.name ?? ''">
                                    <option value="">{{ __('Select area') }}</option>
                                    @foreach ($redxAreas as $area)
                                        <option value="{{ $area->external_id }}" data-name="{{ $area->name }}" @selected(($cachedMap['redx_area_id'] ?? null) == $area->external_id)>{{ $area->name }}</option>
                                    @endforeach
                                </select>
                                <input type="hidden" id="redx_area_name" name="redx_area_name" value="{{ $cachedMap['redx_area_name'] ?? '' }}">
                                @if ($redxAreas->isEmpty())
                                    <p class="text-sm text-yellow-700 mt-2">{{ __('No RedX areas cached — run "Sync areas" on the courier account first.') }}</p>
                                @endif
                            </div>
                        @else
                            <p class="text-sm text-gray-600">{{ __('Steadfast delivers against the free-text address above — no area mapping needed.') }}</p>
                        @endif

                        <div>
                            <x-input-label for="weight" :value="__('Weight (kg)')" />
                            <x-text-input id="weight" name="weight" type="number" step="0.1" min="0.1" class="mt-1 block w-40" :value="old('weight', '0.5')" />
                        </div>

                        <div class="flex justify-end gap-3">
                            <a href="{{ route('orders.show', $order) }}" class="px-4 py-2 text-sm text-gray-600">{{ __('Cancel') }}</a>
                            <x-primary-button>{{ __('Create Shipment') }}</x-primary-button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
