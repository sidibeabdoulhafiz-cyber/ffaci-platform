<?php

namespace App\Mail;

use App\Models\MessageContact;
use App\Models\ParametreSite;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** The committee's answer to a contact-form message, sent from the admin. */
class ReponseContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public MessageContact $messageContact) {}

    public function envelope(): Envelope
    {
        $site = ParametreSite::current();

        return new Envelope(
            subject: 'Re : '.($this->messageContact->sujet ?: 'votre message').' | '.$site->nom_plateforme,
            replyTo: $site->email_contact ? [new Address($site->email_contact, $site->nom_plateforme)] : [],
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.reponse-contact', with: ['site' => ParametreSite::current()]);
    }
}
