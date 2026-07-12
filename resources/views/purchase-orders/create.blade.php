<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('New Purchase Order') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($errors->has('plan_limit'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">
                    {{ $errors->first('plan_limit') }}
                    @can('billing.manage')
                        <a href="{{ route('billing.index') }}" class="underline font-medium">{{ __('Upgrade plan') }}</a>
                    @endcan
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('purchase-orders.store') }}" class="space-y-4"
                      x-data="{ items: {{ json_encode(old('items', [['product_variant_id' => '', 'quantity' => 1, 'unit_cost' => '']])) }} }">
                    @csrf

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="supplier_name" :value="__('Supplier')" />
                            <x-text-input id="supplier_name" name="supplier_name" type="text" class="mt-1 block w-full" :value="old('supplier_name')" required />
                            <x-input-error :messages="$errors->get('supplier_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="warehouse_id" :value="__('Deliver to warehouse')" />
                            <select id="warehouse_id" name="warehouse_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">{{ __('Select') }}</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}" @selected(old('warehouse_id') == $warehouse->id)>{{ $warehouse->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('warehouse_id')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <h4 class="font-medium text-gray-900">{{ __('Items') }}</h4>
                            <x-secondary-button type="button" @click="items.push({ product_variant_id: '', quantity: 1, unit_cost: '' })">
                                {{ __('Add item') }}
                            </x-secondary-button>
                        </div>

                        <template x-for="(item, index) in items" :key="index">
                            <div class="grid grid-cols-12 gap-2 mb-2">
                                <div class="col-span-7">
                                    <select :name="`items[${index}][product_variant_id]`" x-model="item.product_variant_id" required
                                            class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                                        <option value="">{{ __('Select product / SKU') }}</option>
                                        @foreach ($variants as $variant)
                                            <option value="{{ $variant->id }}">{{ $variant->product?->name }}{{ $variant->name ? ' — '.$variant->name : '' }} ({{ $variant->sku }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-span-2">
                                    <input type="number" min="1" :name="`items[${index}][quantity]`" x-model="item.quantity" placeholder="{{ __('Qty') }}" required
                                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                                </div>
                                <div class="col-span-2">
                                    <input type="number" step="0.01" min="0" :name="`items[${index}][unit_cost]`" x-model="item.unit_cost" placeholder="{{ __('Cost ৳') }}"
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
                    </div>

                    <div>
                        <x-input-label for="notes" :value="__('Notes')" />
                        <textarea id="notes" name="notes" rows="2"
                                  class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('purchase-orders.index') }}" class="px-4 py-2 text-sm text-gray-600">{{ __('Cancel') }}</a>
                        <x-primary-button>{{ __('Create PO') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
