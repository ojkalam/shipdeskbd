<?php

namespace App\Http\Controllers\Reporting;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\StockLevel;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function orders(Request $request): StreamedResponse
    {
        $query = Order::query()
            ->with(['customer', 'assignee'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->value()))
            ->when($request->filled('channel'), fn ($q) => $q->where('channel', $request->string('channel')->value()))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('to')))
            ->latest();

        return $this->streamCsv('orders.csv', [
            'Order #', 'Date', 'Customer', 'Phone', 'Channel', 'Status', 'Payment', 'Subtotal (BDT)', 'Delivery (BDT)', 'Discount (BDT)', 'Total (BDT)', 'COD (BDT)', 'Assignee',
        ], $query->cursor(), fn (Order $order) => [
            $order->order_number,
            $order->created_at->format('Y-m-d H:i'),
            $order->ship_name,
            $order->ship_phone,
            $order->channel->value,
            $order->status->value,
            $order->payment_method->value,
            number_format($order->subtotal_paisa / 100, 2, '.', ''),
            number_format($order->delivery_charge_paisa / 100, 2, '.', ''),
            number_format($order->discount_paisa / 100, 2, '.', ''),
            number_format($order->total_paisa / 100, 2, '.', ''),
            number_format($order->cod_amount_paisa / 100, 2, '.', ''),
            $order->assignee->name ?? '',
        ]);
    }

    public function inventory(): StreamedResponse
    {
        $query = StockLevel::query()->with(['warehouse', 'variant.product'])->orderBy('id');

        return $this->streamCsv('inventory.csv', [
            'Product', 'Variant', 'SKU', 'Warehouse', 'Quantity', 'Low Stock Threshold', 'Cost (BDT)', 'Price (BDT)',
        ], $query->cursor(), fn (StockLevel $level) => [
            $level->variant->product->name ?? '',
            $level->variant->name ?? '',
            $level->variant->sku ?? '',
            $level->warehouse->name ?? '',
            $level->quantity,
            $level->variant->low_stock_threshold ?? '',
            number_format(($level->variant->cost_price_paisa ?? 0) / 100, 2, '.', ''),
            number_format(($level->variant->selling_price_paisa ?? 0) / 100, 2, '.', ''),
        ]);
    }

    public function customers(): StreamedResponse
    {
        $query = Customer::query()->orderBy('id');

        return $this->streamCsv('customers.csv', [
            'Name', 'Phone', 'Email', 'Address', 'City', 'Tags', 'Since',
        ], $query->cursor(), fn (Customer $customer) => [
            $customer->name,
            $customer->phone,
            $customer->email ?? '',
            $customer->address_line ?? '',
            $customer->city ?? '',
            implode('|', $customer->tags ?? []),
            $customer->created_at->format('Y-m-d'),
        ]);
    }

    /**
     * @param  array<int, string>  $header
     * @param  iterable<int, mixed>  $rows
     * @param  callable(mixed): array<int, mixed>  $mapper
     */
    protected function streamCsv(string $filename, array $header, iterable $rows, callable $mapper): StreamedResponse
    {
        return response()->streamDownload(function () use ($header, $rows, $mapper): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, $header);

            foreach ($rows as $row) {
                fputcsv($out, $mapper($row));
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
