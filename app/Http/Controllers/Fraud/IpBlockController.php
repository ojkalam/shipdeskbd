<?php

namespace App\Http\Controllers\Fraud;

use App\Http\Controllers\Controller;
use App\Models\IpBlock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IpBlockController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('fraud.manage');

        return view('fraud.index', [
            'blocks' => IpBlock::query()
                ->where('tenant_id', $request->user()->tenant_id)
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('fraud.manage');

        $validated = $request->validate([
            'ip' => [
                'required', 'ip',
                Rule::unique('ip_blocks', 'ip')->where('tenant_id', $request->user()->tenant_id),
            ],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        IpBlock::create([
            ...$validated,
            'tenant_id' => $request->user()->tenant_id,
            'created_by' => $request->user()->id,
        ]);

        return back()->with('status', 'ip-blocked');
    }

    public function destroy(Request $request, IpBlock $ipBlock): RedirectResponse
    {
        Gate::authorize('fraud.manage');
        abort_unless($ipBlock->tenant_id === $request->user()->tenant_id, 404);

        $ipBlock->delete();

        return back()->with('status', 'ip-unblocked');
    }
}
