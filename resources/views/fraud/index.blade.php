<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Fraud Prevention') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'ip-blocked')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('IP address blocked.') }}</div>
            @elseif (session('status') === 'ip-unblocked')
                <div class="p-4 bg-yellow-100 text-yellow-800 rounded-md">{{ __('IP address unblocked.') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('Blocked IP addresses') }}</h3>
                <p class="text-sm text-gray-500 mb-4">
                    {{ __('Requests from these IPs are rejected on store webhooks and the public API.') }}
                </p>

                <form method="POST" action="{{ route('fraud.ip-blocks.store') }}" class="flex gap-3 items-end mb-6">
                    @csrf
                    <div>
                        <x-input-label for="ip" :value="__('IP address')" />
                        <x-text-input id="ip" name="ip" type="text" class="mt-1 block" :value="old('ip')" required />
                        <x-input-error :messages="$errors->get('ip')" class="mt-2" />
                    </div>
                    <div class="flex-1">
                        <x-input-label for="reason" :value="__('Reason (optional)')" />
                        <x-text-input id="reason" name="reason" type="text" class="mt-1 block w-full" :value="old('reason')" />
                    </div>
                    <x-primary-button>{{ __('Block') }}</x-primary-button>
                </form>

                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($blocks as $block)
                            <tr>
                                <td class="py-3 font-mono text-xs">{{ $block->ip }}</td>
                                <td class="py-3">{{ $block->reason ?? '—' }}</td>
                                <td class="py-3 text-gray-500">{{ $block->created_at->toFormattedDateString() }}</td>
                                <td class="py-3 text-right">
                                    <form method="POST" action="{{ route('fraud.ip-blocks.destroy', $block) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <x-secondary-button type="submit">{{ __('Unblock') }}</x-secondary-button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="py-4 text-center text-gray-500" colspan="4">{{ __('No blocked IPs.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-sm text-gray-600">
                <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('Delivery success meter') }}</h3>
                <p>
                    {{ __('Pending orders show a phone-based delivery success badge on the approval screen:') }}
                    <span class="px-2 py-0.5 text-xs rounded-full bg-green-100 text-green-800">≥ {{ (int) (config('fraud.green_threshold') * 100) }}%</span>
                    <span class="px-2 py-0.5 text-xs rounded-full bg-yellow-100 text-yellow-800">{{ (int) (config('fraud.red_threshold') * 100) }}–{{ (int) (config('fraud.green_threshold') * 100) }}%</span>
                    <span class="px-2 py-0.5 text-xs rounded-full bg-red-100 text-red-800">&lt; {{ (int) (config('fraud.red_threshold') * 100) }}%</span>
                    — {{ __('red requires an explicit override to approve.') }}
                </p>
                <p class="mt-2">
                    {{ __('Checker driver') }}: <span class="font-mono">{{ config('fraud.driver') }}</span>
                    ({{ __('configure FRAUD_CHECK_DRIVER / FRAUD_CHECK_ENDPOINT / FRAUD_CHECK_API_KEY') }})
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
