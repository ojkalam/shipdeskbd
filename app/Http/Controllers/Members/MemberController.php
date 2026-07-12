<?php

namespace App\Http\Controllers\Members;

use App\Http\Controllers\Controller;
use App\Models\TenantInvitation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);

        return view('members.index', [
            'members' => User::with('roles')->orderBy('name')->get(),
            'invitations' => TenantInvitation::whereNull('accepted_at')
                ->where('expires_at', '>', now())
                ->latest()
                ->get(),
        ]);
    }

    public function deactivate(User $member): RedirectResponse
    {
        Gate::authorize('deactivate', $member);

        $member->update(['is_active' => false]);

        return back()->with('status', 'member-deactivated');
    }

    public function activate(User $member): RedirectResponse
    {
        Gate::authorize('activate', $member);

        $member->update(['is_active' => true]);

        return back()->with('status', 'member-activated');
    }
}
