<?php

namespace App\Mail;

use App\Models\TenantInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TenantInvitationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public TenantInvitation $invitation) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'You are invited to join '.$this->invitation->tenant->name.' on ShipDesk BD',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.tenant-invitation',
            with: [
                'acceptUrl' => route('invitations.accept.show', $this->invitation->token),
                'tenantName' => $this->invitation->tenant->name,
                'role' => $this->invitation->role,
            ],
        );
    }
}
