<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Expenses') }} — {{ $month->format('F Y') }}</h2>
            <div class="flex gap-3">
                <a href="{{ route('settlements.index') }}" class="text-sm text-indigo-600 hover:underline pt-2">{{ __('Settlements') }}</a>
                <a href="{{ route('reports.profitability') }}" class="text-sm text-indigo-600 hover:underline pt-2">{{ __('Profitability') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'expense-created')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Expense recorded.') }}</div>
            @elseif (session('status') === 'expense-deleted')
                <div class="p-4 bg-yellow-100 text-yellow-800 rounded-md">{{ __('Expense deleted.') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="flex gap-3 items-end mb-6">
                    <div>
                        <x-input-label for="month" :value="__('Month')" />
                        <x-text-input id="month" name="month" type="month" class="mt-1 block" :value="$month->format('Y-m')" />
                    </div>
                    <x-secondary-button type="submit">{{ __('Show') }}</x-secondary-button>
                </form>

                <form method="POST" action="{{ route('expenses.store') }}" class="grid grid-cols-2 lg:grid-cols-5 gap-3 items-end mb-6">
                    @csrf
                    <div>
                        <x-input-label for="category" :value="__('Category')" />
                        <x-text-input id="category" name="category" type="text" class="mt-1 block w-full" :value="old('category')" required placeholder="{{ __('Ads, packaging…') }}" />
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="channel" :value="__('Channel')" />
                        <select id="channel" name="channel" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">{{ __('General') }}</option>
                            @foreach (\App\Enums\OrderChannel::cases() as $channel)
                                <option value="{{ $channel->value }}" @selected(old('channel') === $channel->value)>{{ ucfirst($channel->value) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="amount" :value="__('Amount ৳')" />
                        <x-text-input id="amount" name="amount" type="number" step="0.01" min="0.01" class="mt-1 block w-full" :value="old('amount')" required />
                        <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="spent_on" :value="__('Date')" />
                        <x-text-input id="spent_on" name="spent_on" type="date" class="mt-1 block w-full" :value="old('spent_on', now()->toDateString())" required />
                    </div>
                    <x-primary-button>{{ __('Add') }}</x-primary-button>
                </form>

                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($expenses as $expense)
                            <tr>
                                <td class="py-3">{{ $expense->category }}</td>
                                <td class="py-3">{{ $expense->channel ? ucfirst($expense->channel) : __('General') }}</td>
                                <td class="py-3 text-right">৳{{ number_format($expense->amount_paisa / 100, 2) }}</td>
                                <td class="py-3">{{ $expense->spent_on->toFormattedDateString() }}</td>
                                <td class="py-3 text-gray-500">{{ $expense->notes }}</td>
                                <td class="py-3 text-right">
                                    <form method="POST" action="{{ route('expenses.destroy', $expense) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline text-xs">{{ __('Delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-gray-500">{{ __('No expenses this month.') }}</td></tr>
                        @endforelse
                    </tbody>
                    @if ($expenses->isNotEmpty())
                        <tfoot>
                            <tr class="font-semibold">
                                <td class="py-3" colspan="2">{{ __('Total') }}</td>
                                <td class="py-3 text-right">৳{{ number_format($expenses->sum('amount_paisa') / 100, 2) }}</td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
