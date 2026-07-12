<?php

namespace App\Http\Controllers\Members;

use App\Actions\Tenancy\AcceptInvitation;
use App\Http\Controllers\Controller;
use App\Http\Requests\Members\AcceptInvitationRequest;
use App\Models\TenantInvitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AcceptInvitationController extends Controller
{
    public function show(string $token): View
    {
        $invitation = $this->pendingInvitation($token);

        return view('auth.accept-invitation', ['invitation' => $invitation]);
    }

    public function store(AcceptInvitationRequest $request, string $token, AcceptInvitation $acceptInvitation): RedirectResponse
    {
        $invitation = $this->pendingInvitation($token);

        $user = $acceptInvitation->handle($invitation, [
            'name' => $request->string('name')->value(),
            'password' => $request->string('password')->value(),
        ]);

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

    protected function pendingInvitation(string $token): TenantInvitation
    {
        return TenantInvitation::query()
            ->withoutGlobalScopes()
            ->where('token', $token)
            ->whereNull('accepted_at')
            ->where('expires_at', '>', now())
            ->firstOrFail();
    }
}
