<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Purchase Order') }} {{ $purchaseOrder->reference }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'po-created')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Purchase order created.') }}</div>
            @elseif (session('status') === 'po-received')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Purchase order received — stock updated.') }}</div>
            @elseif (session('status') === 'po-cancelled')
                <div class="p-4 bg-yellow-100 text-yellow-800 rounded-md">{{ __('Purchase order cancelled.') }}</div>
            @endif
            @if ($errors->has('status'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ $errors->first('status') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="flex justify-between">
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Supplier') }}</p>
                        <p class="font-medium">{{ $purchaseOrder->supplier_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Warehouse') }}</p>
                        <p class="font-medium">{{ $purchaseOrder->warehouse?->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Status') }}</p>
                        <span @class([
                            'px-2 py-1 text-xs rounded-full',
                            'bg-yellow-100 text-yellow-800' => $purchaseOrder->status === \App\Enums\PurchaseOrderStatus::Ordered,
                            'bg-green-100 text-green-800' => $purchaseOrder->status === \App\Enums\PurchaseOrderStatus::Received,
                            'bg-gray-200 text-gray-600' => $purchaseOrder->status === \App\Enums\PurchaseOrderStatus::Cancelled,
                        ])>{{ ucfirst($purchaseOrder->status->value) }}</span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Total') }}</p>
                        <p class="font-medium">৳{{ number_format($purchaseOrder->totalPaisa() / 100, 2) }}</p>
                    </div>
                </div>

                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="py-2">{{ __('Product') }}</th>
                            <th class="py-2">{{ __('SKU') }}</th>
                            <th class="py-2 text-right">{{ __('Qty') }}</th>
                            <th class="py-2 text-right">{{ __('Unit cost') }}</th>
                            <th class="py-2 text-right">{{ __('Line total') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($purchaseOrder->items as $item)
                            <tr>
                                <td class="py-2">{{ $item->variant?->product?->name }}{{ $item->variant?->name ? ' — '.$item->variant->name : '' }}</td>
                                <td class="py-2 font-mono text-xs">{{ $item->variant?->sku }}</td>
                                <td class="py-2 text-right">{{ $item->quantity }}</td>
                                <td class="py-2 text-right">৳{{ number_format($item->unit_cost_paisa / 100, 2) }}</td>
                                <td class="py-2 text-right">৳{{ number_format($item->quantity * $item->unit_cost_paisa / 100, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($purchaseOrder->notes)
                    <p class="text-sm text-gray-600">{{ $purchaseOrder->notes }}</p>
                @endif

                @if ($purchaseOrder->status === \App\Enums\PurchaseOrderStatus::Ordered)
                    <div class="flex gap-3">
                        @can('receive', $purchaseOrder)
                            <form method="POST" action="{{ route('purchase-orders.receive', $purchaseOrder) }}">
                                @csrf
                                <x-primary-button>{{ __('Mark as Received') }}</x-primary-button>
                            </form>
                        @endcan
                        @can('cancel', $purchaseOrder)
                            <form method="POST" action="{{ route('purchase-orders.cancel', $purchaseOrder) }}">
                                @csrf
                                <x-danger-button>{{ __('Cancel PO') }}</x-danger-button>
                            </form>
                        @endcan
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
