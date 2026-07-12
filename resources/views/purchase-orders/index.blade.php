<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Purchase Orders') }}</h2>
            @can('create', \App\Models\PurchaseOrder::class)
                <a href="{{ route('purchase-orders.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                    {{ __('New PO') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="flex gap-3 items-end mb-6">
                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block border-gray-300 rounded-md shadow-sm">
                            <option value="">{{ __('All') }}</option>
                            @foreach (\App\Enums\PurchaseOrderStatus::cases() as $status)
                                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ ucfirst($status->value) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <x-secondary-button type="submit">{{ __('Filter') }}</x-secondary-button>
                </form>

                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="py-2">{{ __('Reference') }}</th>
                            <th class="py-2">{{ __('Supplier') }}</th>
                            <th class="py-2">{{ __('Warehouse') }}</th>
                            <th class="py-2">{{ __('Items') }}</th>
                            <th class="py-2">{{ __('Status') }}</th>
                            <th class="py-2">{{ __('Created') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($purchaseOrders as $po)
                            <tr>
                                <td class="py-3">
                                    <a href="{{ route('purchase-orders.show', $po) }}" class="text-indigo-600 hover:underline font-mono text-xs">{{ $po->reference }}</a>
                                </td>
                                <td class="py-3">{{ $po->supplier_name }}</td>
                                <td class="py-3">{{ $po->warehouse?->name }}</td>
                                <td class="py-3">{{ $po->items_count }}</td>
                                <td class="py-3">
                                    <span @class([
                                        'px-2 py-1 text-xs rounded-full',
                                        'bg-yellow-100 text-yellow-800' => $po->status === \App\Enums\PurchaseOrderStatus::Ordered,
                                        'bg-green-100 text-green-800' => $po->status === \App\Enums\PurchaseOrderStatus::Received,
                                        'bg-gray-200 text-gray-600' => $po->status === \App\Enums\PurchaseOrderStatus::Cancelled,
                                    ])>{{ ucfirst($po->status->value) }}</span>
                                </td>
                                <td class="py-3">{{ $po->created_at->toFormattedDateString() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-gray-500">{{ __('No purchase orders yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $purchaseOrders->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
