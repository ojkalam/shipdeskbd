<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Orders') }}</h2>
            @can('create', \App\Models\Order::class)
                <a href="{{ route('orders.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                    {{ __('New Order') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="flex flex-wrap gap-3 items-end mb-6">
                    <div>
                        <x-input-label for="q" :value="__('Search')" />
                        <x-text-input id="q" name="q" type="text" class="mt-1 block w-40" :value="request('q')" placeholder="{{ __('# / name / phone') }}" />
                    </div>
                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block border-gray-300 rounded-md shadow-sm">
                            <option value="">{{ __('All') }}</option>
                            @foreach (\App\Enums\OrderStatus::cases() as $status)
                                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ ucfirst($status->value) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="channel" :value="__('Channel')" />
                        <select id="channel" name="channel" class="mt-1 block border-gray-300 rounded-md shadow-sm">
                            <option value="">{{ __('All') }}</option>
                            @foreach (\App\Enums\OrderChannel::cases() as $channel)
                                <option value="{{ $channel->value }}" @selected(request('channel') === $channel->value)>{{ ucfirst($channel->value) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="assignee" :value="__('Assignee')" />
                        <select id="assignee" name="assignee" class="mt-1 block border-gray-300 rounded-md shadow-sm">
                            <option value="">{{ __('All') }}</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}" @selected(request('assignee') == $member->id)>{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="from" :value="__('From')" />
                        <x-text-input id="from" name="from" type="date" class="mt-1 block" :value="request('from')" />
                    </div>
                    <div>
                        <x-input-label for="to" :value="__('To')" />
                        <x-text-input id="to" name="to" type="date" class="mt-1 block" :value="request('to')" />
                    </div>
                    <div>
                        <x-input-label for="customer_tag" :value="__('Customer tag')" />
                        <x-text-input id="customer_tag" name="customer_tag" type="text" class="mt-1 block w-28" :value="request('customer_tag')" />
                    </div>
                    <label class="inline-flex items-center pb-2">
                        <input type="checkbox" name="mine" value="1" class="rounded border-gray-300" @checked(request('mine'))>
                        <span class="ms-2 text-sm text-gray-600">{{ __('My orders') }}</span>
                    </label>
                    <x-secondary-button type="submit">{{ __('Filter') }}</x-secondary-button>
                </form>

                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="py-2">{{ __('Order #') }}</th>
                            <th class="py-2">{{ __('Customer') }}</th>
                            <th class="py-2">{{ __('Channel') }}</th>
                            <th class="py-2 text-right">{{ __('Total') }}</th>
                            <th class="py-2">{{ __('Payment') }}</th>
                            <th class="py-2">{{ __('Status') }}</th>
                            <th class="py-2">{{ __('Assignee') }}</th>
                            <th class="py-2">{{ __('Date') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($orders as $order)
                            <tr>
                                <td class="py-3">
                                    <a href="{{ route('orders.show', $order) }}" class="text-indigo-600 hover:underline font-mono text-xs">{{ $order->order_number }}</a>
                                </td>
                                <td class="py-3">{{ $order->ship_name }}<br><span class="text-xs text-gray-500 font-mono">{{ $order->ship_phone }}</span></td>
                                <td class="py-3">{{ ucfirst($order->channel->value) }}</td>
                                <td class="py-3 text-right">৳{{ number_format($order->total_paisa / 100, 2) }}</td>
                                <td class="py-3 uppercase text-xs">{{ $order->payment_method->value }}</td>
                                <td class="py-3"><x-order-status :status="$order->status" /></td>
                                <td class="py-3">{{ $order->assignee?->name ?? '—' }}</td>
                                <td class="py-3">{{ $order->created_at->format('d M, H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="py-6 text-center text-gray-500">{{ __('No orders found.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $orders->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
