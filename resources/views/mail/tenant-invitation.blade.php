<x-mail::message>
# You've been invited

You have been invited to join **{{ $tenantName }}** on ShipDesk BD as **{{ $role }}**.

<x-mail::button :url="$acceptUrl">
Accept Invitation
</x-mail::button>

This invitation expires {{ $invitation->expires_at->diffForHumans() }}.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
