<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Services\Accounting\ProfitabilityReport;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProfitabilityController extends Controller
{
    public function __invoke(Request $request, ProfitabilityReport $report): View
    {
        Gate::authorize('accounting.manage');

        $month = $request->filled('month')
            ? Carbon::createFromFormat('Y-m', $request->string('month')->value())
            : now();

        return view('accounting.profitability', [
            'report' => $report->forMonth($month),
            'month' => $month,
        ]);
    }
}
