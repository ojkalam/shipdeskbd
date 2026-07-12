<div x-data="{ rows: {{ json_encode($rows) }} }">
    <div class="flex justify-between items-center mb-2">
        <h4 class="font-medium text-gray-900">{{ __('Variants') }}</h4>
        <x-secondary-button type="button" @click="rows.push({ id: null, sku: '', name: '', cost_price: '', selling_price: '', low_stock_threshold: 5 })">
            {{ __('Add variant') }}
        </x-secondary-button>
    </div>

    <template x-for="(row, index) in rows" :key="index">
        <div class="grid grid-cols-12 gap-2 mb-2 items-start">
            <input type="hidden" :name="`variants[${index}][id]`" :value="row.id ?? ''">
            <div class="col-span-3">
                <input type="text" :name="`variants[${index}][sku]`" x-model="row.sku" placeholder="SKU *" required
                       class="w-full border-gray-300 rounded-md shadow-sm text-sm">
            </div>
            <div class="col-span-3">
                <input type="text" :name="`variants[${index}][name]`" x-model="row.name" placeholder="{{ __('Variant name (optional)') }}"
                       class="w-full border-gray-300 rounded-md shadow-sm text-sm">
            </div>
            <div class="col-span-2">
                <input type="number" step="0.01" min="0" :name="`variants[${index}][cost_price]`" x-model="row.cost_price" placeholder="{{ __('Cost ৳') }}"
                       class="w-full border-gray-300 rounded-md shadow-sm text-sm">
            </div>
            <div class="col-span-2">
                <input type="number" step="0.01" min="0" :name="`variants[${index}][selling_price]`" x-model="row.selling_price" placeholder="{{ __('Price ৳ *') }}" required
                       class="w-full border-gray-300 rounded-md shadow-sm text-sm">
            </div>
            <div class="col-span-1">
                <input type="number" min="0" :name="`variants[${index}][low_stock_threshold]`" x-model="row.low_stock_threshold" placeholder="{{ __('Low') }}"
                       class="w-full border-gray-300 rounded-md shadow-sm text-sm">
            </div>
            <div class="col-span-1 pt-1">
                <button type="button" class="text-red-600 text-sm" x-show="rows.length > 1" @click="rows.splice(index, 1)">✕</button>
            </div>
        </div>
    </template>
</div>
