<?php

namespace App\Services\Reporting;

use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\StockLevel;
use App\Models\Tenant;
use Illuminate\Support\Facades\Cache;

class DashboardMetrics
{
    protected const CACHE_MINUTES = 5;

    /**
     * KPI numbers for the dashboard (cached per tenant).
     *
     * @return array<string, mixed>
     */
    public function kpis(Tenant $tenant): array
    {
        return Cache::remember('dashboard.kpis.'.$tenant->id, now()->addMinutes(self::CACHE_MINUTES), function (): array {
            $ranges = [
                'today' => now()->startOfDay(),
                '7d' => now()->subDays(7),
                '30d' => now()->subDays(30),
            ];

            $orders = [];
            $revenue = [];

            foreach ($ranges as $key => $since) {
                $orders[$key] = Order::query()->where('created_at', '>=', $since)->count();
                $revenue[$key] = (int) Order::query()
                    ->where('status', OrderStatus::Delivered)
                    ->where('delivered_at', '>=', $since)
                    ->sum('total_paisa');
            }

            $completed = Shipment::query()
                ->whereIn('status', [ShipmentStatus::Delivered, ShipmentStatus::Returned])
                ->where('updated_at', '>=', now()->subDays(30));

            $completedCount = (clone $completed)->count();
            $deliveredCount = (clone $completed)->where('status', ShipmentStatus::Delivered)->count();

            return [
                'orders' => $orders,
                'revenue_paisa' => $revenue,
                'delivery_success_rate' => $completedCount > 0 ? $deliveredCount / $completedCount : null,
                'pending_approvals' => Order::query()->where('status', OrderStatus::Pending)->count(),
                'low_stock_count' => StockLevel::query()
                    ->join('product_variants', 'product_variants.id', '=', 'stock_levels.product_variant_id')
                    ->where('product_variants.is_active', true)
                    ->whereColumn('stock_levels.quantity', '<=', 'product_variants.low_stock_threshold')
                    ->count(),
                'courier_performance' => $this->courierPerformance(),
            ];
        });
    }

    /**
     * @return array<int, array{courier: string, total: int, delivered: int, returned: int, success_rate: ?float}>
     */
    protected function courierPerformance(): array
    {
        return Shipment::query()
            ->selectRaw("courier,
                COUNT(*) AS total,
                COUNT(*) FILTER (WHERE status = 'delivered') AS delivered,
                COUNT(*) FILTER (WHERE status = 'returned') AS returned")
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('courier')
            ->orderBy('courier')
            ->toBase()
            ->get()
            ->map(function (object $row): array {
                $completed = (int) $row->delivered + (int) $row->returned;

                return [
                    'courier' => (string) $row->courier,
                    'total' => (int) $row->total,
                    'delivered' => (int) $row->delivered,
                    'returned' => (int) $row->returned,
                    'success_rate' => $completed > 0 ? ((int) $row->delivered) / $completed : null,
                ];
            })
            ->all();
    }

    /**
     * Daily order counts + delivered revenue for the last 30 days (cached).
     *
     * @return array{labels: array<int, string>, orders: array<int, int>, revenue: array<int, float>}
     */
    public function ordersOverTime(Tenant $tenant): array
    {
        return Cache::remember('dashboard.orders-chart.'.$tenant->id, now()->addMinutes(self::CACHE_MINUTES), function (): array {
            $start = now()->subDays(29)->startOfDay();

            $orderCounts = Order::query()
                ->selectRaw('DATE(created_at) AS day, COUNT(*) AS total')
                ->where('created_at', '>=', $start)
                ->groupBy('day')
                ->pluck('total', 'day');

            $revenues = Order::query()
                ->selectRaw('DATE(delivered_at) AS day, SUM(total_paisa) AS total')
                ->where('status', OrderStatus::Delivered)
                ->where('delivered_at', '>=', $start)
                ->groupBy('day')
                ->pluck('total', 'day');

            $labels = [];
            $orders = [];
            $revenue = [];

            for ($day = $start->copy(); $day->lte(now()); $day->addDay()) {
                $key = $day->toDateString();
                $labels[] = $day->format('d M');
                $orders[] = (int) ($orderCounts[$key] ?? 0);
                $revenue[] = round(((int) ($revenues[$key] ?? 0)) / 100, 2);
            }

            return ['labels' => $labels, 'orders' => $orders, 'revenue' => $revenue];
        });
    }

    /**
     * Order counts per channel for the last 30 days (cached).
     *
     * @return array<string, int>
     */
    public function channelSplit(Tenant $tenant): array
    {
        return Cache::remember('dashboard.channel-chart.'.$tenant->id, now()->addMinutes(self::CACHE_MINUTES), function (): array {
            return Order::query()
                ->selectRaw('channel, COUNT(*) AS total')
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy('channel')
                ->pluck('total', 'channel')
                ->map(fn ($total) => (int) $total)
                ->all();
        });
    }
}
