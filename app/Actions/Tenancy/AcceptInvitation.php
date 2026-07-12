<?php

namespace App\Actions\Tenancy;

use App\Models\TenantInvitation;
use App\Models\User;
use App\Support\Tenancy\TenantContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AcceptInvitation
{
    /**
     * @param  array{name: string, password: string}  $details
     */
    public function handle(TenantInvitation $invitation, array $details): User
    {
        return DB::transaction(function () use ($invitation, $details): User {
            $tenant = $invitation->tenant;

            $user = app(TenantContext::class)->runAs($tenant, function () use ($invitation, $tenant, $details): User {
                $user = User::create([
                    'tenant_id' => $tenant->id,
                    'name' => $details['name'],
                    'email' => $invitation->email,
                    'password' => Hash::make($details['password']),
                    'email_verified_at' => now(),
                ]);

                $user->assignRole($invitation->role);

                return $user;
            });

            $invitation->update(['accepted_at' => now()]);

            return $user;
        });
    }
}
