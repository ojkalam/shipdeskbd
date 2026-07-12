<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('New Order') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($errors->has('plan_limit'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">
                    {{ $errors->first('plan_limit') }}
                    @can('billing.manage')
                        <a href="{{ route('billing.index') }}" class="underline font-medium">{{ __('Upgrade plan') }}</a>
                    @endcan
                </div>
            @endif
            @if ($errors->has('stock'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ $errors->first('stock') }}</div>
            @endif

            <form method="POST" action="{{ route('orders.store') }}"
                  x-data="{ items: {{ json_encode(old('items', [['product_variant_id' => '', 'quantity' => 1, 'unit_price' => '']])) }} }">
                @csrf
                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Customer') }}</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="customer_phone" :value="__('Phone')" />
                                <x-text-input id="customer_phone" name="customer[phone]" type="text" class="mt-1 block w-full" :value="old('customer.phone')" required />
                                <x-input-error :messages="$errors->get('customer.phone')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="customer_name" :value="__('Name')" />
                                <x-text-input id="customer_name" name="customer[name]" type="text" class="mt-1 block w-full" :value="old('customer.name')" required />
                                <x-input-error :messages="$errors->get('customer.name')" class="mt-2" />
                            </div>
                        </div>
                        <div>
                            <x-input-label for="customer_address" :value="__('Address')" />
                            <x-text-input id="customer_address" name="customer[address_line]" type="text" class="mt-1 block w-full" :value="old('customer.address_line')" />
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="customer_city" :value="__('City')" />
                                <x-text-input id="customer_city" name="customer[city]" type="text" class="mt-1 block w-full" :value="old('customer.city')" />
                            </div>
                            <div>
                                <x-input-label for="customer_zone" :value="__('Zone')" />
                                <x-text-input id="customer_zone" name="customer[zone]" type="text" class="mt-1 block w-full" :value="old('customer.zone')" />
                            </div>
                            <div>
                                <x-input-label for="customer_area" :value="__('Area')" />
                                <x-text-input id="customer_area" name="customer[area]" type="text" class="mt-1 block w-full" :value="old('customer.area')" />
                            </div>
                        </div>
                        <p class="text-xs text-gray-500">{{ __('If a customer with this phone exists, the order attaches to their profile.') }}</p>
                    </div>

                    <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Order details') }}</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="warehouse_id" :value="__('Fulfil from warehouse')" />
                                <select id="warehouse_id" name="warehouse_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}" @selected(old('warehouse_id', $warehouses->firstWhere('is_default', true)?->id) == $warehouse->id)>{{ $warehouse->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('warehouse_id')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="assignee_id" :value="__('Assign to')" />
                                <select id="assignee_id" name="assignee_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">{{ __('Unassigned') }}</option>
                                    @foreach ($members as $member)
                                        <option value="{{ $member->id }}" @selected(old('assignee_id') == $member->id)>{{ $member->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="payment_method" :value="__('Payment')" />
                                <select id="payment_method" name="payment_method" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="cod" @selected(old('payment_method', 'cod') === 'cod')>COD</option>
                                    <option value="prepaid" @selected(old('payment_method') === 'prepaid')>Prepaid</option>
                                </select>
                            </div>
                            <div>
                                <x-input-label for="delivery_charge" :value="__('Delivery ৳')" />
                                <x-text-input id="delivery_charge" name="delivery_charge" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('delivery_charge', '0')" />
                            </div>
                            <div>
                                <x-input-label for="discount" :value="__('Discount ৳')" />
                                <x-text-input id="discount" name="discount" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('discount', '0')" />
                            </div>
                        </div>
                        <div>
                            <x-input-label for="notes" :value="__('Notes')" />
                            <textarea id="notes" name="notes" rows="2"
                                      class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6 mt-6 space-y-3">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Items') }}</h3>
                        <x-secondary-button type="button" @click="items.push({ product_variant_id: '', quantity: 1, unit_price: '' })">
                            {{ __('Add item') }}
                        </x-secondary-button>
                    </div>

                    <template x-for="(item, index) in items" :key="index">
                        <div class="grid grid-cols-12 gap-2">
                            <div class="col-span-7">
                                <select :name="`items[${index}][product_variant_id]`" x-model="item.product_variant_id" required
                                        class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                                    <option value="">{{ __('Select product / SKU') }}</option>
                                    @foreach ($variants as $variant)
                                        <option value="{{ $variant->id }}">{{ $variant->product?->name }}{{ $variant->name ? ' — '.$variant->name : '' }} ({{ $variant->sku }}) — ৳{{ number_format($variant->selling_price_paisa / 100, 2) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-span-2">
                                <input type="number" min="1" :name="`items[${index}][quantity]`" x-model="item.quantity" placeholder="{{ __('Qty') }}" required
                                       class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                            </div>
                            <div class="col-span-2">
                                <input type="number" step="0.01" min="0" :name="`items[${index}][unit_price]`" x-model="item.unit_price" placeholder="{{ __('Price ৳ (auto)') }}"
                                       class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                            </div>
                            <div class="col-span-1 pt-1">
                                <button type="button" class="text-red-600 text-sm" x-show="items.length > 1" @click="items.splice(index, 1)">✕</button>
                            </div>
                        </div>
                    </template>
                    @foreach ($errors->get('items.*') as $messages)
                        @foreach ($messages as $message)
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @endforeach
                    @endforeach

                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('orders.index') }}" class="px-4 py-2 text-sm text-gray-600">{{ __('Cancel') }}</a>
                        <x-primary-button>{{ __('Create Order') }}</x-primary-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
