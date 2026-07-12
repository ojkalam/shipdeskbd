<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('SMS Notifications') }}</h2>
            <span class="text-sm text-gray-600">{{ __('Credits remaining') }}: <strong>{{ number_format($tenant->sms_credits) }}</strong></span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'notifications-updated')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Notification settings saved.') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-500 mb-4">
                    {{ __('Available placeholders:') }}
                    @foreach ($placeholders as $placeholder)
                        <code class="px-1 py-0.5 bg-gray-100 rounded text-xs">{{ $placeholder }}</code>
                    @endforeach
                </p>

                <form method="POST" action="{{ route('notifications.update') }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    @foreach ($events as $event => $setting)
                        <div class="border-t pt-4 first:border-t-0 first:pt-0">
                            <label class="flex items-center mb-2">
                                <input type="hidden" name="events[{{ $event }}][enabled]" value="0">
                                <input type="checkbox" name="events[{{ $event }}][enabled]" value="1" class="rounded border-gray-300"
                                       @checked(old("events.$event.enabled", $setting['enabled']))>
                                <span class="ms-2 font-medium text-gray-900">{{ $setting['label'] }}</span>
                            </label>
                            <textarea name="events[{{ $event }}][template]" rows="2"
                                      class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">{{ old("events.$event.template", $setting['template']) }}</textarea>
                            <x-input-error :messages="$errors->get('events.'.$event.'.template')" class="mt-2" />
                        </div>
                    @endforeach

                    <div class="flex justify-end">
                        <x-primary-button>{{ __('Save Settings') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
