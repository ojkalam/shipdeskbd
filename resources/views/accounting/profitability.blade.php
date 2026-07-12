<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Channel Profitability') }} — {{ $month->format('F Y') }}</h2>
            <div class="flex gap-3">
                <a href="{{ route('settlements.index') }}" class="text-sm text-indigo-600 hover:underline pt-2">{{ __('Settlements') }}</a>
                <a href="{{ route('expenses.index') }}" class="text-sm text-indigo-600 hover:underline pt-2">{{ __('Expenses') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="flex gap-3 items-end mb-6">
                    <div>
                        <x-input-label for="month" :value="__('Month')" />
                        <x-text-input id="month" name="month" type="month" class="mt-1 block" :value="$month->format('Y-m')" />
                    </div>
                    <x-secondary-button type="submit">{{ __('Show') }}</x-secondary-button>
                </form>

                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="py-2">{{ __('Channel') }}</th>
                            <th class="py-2 text-right">{{ __('Delivered orders') }}</th>
                            <th class="py-2 text-right">{{ __('Revenue') }}</th>
                            <th class="py-2 text-right">{{ __('COGS') }}</th>
                            <th class="py-2 text-right">{{ __('Delivery fees') }}</th>
                            <th class="py-2 text-right">{{ __('Expenses') }}</th>
                            <th class="py-2 text-right">{{ __('Profit') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($report['channels'] as $channel => $figures)
                            <tr>
                                <td class="py-3 font-medium">{{ ucfirst($channel) }}</td>
                                <td class="py-3 text-right">{{ $figures['orders'] }}</td>
                                <td class="py-3 text-right">৳{{ number_format($figures['revenue_paisa'] / 100, 2) }}</td>
                                <td class="py-3 text-right">৳{{ number_format($figures['cogs_paisa'] / 100, 2) }}</td>
                                <td class="py-3 text-right">৳{{ number_format($figures['delivery_fees_paisa'] / 100, 2) }}</td>
                                <td class="py-3 text-right">৳{{ number_format($figures['expenses_paisa'] / 100, 2) }}</td>
                                <td class="py-3 text-right font-semibold {{ $figures['profit_paisa'] >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                    ৳{{ number_format($figures['profit_paisa'] / 100, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t-2">
                        <tr class="text-gray-600">
                            <td class="py-2" colspan="5">{{ __('General (non-channel) expenses') }}</td>
                            <td class="py-2 text-right">৳{{ number_format($report['general_expenses_paisa'] / 100, 2) }}</td>
                            <td></td>
                        </tr>
                        <tr class="font-bold">
                            <td class="py-3">{{ __('Total') }}</td>
                            <td class="py-3 text-right">{{ $report['totals']['orders'] }}</td>
                            <td class="py-3 text-right">৳{{ number_format($report['totals']['revenue_paisa'] / 100, 2) }}</td>
                            <td class="py-3 text-right">৳{{ number_format($report['totals']['cogs_paisa'] / 100, 2) }}</td>
                            <td class="py-3 text-right">৳{{ number_format($report['totals']['delivery_fees_paisa'] / 100, 2) }}</td>
                            <td class="py-3 text-right">৳{{ number_format($report['totals']['expenses_paisa'] / 100, 2) }}</td>
                            <td class="py-3 text-right {{ $report['totals']['profit_paisa'] >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                ৳{{ number_format($report['totals']['profit_paisa'] / 100, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
