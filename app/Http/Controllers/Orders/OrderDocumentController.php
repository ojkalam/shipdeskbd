<?php

namespace App\Http\Controllers\Orders;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class OrderDocumentController extends Controller
{
    public function invoice(Order $order): Response
    {
        Gate::authorize('view', $order);

        $order->load(['customer', 'items', 'tenant']);

        return Pdf::loadView('orders.pdf.invoice', ['order' => $order])
            ->download('invoice-'.$order->order_number.'.pdf');
    }

    public function packingSlip(Order $order): Response
    {
        Gate::authorize('view', $order);

        $order->load(['customer', 'items', 'warehouse', 'tenant']);

        return Pdf::loadView('orders.pdf.packing-slip', ['order' => $order])
            ->download('packing-slip-'.$order->order_number.'.pdf');
    }
}
