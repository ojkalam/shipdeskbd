<?php

namespace App\Services\Billing;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;

class PlanLimitExceededException extends Exception
{
    public function __construct(
        public readonly string $metric,
        public readonly ?int $limit,
    ) {
        parent::__construct(
            "Your current plan's ".str_replace('_', ' ', $metric).' limit'
            .($limit !== null ? " ({$limit})" : '')
            .' has been reached. Please upgrade your plan to continue.'
        );
    }

    public function render(Request $request): Response|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response([
                'message' => $this->getMessage(),
                'error' => 'plan_limit_exceeded',
                'metric' => $this->metric,
            ], 402);
        }

        return back()->withErrors(['plan_limit' => $this->getMessage()]);
    }
}
