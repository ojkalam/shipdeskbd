<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Team Members') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if ($errors->has('plan_limit'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">
                    {{ $errors->first('plan_limit') }}
                    @can('billing.manage')
                        <a href="{{ route('billing.index') }}" class="underline font-medium">{{ __('Upgrade plan') }}</a>
                    @endcan
                </div>
            @endif

            @if (session('status') === 'invitation-sent')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Invitation sent.') }}</div>
            @elseif (session('status') === 'member-deactivated')
                <div class="p-4 bg-yellow-100 text-yellow-800 rounded-md">{{ __('Member deactivated.') }}</div>
            @elseif (session('status') === 'member-activated')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Member activated.') }}</div>
            @elseif (session('status') === 'invitation-cancelled')
                <div class="p-4 bg-yellow-100 text-yellow-800 rounded-md">{{ __('Invitation cancelled.') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Invite a member') }}</h3>
                <form method="POST" action="{{ route('members.invitations.store') }}" class="flex items-end gap-4">
                    @csrf
                    <div class="flex-1">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="role" :value="__('Role')" />
                        <select id="role" name="role" class="mt-1 block border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            @foreach (\App\Enums\TenantRole::invitable() as $role)
                                <option value="{{ $role }}" @selected(old('role') === $role)>{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>
                    <x-primary-button>{{ __('Invite') }}</x-primary-button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Members') }}</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="py-2">{{ __('Name') }}</th>
                            <th class="py-2">{{ __('Email') }}</th>
                            <th class="py-2">{{ __('Role') }}</th>
                            <th class="py-2">{{ __('Status') }}</th>
                            <th class="py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($members as $member)
                            <tr>
                                <td class="py-3">{{ $member->name }}</td>
                                <td class="py-3">{{ $member->email }}</td>
                                <td class="py-3">{{ $member->roles->pluck('name')->map(fn ($r) => ucfirst($r))->join(', ') }}</td>
                                <td class="py-3">
                                    @if ($member->is_active)
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">{{ __('Active') }}</span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-200 text-gray-600">{{ __('Deactivated') }}</span>
                                    @endif
                                </td>
                                <td class="py-3 text-right">
                                    @if ($member->is_active)
                                        @can('deactivate', $member)
                                            <form method="POST" action="{{ route('members.deactivate', $member) }}" class="inline">
                                                @csrf @method('PATCH')
                                                <x-danger-button>{{ __('Deactivate') }}</x-danger-button>
                                            </form>
                                        @endcan
                                    @else
                                        @can('activate', $member)
                                            <form method="POST" action="{{ route('members.activate', $member) }}" class="inline">
                                                @csrf @method('PATCH')
                                                <x-secondary-button type="submit">{{ __('Activate') }}</x-secondary-button>
                                            </form>
                                        @endcan
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($invitations->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Pending invitations') }}</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($invitations as $invitation)
                                <tr>
                                    <td class="py-3">{{ $invitation->email }}</td>
                                    <td class="py-3">{{ ucfirst($invitation->role) }}</td>
                                    <td class="py-3 text-gray-500 text-sm">{{ __('Expires') }} {{ $invitation->expires_at->diffForHumans() }}</td>
                                    <td class="py-3 text-right">
                                        <form method="POST" action="{{ route('members.invitations.destroy', $invitation) }}" class="inline">
                                            @csrf @method('DELETE')
                                            <x-secondary-button type="submit">{{ __('Cancel') }}</x-secondary-button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
