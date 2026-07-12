<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dashboard') }}</h2>
            <div class="flex gap-3 text-sm">
                <a href="{{ route('exports.orders') }}" class="text-indigo-600 hover:underline">{{ __('Export orders') }}</a>
                <a href="{{ route('exports.inventory') }}" class="text-indigo-600 hover:underline">{{ __('Export inventory') }}</a>
                <a href="{{ route('exports.customers') }}" class="text-indigo-600 hover:underline">{{ __('Export customers') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- KPI tiles --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">{{ __('Orders (today / 7d / 30d)') }}</p>
                    <p class="text-2xl font-bold mt-1">
                        {{ number_format($kpis['orders']['today']) }}
                        <span class="text-base font-medium text-gray-500">/ {{ number_format($kpis['orders']['7d']) }} / {{ number_format($kpis['orders']['30d']) }}</span>
                    </p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">{{ __('Delivered revenue (30d)') }}</p>
                    <p class="text-2xl font-bold mt-1">৳{{ number_format($kpis['revenue_paisa']['30d'] / 100) }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ __('Today') }}: ৳{{ number_format($kpis['revenue_paisa']['today'] / 100) }} · 7d: ৳{{ number_format($kpis['revenue_paisa']['7d'] / 100) }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">{{ __('Delivery success (30d)') }}</p>
                    <p class="text-2xl font-bold mt-1">
                        {{ $kpis['delivery_success_rate'] !== null ? number_format($kpis['delivery_success_rate'] * 100, 1).'%' : '—' }}
                    </p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">{{ __('Pending approvals / low stock') }}</p>
                    <p class="text-2xl font-bold mt-1">
                        <a href="{{ route('orders.index', ['status' => 'pending']) }}" class="hover:underline">{{ number_format($kpis['pending_approvals']) }}</a>
                        <span class="text-base font-medium text-gray-500">/</span>
                        <a href="{{ route('inventory.index', ['low_stock' => 1]) }}" class="text-red-600 hover:underline">{{ number_format($kpis['low_stock_count']) }}</a>
                    </p>
                </div>
            </div>

            {{-- Charts --}}
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="bg-white shadow-sm sm:rounded-lg p-6 lg:col-span-2">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Orders & revenue — last 30 days') }}</h3>
                    <canvas id="ordersChart" height="110"></canvas>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Channel split — 30 days') }}</h3>
                    <canvas id="channelsChart" height="220"></canvas>
                </div>
            </div>

            {{-- Courier performance --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Courier performance — 30 days') }}</h3>
                @if (empty($kpis['courier_performance']))
                    <p class="text-sm text-gray-500">{{ __('No shipments yet.') }}</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead>
                            <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                                <th class="py-2">{{ __('Courier') }}</th>
                                <th class="py-2 text-right">{{ __('Shipments') }}</th>
                                <th class="py-2 text-right">{{ __('Delivered') }}</th>
                                <th class="py-2 text-right">{{ __('Returned') }}</th>
                                <th class="py-2 text-right">{{ __('Success rate') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($kpis['courier_performance'] as $row)
                                <tr>
                                    <td class="py-3 font-medium">{{ ucfirst($row['courier']) }}</td>
                                    <td class="py-3 text-right">{{ number_format($row['total']) }}</td>
                                    <td class="py-3 text-right text-green-700">{{ number_format($row['delivered']) }}</td>
                                    <td class="py-3 text-right text-orange-700">{{ number_format($row['returned']) }}</td>
                                    <td class="py-3 text-right font-semibold">
                                        {{ $row['success_rate'] !== null ? number_format($row['success_rate'] * 100, 1).'%' : '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <script>
        fetch('{{ route('dashboard.charts.orders') }}', { headers: { Accept: 'application/json' } })
            .then(response => response.json())
            .then(data => {
                new Chart(document.getElementById('ordersChart'), {
                    data: {
                        labels: data.labels,
                        datasets: [
                            { type: 'bar', label: 'Orders', data: data.orders, backgroundColor: '#6366f1', yAxisID: 'y' },
                            { type: 'line', label: 'Revenue (৳)', data: data.revenue, borderColor: '#16a34a', tension: 0.3, yAxisID: 'y1' },
                        ],
                    },
                    options: {
                        scales: {
                            y: { beginAtZero: true, position: 'left', ticks: { precision: 0 } },
                            y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } },
                        },
                    },
                });
            });

        fetch('{{ route('dashboard.charts.channels') }}', { headers: { Accept: 'application/json' } })
            .then(response => response.json())
            .then(data => {
                new Chart(document.getElementById('channelsChart'), {
                    type: 'doughnut',
                    data: {
                        labels: Object.keys(data).map(key => key.charAt(0).toUpperCase() + key.slice(1)),
                        datasets: [{ data: Object.values(data), backgroundColor: ['#6366f1', '#16a34a', '#f59e0b', '#ef4444'] }],
                    },
                });
            });
    </script>
</x-app-layout>
