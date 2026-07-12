<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Billing & Subscription') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status') === 'subscription-activated')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Payment received — your subscription is active.') }}</div>
            @elseif (session('error'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">
                    @switch(session('error'))
                        @case('payment-not-verified') {{ __('We could not verify your payment. If money was deducted, contact support.') }} @break
                        @case('payment-cancelled') {{ __('Payment was cancelled.') }} @break
                        @default {{ __('Payment failed.') }}
                    @endswitch
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ $errors->first() }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('Current plan') }}</h3>
                @if ($subscription && $currentPlan)
                    <p class="text-2xl font-bold text-gray-900">{{ $currentPlan->name }}</p>
                    <p class="text-gray-600">
                        ৳{{ $currentPlan->priceInBdt() }}/month —
                        @if ($subscription->status === \App\Enums\SubscriptionStatus::Trialing)
                            {{ __('Trial ends') }} {{ $subscription->trial_ends_at?->diffForHumans() }}
                        @else
                            {{ __('Renews') }} {{ $subscription->current_period_end?->toFormattedDateString() }}
                        @endif
                    </p>
                @else
                    <p class="text-gray-600">{{ __('No active subscription. Choose a plan below to subscribe.') }}</p>
                @endif

                @if (! empty($usage))
                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($usage as $metric => $figures)
                            <div>
                                <div class="flex justify-between text-sm text-gray-600 mb-1">
                                    <span>{{ \Illuminate\Support\Str::of($metric)->replace('_', ' ')->title() }}</span>
                                    <span>{{ $figures['used'] }} / {{ $figures['limit'] ?? '∞' }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    @php
                                        $percent = $figures['limit'] ? min(100, (int) round($figures['used'] * 100 / max(1, $figures['limit']))) : 0;
                                    @endphp
                                    <div class="h-2 rounded-full {{ $percent >= 90 ? 'bg-red-500' : 'bg-indigo-500' }}" style="width: {{ $percent }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ($plans as $plan)
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 flex flex-col {{ $currentPlan?->id === $plan->id ? 'ring-2 ring-indigo-500' : '' }}">
                        <h4 class="text-lg font-semibold text-gray-900">{{ $plan->name }}</h4>
                        <p class="text-3xl font-bold mt-2">৳{{ $plan->priceInBdt() }}<span class="text-sm font-normal text-gray-500">/mo</span></p>
                        <ul class="mt-4 text-sm text-gray-600 space-y-1 flex-1">
                            <li>{{ $plan->monthly_order_limit ? number_format($plan->monthly_order_limit).' '.__('orders / month') : __('Unlimited orders') }}</li>
                            <li>{{ $plan->user_limit ? $plan->user_limit.' '.__('users') : __('Unlimited users') }}</li>
                            <li>{{ $plan->monthly_po_limit ? $plan->monthly_po_limit.' '.__('POs / month') : __('Unlimited POs') }}</li>
                            <li>{{ $plan->sku_limit ? number_format($plan->sku_limit).' '.__('SKUs') : __('Unlimited SKUs') }}</li>
                        </ul>
                        <div class="mt-4 space-y-2">
                            @foreach ($gateways as $gateway => $label)
                                <form method="POST" action="{{ route('billing.checkout') }}">
                                    @csrf
                                    <input type="hidden" name="plan" value="{{ $plan->slug }}">
                                    <input type="hidden" name="gateway" value="{{ $gateway }}">
                                    <button type="submit" class="w-full text-center px-3 py-2 text-sm rounded-md border border-indigo-500 text-indigo-600 hover:bg-indigo-50">
                                        {{ __('Pay with') }} {{ $label }}
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Invoices') }}</h3>
                @if ($invoices->isEmpty())
                    <p class="text-gray-600">{{ __('No invoices yet.') }}</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead>
                            <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                                <th class="py-2">{{ __('Invoice') }}</th>
                                <th class="py-2">{{ __('Plan') }}</th>
                                <th class="py-2">{{ __('Amount') }}</th>
                                <th class="py-2">{{ __('Status') }}</th>
                                <th class="py-2">{{ __('Date') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($invoices as $invoice)
                                <tr>
                                    <td class="py-2 font-mono text-xs">{{ $invoice->invoice_number }}</td>
                                    <td class="py-2">{{ $invoice->plan?->name }}</td>
                                    <td class="py-2">৳{{ number_format($invoice->amount_paisa / 100, 2) }}</td>
                                    <td class="py-2">
                                        <span @class([
                                            'px-2 py-1 text-xs rounded-full',
                                            'bg-green-100 text-green-800' => $invoice->status === \App\Enums\InvoiceStatus::Paid,
                                            'bg-yellow-100 text-yellow-800' => $invoice->status === \App\Enums\InvoiceStatus::Pending,
                                            'bg-red-100 text-red-800' => in_array($invoice->status, [\App\Enums\InvoiceStatus::Failed, \App\Enums\InvoiceStatus::Cancelled]),
                                        ])>{{ ucfirst($invoice->status->value) }}</span>
                                    </td>
                                    <td class="py-2">{{ $invoice->created_at->toFormattedDateString() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
