<?php

namespace App\Actions\Tenancy;

use App\Mail\TenantInvitationMail;
use App\Models\TenantInvitation;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class InviteMember
{
    public function handle(User $inviter, string $email, string $role): TenantInvitation
    {
        $invitation = TenantInvitation::create([
            'tenant_id' => $inviter->tenant_id,
            'email' => $email,
            'role' => $role,
            'token' => Str::random(40),
            'invited_by' => $inviter->id,
            'expires_at' => now()->addDays(7),
        ]);

        Mail::to($email)->send(new TenantInvitationMail($invitation));

        return $invitation;
    }
}
