<?php

namespace App\Http\Controllers\Accounting;

use App\Enums\OrderChannel;
use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('accounting.manage');

        $month = $request->filled('month')
            ? Carbon::createFromFormat('Y-m', $request->string('month')->value())
            : now();

        return view('accounting.expenses.index', [
            'expenses' => Expense::query()
                ->whereBetween('spent_on', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
                ->latest('spent_on')
                ->get(),
            'month' => $month,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('accounting.manage');

        $validated = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'channel' => ['nullable', Rule::enum(OrderChannel::class)],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:100000000'],
            'spent_on' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        Expense::create([
            'category' => $validated['category'],
            'channel' => $validated['channel'] ?? null,
            'amount_paisa' => (int) round(((float) $validated['amount']) * 100),
            'spent_on' => $validated['spent_on'],
            'notes' => $validated['notes'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        return back()->with('status', 'expense-created');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        Gate::authorize('accounting.manage');

        $expense->delete();

        return back()->with('status', 'expense-deleted');
    }
}
