<?php

namespace App\Mail;

use App\Models\ParametreSite;
use App\Models\Participant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use App\Support\RecuPdf;
use Illuminate\Mail\Mailables\Attachment;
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

    /** The receipt itself travels with the e-mail. */
    public function attachments(): array
    {
        try {
            $pdf = RecuPdf::contenu($this->participant);
        } catch (\Throwable $e) {
            report($e);

            return []; // the e-mail still leaves, with its link to the receipt

        }

        return [
            Attachment::fromData(fn () => $pdf, RecuPdf::nomFichier($this->participant))->withMime('application/pdf'),
        ];
    }
}
