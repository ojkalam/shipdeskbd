<?php

namespace App\Services\Orders;

use App\Enums\OrderStatus;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;

class InvalidOrderTransitionException extends Exception
{
    public function __construct(OrderStatus $from, OrderStatus $to)
    {
        parent::__construct("Cannot move an order from {$from->value} to {$to->value}.");
    }

    public function render(Request $request): Response|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response([
                'message' => $this->getMessage(),
                'error' => 'invalid_transition',
            ], 422);
        }

        return back()->withErrors(['status' => $this->getMessage()]);
    }
}
