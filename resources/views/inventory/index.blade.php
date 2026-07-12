<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Inventory') }}</h2>
            <a href="{{ route('warehouses.index') }}" class="text-sm text-indigo-600 hover:underline">{{ __('Manage warehouses') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'stock-adjusted')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Stock adjusted.') }}</div>
            @elseif (session('status') === 'stock-transferred')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Stock transferred.') }}</div>
            @endif
            @if ($errors->has('stock'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ $errors->first('stock') }}</div>
            @endif
            @foreach (['product_variant_id', 'warehouse_id', 'from_warehouse_id', 'to_warehouse_id', 'quantity'] as $field)
                @error($field)
                    <div class="p-2 bg-red-100 text-red-800 rounded-md text-sm">{{ $message }}</div>
                @enderror
            @endforeach

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="flex flex-wrap gap-3 items-end mb-6">
                    <div>
                        <x-input-label for="q" :value="__('Search')" />
                        <x-text-input id="q" name="q" type="text" class="mt-1 block" :value="request('q')" placeholder="Name or SKU" />
                    </div>
                    <div>
                        <x-input-label for="warehouse" :value="__('Warehouse')" />
                        <select id="warehouse" name="warehouse" class="mt-1 block border-gray-300 rounded-md shadow-sm">
                            <option value="">{{ __('All') }}</option>
                            @foreach ($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}" @selected(request('warehouse') == $warehouse->id)>{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <label class="inline-flex items-center pb-2">
                        <input type="checkbox" name="low_stock" value="1" class="rounded border-gray-300" @checked(request('low_stock'))>
                        <span class="ms-2 text-sm text-gray-600">{{ __('Low stock only') }}</span>
                    </label>
                    <x-secondary-button type="submit">{{ __('Filter') }}</x-secondary-button>
                </form>

                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="py-2">{{ __('Product') }}</th>
                            <th class="py-2">{{ __('SKU') }}</th>
                            <th class="py-2">{{ __('Warehouse') }}</th>
                            <th class="py-2 text-right">{{ __('Quantity') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($levels as $level)
                            <tr>
                                <td class="py-3">{{ $level->variant?->product?->name }}{{ $level->variant?->name ? ' — '.$level->variant->name : '' }}</td>
                                <td class="py-3 font-mono text-xs">{{ $level->variant?->sku }}</td>
                                <td class="py-3">{{ $level->warehouse?->name }}</td>
                                <td class="py-3 text-right">
                                    <span class="font-semibold">{{ $level->quantity }}</span>
                                    @if ($level->variant && $level->quantity <= $level->variant->low_stock_threshold)
                                        <span class="ml-2 px-2 py-0.5 text-xs rounded-full bg-red-100 text-red-800">{{ __('Low') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-6 text-center text-gray-500">{{ __('No stock records yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $levels->links() }}</div>
            </div>

            @can('inventory.manage')
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Adjust stock') }}</h3>
                        <form method="POST" action="{{ route('inventory.adjust') }}" class="space-y-3">
                            @csrf
                            <select name="product_variant_id" required class="block w-full border-gray-300 rounded-md shadow-sm text-sm">
                                <option value="">{{ __('Select product / SKU') }}</option>
                                @foreach ($variants as $variant)
                                    <option value="{{ $variant->id }}">{{ $variant->product?->name }}{{ $variant->name ? ' — '.$variant->name : '' }} ({{ $variant->sku }})</option>
                                @endforeach
                            </select>
                            <select name="warehouse_id" required class="block w-full border-gray-300 rounded-md shadow-sm text-sm">
                                <option value="">{{ __('Select warehouse') }}</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                @endforeach
                            </select>
                            <x-text-input name="quantity" type="number" class="block w-full" placeholder="{{ __('Quantity (+ add / − remove)') }}" required />
                            <x-text-input name="note" type="text" class="block w-full" placeholder="{{ __('Note (optional)') }}" />
                            <x-primary-button>{{ __('Adjust') }}</x-primary-button>
                        </form>
                    </div>

                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Transfer stock') }}</h3>
                        <form method="POST" action="{{ route('inventory.transfer') }}" class="space-y-3">
                            @csrf
                            <select name="product_variant_id" required class="block w-full border-gray-300 rounded-md shadow-sm text-sm">
                                <option value="">{{ __('Select product / SKU') }}</option>
                                @foreach ($variants as $variant)
                                    <option value="{{ $variant->id }}">{{ $variant->product?->name }}{{ $variant->name ? ' — '.$variant->name : '' }} ({{ $variant->sku }})</option>
                                @endforeach
                            </select>
                            <div class="grid grid-cols-2 gap-3">
                                <select name="from_warehouse_id" required class="block w-full border-gray-300 rounded-md shadow-sm text-sm">
                                    <option value="">{{ __('From warehouse') }}</option>
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                    @endforeach
                                </select>
                                <select name="to_warehouse_id" required class="block w-full border-gray-300 rounded-md shadow-sm text-sm">
                                    <option value="">{{ __('To warehouse') }}</option>
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <x-text-input name="quantity" type="number" min="1" class="block w-full" placeholder="{{ __('Quantity') }}" required />
                            <x-text-input name="note" type="text" class="block w-full" placeholder="{{ __('Note (optional)') }}" />
                            <x-primary-button>{{ __('Transfer') }}</x-primary-button>
                        </form>
                    </div>
                </div>
            @endcan
        </div>
    </div>
</x-app-layout>
