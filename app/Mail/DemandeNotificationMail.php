<?php

namespace App\Mail;

use App\Models\DemandePersonnel;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DemandeNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public DemandePersonnel $demande,
        public string $titre,
        public string $contenu,
        public ?string $actionUrl = null,
        public ?string $actionLabel = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "{$this->titre} — {$this->demande->reference}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.demande-notification',
        );
    }
}
