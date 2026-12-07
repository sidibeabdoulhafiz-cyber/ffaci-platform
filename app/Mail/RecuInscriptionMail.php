<?php

namespace App\Mail;

use App\Models\ParametreSite;
use App\Models\Participant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RecuInscriptionMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Participant $participant) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Votre inscription est confirmée — n° '.$this->participant->numero_inscription);
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.recu-inscription',
            with: [
                'p' => $this->participant->loadMissing(['edition', 'parcours']),
                'site' => ParametreSite::current(),
                'urlRecu' => $this->participant->urlRecu(),
            ],
        );
    }
}
