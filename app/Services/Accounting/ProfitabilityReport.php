<?php

namespace App\Services\Accounting;

use App\Enums\OrderChannel;
use App\Enums\OrderStatus;
use App\Models\Expense;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shipment;
use Illuminate\Support\Carbon;

class ProfitabilityReport
{
    /**
     * Per-channel P&L for a month:
     * revenue (delivered orders) − COGS (variant cost price) − delivery fees − expenses.
     *
     * @return array{channels: array<string, array<string, int>>, general_expenses_paisa: int, totals: array<string, int>}
     */
    public function forMonth(Carbon $month): array
    {
        $start = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();

        $channels = [];

        foreach (OrderChannel::cases() as $channel) {
            $orderIds = Order::query()
                ->where('channel', $channel)
                ->where('status', OrderStatus::Delivered)
                ->whereBetween('delivered_at', [$start, $end])
                ->pluck('id');

            $revenue = (int) Order::query()->whereIn('id', $orderIds)->sum('total_paisa');

            $cogs = (int) OrderItem::query()
                ->whereIn('order_id', $orderIds)
                ->join('product_variants', 'product_variants.id', '=', 'order_items.product_variant_id')
                ->selectRaw('COALESCE(SUM(order_items.quantity * product_variants.cost_price_paisa), 0) AS total')
                ->value('total');

            $deliveryFees = (int) Shipment::query()
                ->whereIn('order_id', $orderIds)
                ->sum('delivery_fee_paisa');

            $expenses = (int) Expense::query()
                ->where('channel', $channel->value)
                ->whereBetween('spent_on', [$start, $end])
                ->sum('amount_paisa');

            $channels[$channel->value] = [
                'orders' => $orderIds->count(),
                'revenue_paisa' => $revenue,
                'cogs_paisa' => $cogs,
                'delivery_fees_paisa' => $deliveryFees,
                'expenses_paisa' => $expenses,
                'profit_paisa' => $revenue - $cogs - $deliveryFees - $expenses,
            ];
        }

        $generalExpenses = (int) Expense::query()
            ->whereNull('channel')
            ->whereBetween('spent_on', [$start, $end])
            ->sum('amount_paisa');

        $totals = [
            'orders' => array_sum(array_column($channels, 'orders')),
            'revenue_paisa' => array_sum(array_column($channels, 'revenue_paisa')),
            'cogs_paisa' => array_sum(array_column($channels, 'cogs_paisa')),
            'delivery_fees_paisa' => array_sum(array_column($channels, 'delivery_fees_paisa')),
            'expenses_paisa' => array_sum(array_column($channels, 'expenses_paisa')) + $generalExpenses,
        ];
        $totals['profit_paisa'] = $totals['revenue_paisa'] - $totals['cogs_paisa'] - $totals['delivery_fees_paisa'] - $totals['expenses_paisa'];

        return [
            'channels' => $channels,
            'general_expenses_paisa' => $generalExpenses,
            'totals' => $totals,
        ];
    }
}
