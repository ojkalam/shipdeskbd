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
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('bulk_dispatch_report'))
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-3">{{ __('Bulk dispatch report') }}</h3>
                    <ul class="space-y-1 text-sm">
                        @foreach (session('bulk_dispatch_report') as $row)
                            <li class="{{ $row['ok'] ? 'text-green-700' : 'text-red-700' }}">
                                <span class="font-mono text-xs">{{ $row['order'] }}</span> — {{ $row['message'] }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if ($errors->has('dispatch'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ $errors->first('dispatch') }}</div>
            @endif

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
                    <div>
                        <x-input-label for="courier" :value="__('Delivery partner')" />
                        <select id="courier" name="courier" class="mt-1 block border-gray-300 rounded-md shadow-sm">
                            <option value="">{{ __('All') }}</option>
                            @foreach ($courierAccounts->pluck('courier')->unique() as $courier)
                                <option value="{{ $courier }}" @selected(request('courier') === $courier)>{{ ucfirst($courier) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <label class="inline-flex items-center pb-2">
                        <input type="checkbox" name="mine" value="1" class="rounded border-gray-300" @checked(request('mine'))>
                        <span class="ms-2 text-sm text-gray-600">{{ __('My orders') }}</span>
                    </label>
                    <x-secondary-button type="submit">{{ __('Filter') }}</x-secondary-button>
                </form>

                <form method="POST" action="{{ route('orders.bulk-dispatch') }}" id="bulk-dispatch-form">
                    @csrf
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            @can('create', \App\Models\Shipment::class)
                                <th class="py-2 w-8"></th>
                            @endcan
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
                                @can('create', \App\Models\Shipment::class)
                                    <td class="py-3">
                                        @if ($order->status === \App\Enums\OrderStatus::Approved)
                                            <input type="checkbox" name="order_ids[]" value="{{ $order->id }}" form="bulk-dispatch-form" class="rounded border-gray-300">
                                        @endif
                                    </td>
                                @endcan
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
                            <tr><td colspan="9" class="py-6 text-center text-gray-500">{{ __('No orders found.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>

                @can('create', \App\Models\Shipment::class)
                    @if ($courierAccounts->isNotEmpty())
                        <div class="mt-4 flex gap-3 items-center border-t pt-4">
                            <span class="text-sm text-gray-600">{{ __('Bulk dispatch selected (approved) orders to:') }}</span>
                            <select name="courier_account_id" form="bulk-dispatch-form" required class="border-gray-300 rounded-md shadow-sm text-sm">
                                @foreach ($courierAccounts as $account)
                                    <option value="{{ $account->id }}">{{ ucfirst($account->courier) }} — {{ $account->label }}</option>
                                @endforeach
                            </select>
                            <button type="submit" form="bulk-dispatch-form" class="px-3 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                                {{ __('Dispatch') }}
                            </button>
                        </div>
                    @endif
                @endcan
                </form>
                <div class="mt-4">{{ $orders->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
