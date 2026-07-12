<?php

namespace App\Http\Controllers\Reporting;

use App\Http\Controllers\Controller;
use App\Services\Reporting\DashboardMetrics;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(TenantContext $context, DashboardMetrics $metrics): View
    {
        $tenant = $context->get();
        abort_if($tenant === null, 404);

        return view('dashboard', [
            'kpis' => $metrics->kpis($tenant),
        ]);
    }

    public function ordersChart(TenantContext $context, DashboardMetrics $metrics): JsonResponse
    {
        $tenant = $context->get();
        abort_if($tenant === null, 404);

        return response()->json($metrics->ordersOverTime($tenant));
    }

    public function channelsChart(TenantContext $context, DashboardMetrics $metrics): JsonResponse
    {
        $tenant = $context->get();
        abort_if($tenant === null, 404);

        return response()->json($metrics->channelSplit($tenant));
    }
}
