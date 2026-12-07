<?php

namespace App\Mail;

use App\Models\Annonce;
use App\Models\ParametreSite;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class AnnonceMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Annonce $annonce, public string $destinataire) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->annonce->sujet);
    }

    public function headers(): Headers
    {
        return new Headers(text: [
            'List-Unsubscribe' => '<'.$this->lienDesinscription().'>',
        ]);
    }

    public function content(): Content
    {
        $site = ParametreSite::current();

        return new Content(
            markdown: 'emails.annonce',
            with: [
                'site' => $site,
                'contenu' => $this->annonce->message,
                'urlInscription' => route('inscription'),
                'urlGroupe' => $site->whatsapp_groupe_url,
                'urlDesinscription' => $this->lienDesinscription(),
            ],
        );
    }

    private function lienDesinscription(): string
    {
        return URL::signedRoute('communication.desinscrire', ['email' => $this->destinataire]);
    }
}
