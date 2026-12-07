<?php

namespace App\Mail;

use App\Models\AbonneNewsletter;
use App\Models\ParametreSite;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ConfirmationNewsletter extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public AbonneNewsletter $abonne) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmez votre inscription à la lettre d\'information '.ParametreSite::current()->nom_plateforme,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.confirmation-newsletter',
            with: [
                'site' => ParametreSite::current(),
                'urlConfirmation' => route('newsletter.confirmer', $this->abonne->token),
                'urlDesinscription' => route('newsletter.desinscrire', $this->abonne->token),
            ],
        );
    }
}
