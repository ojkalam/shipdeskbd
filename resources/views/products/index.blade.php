<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Products') }}</h2>
            @can('create', \App\Models\Product::class)
                <a href="{{ route('products.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                    {{ __('New Product') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'product-created')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Product created.') }}</div>
            @elseif (session('status') === 'product-updated')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Product updated.') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="flex flex-wrap gap-3 items-end mb-6">
                    <div>
                        <x-input-label for="q" :value="__('Search')" />
                        <x-text-input id="q" name="q" type="text" class="mt-1 block" :value="request('q')" placeholder="Name or SKU" />
                    </div>
                    <div>
                        <x-input-label for="category" :value="__('Category')" />
                        <select id="category" name="category" class="mt-1 block border-gray-300 rounded-md shadow-sm">
                            <option value="">{{ __('All') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block border-gray-300 rounded-md shadow-sm">
                            <option value="">{{ __('All') }}</option>
                            <option value="active" @selected(request('status') === 'active')>{{ __('Active') }}</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>{{ __('Inactive') }}</option>
                        </select>
                    </div>
                    <x-secondary-button type="submit">{{ __('Filter') }}</x-secondary-button>
                </form>

                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="py-2">{{ __('Product') }}</th>
                            <th class="py-2">{{ __('Category') }}</th>
                            <th class="py-2">{{ __('Variants (SKU)') }}</th>
                            <th class="py-2">{{ __('Price') }}</th>
                            <th class="py-2">{{ __('Status') }}</th>
                            <th class="py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($products as $product)
                            <tr>
                                <td class="py-3 font-medium text-gray-900">{{ $product->name }}</td>
                                <td class="py-3">{{ $product->category?->name ?? '—' }}</td>
                                <td class="py-3">
                                    @foreach ($product->variants as $variant)
                                        <span class="inline-block mr-1 mb-1 px-2 py-0.5 text-xs bg-gray-100 rounded font-mono">{{ $variant->sku }}</span>
                                    @endforeach
                                </td>
                                <td class="py-3">
                                    @php $prices = $product->variants->pluck('selling_price_paisa'); @endphp
                                    @if ($prices->isNotEmpty())
                                        ৳{{ number_format($prices->min() / 100) }}@if($prices->min() !== $prices->max()) – ৳{{ number_format($prices->max() / 100) }}@endif
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="py-3">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-600' }}">
                                        {{ $product->is_active ? __('Active') : __('Inactive') }}
                                    </span>
                                </td>
                                <td class="py-3 text-right">
                                    @can('update', $product)
                                        <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:underline">{{ __('Edit') }}</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-gray-500">{{ __('No products found.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">{{ $products->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
