<?php

namespace App\Services\Inventory;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;

class InsufficientStockException extends Exception
{
    public function __construct(
        public readonly int $available,
        public readonly int $requested,
    ) {
        parent::__construct(
            "Insufficient stock: {$requested} requested but only {$available} available."
        );
    }

    public function render(Request $request): Response|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response([
                'message' => $this->getMessage(),
                'error' => 'insufficient_stock',
            ], 422);
        }

        return back()->withErrors(['stock' => $this->getMessage()])->withInput();
    }
}
