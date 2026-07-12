<?php

namespace App\Http\Controllers\Members;

use App\Actions\Tenancy\InviteMember;
use App\Http\Controllers\Controller;
use App\Http\Requests\Members\StoreInvitationRequest;
use App\Models\TenantInvitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class InvitationController extends Controller
{
    public function store(StoreInvitationRequest $request, InviteMember $inviteMember): RedirectResponse
    {
        $inviteMember->handle(
            $request->user(),
            $request->string('email')->value(),
            $request->string('role')->value(),
        );

        return back()->with('status', 'invitation-sent');
    }

    public function destroy(TenantInvitation $invitation): RedirectResponse
    {
        Gate::authorize('delete', $invitation);

        $invitation->delete();

        return back()->with('status', 'invitation-cancelled');
    }
}
