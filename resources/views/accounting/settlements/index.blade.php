<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('COD Settlements') }}</h2>
            <div class="flex gap-3">
                <a href="{{ route('expenses.index') }}" class="text-sm text-indigo-600 hover:underline pt-2">{{ __('Expenses') }}</a>
                <a href="{{ route('reports.profitability') }}" class="text-sm text-indigo-600 hover:underline pt-2">{{ __('Profitability') }}</a>
                <a href="{{ route('settlements.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                    {{ __('Record Payout') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="py-2">{{ __('Reference') }}</th>
                            <th class="py-2">{{ __('Courier') }}</th>
                            <th class="py-2">{{ __('Date') }}</th>
                            <th class="py-2 text-right">{{ __('Shipments') }}</th>
                            <th class="py-2 text-right">{{ __('Expected') }}</th>
                            <th class="py-2 text-right">{{ __('Paid out') }}</th>
                            <th class="py-2 text-right">{{ __('Variance') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($settlements as $settlement)
                            <tr>
                                <td class="py-3">
                                    <a href="{{ route('settlements.show', $settlement) }}" class="text-indigo-600 hover:underline">{{ $settlement->reference }}</a>
                                </td>
                                <td class="py-3">{{ $settlement->courierAccount ? ucfirst($settlement->courierAccount->courier) : '—' }}</td>
                                <td class="py-3">{{ $settlement->payout_date->toFormattedDateString() }}</td>
                                <td class="py-3 text-right">{{ $settlement->shipments_count }}</td>
                                <td class="py-3 text-right">৳{{ number_format($settlement->expected_amount_paisa / 100, 2) }}</td>
                                <td class="py-3 text-right">৳{{ number_format($settlement->payout_amount_paisa / 100, 2) }}</td>
                                <td class="py-3 text-right font-medium {{ $settlement->variance_paisa === 0 ? 'text-green-700' : 'text-red-700' }}">
                                    {{ $settlement->variance_paisa >= 0 ? '+' : '−' }}৳{{ number_format(abs($settlement->variance_paisa) / 100, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-6 text-center text-gray-500">{{ __('No settlements recorded yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $settlements->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
