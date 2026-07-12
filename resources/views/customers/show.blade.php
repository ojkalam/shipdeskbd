<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $customer->name }}</h2>
            @can('update', $customer)
                <a href="{{ route('customers.edit', $customer) }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                    {{ __('Edit') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'customer-created')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Customer created.') }}</div>
            @elseif (session('status') === 'customer-attached')
                <div class="p-4 bg-blue-100 text-blue-800 rounded-md">{{ __('A customer with this phone already existed — you were attached to the existing profile.') }}</div>
            @elseif (session('status') === 'customer-updated')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Customer updated.') }}</div>
            @elseif (session('status') === 'customers-merged')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Customers merged.') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">{{ __('Phone') }}</p>
                        <p class="font-mono">{{ $customer->phone }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">{{ __('Email') }}</p>
                        <p>{{ $customer->email ?? '—' }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-500">{{ __('Address') }}</p>
                        <p>{{ $customer->fullAddress() ?: '—' }}</p>
                    </div>
                </div>

                @if ($customer->tags)
                    <div class="mt-4">
                        @foreach ($customer->tags as $tag)
                            <span class="inline-block mr-1 px-2 py-0.5 text-xs bg-indigo-50 text-indigo-700 rounded">{{ $tag }}</span>
                        @endforeach
                    </div>
                @endif

                @if ($customer->notes)
                    <div class="mt-4 text-sm text-gray-600 whitespace-pre-line border-t pt-4">{{ $customer->notes }}</div>
                @endif
            </div>

            <div class="grid grid-cols-3 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-sm text-gray-500">{{ __('Orders') }}</p>
                    <p class="text-2xl font-bold">{{ $orderCount }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-sm text-gray-500">{{ __('Lifetime value') }}</p>
                    <p class="text-2xl font-bold">৳{{ number_format($customer->lifetimeValuePaisa() / 100) }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-sm text-gray-500">{{ __('Return rate') }}</p>
                    <p class="text-2xl font-bold">
                        {{ $customer->returnRate() !== null ? number_format($customer->returnRate() * 100, 1).'%' : '—' }}
                    </p>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Order history') }}</h3>
                @if ($orders->isEmpty())
                    <p class="text-sm text-gray-500">{{ __('No orders yet.') }}</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead>
                            <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                                <th class="py-2">{{ __('Order #') }}</th>
                                <th class="py-2 text-right">{{ __('Total') }}</th>
                                <th class="py-2">{{ __('Status') }}</th>
                                <th class="py-2">{{ __('Date') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($orders as $order)
                                <tr>
                                    <td class="py-2">
                                        <a href="{{ route('orders.show', $order) }}" class="text-indigo-600 hover:underline font-mono text-xs">{{ $order->order_number }}</a>
                                    </td>
                                    <td class="py-2 text-right">৳{{ number_format($order->total_paisa / 100, 2) }}</td>
                                    <td class="py-2"><x-order-status :status="$order->status" /></td>
                                    <td class="py-2">{{ $order->created_at->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $orders->links() }}</div>
                @endif
            </div>

            @can('merge', $customer)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('Merge a duplicate into this customer') }}</h3>
                    <p class="text-sm text-gray-500 mb-4">{{ __('The duplicate profile will be deleted; its tags, notes, and history move here.') }}</p>
                    @error('duplicate_id')
                        <p class="text-sm text-red-600 mb-2">{{ $message }}</p>
                    @enderror
                    <form method="POST" action="{{ route('customers.merge', $customer) }}" class="flex gap-3 items-end">
                        @csrf
                        <div class="flex-1">
                            <x-input-label for="duplicate_id" :value="__('Duplicate customer ID')" />
                            <x-text-input id="duplicate_id" name="duplicate_id" type="number" class="mt-1 block w-full" required />
                        </div>
                        <x-danger-button type="submit">{{ __('Merge') }}</x-danger-button>
                    </form>

                    @if ($duplicateCandidates->isNotEmpty())
                        <div class="mt-4 text-sm">
                            <p class="text-gray-500 mb-1">{{ __('Possible duplicates (same name):') }}</p>
                            <ul class="space-y-1">
                                @foreach ($duplicateCandidates as $candidate)
                                    <li>
                                        #{{ $candidate->id }} — {{ $candidate->name }} ({{ $candidate->phone }})
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endcan
        </div>
    </div>
</x-app-layout>
