<?php

namespace App\Livewire\Pages;

use App\Models\Contenu;
use App\Models\MessageContact;
use App\Models\ParametreSite;
use App\Support\Seo;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.site')]
class Contact extends Component
{
    /** Maximum messages per visitor (IP) per window. */
    public const LIMITE_ENVOIS = 3;

    public const FENETRE_SECONDES = 600;

    public string $nom = '';

    public string $email = '';

    public string $telephone = '';

    public string $sujet = '';

    public string $message = '';

    /** Honeypot: hidden from people, filled in by bots. */
    public string $site_web = '';

    public bool $envoye = false;

    protected function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'max:255', 'email:rfc,strict,filter', 'regex:/@[^@\s]+\.[a-z]{2,}$/i'],
            'telephone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9 ]{8,18}$/'],
            'sujet' => ['required', 'string', Rule::in($this->sujets())],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    /** Each field is checked as soon as the visitor leaves it. */
    public function updated(string $champ): void
    {
        if (in_array($champ, ['nom', 'email', 'telephone'], true)) {
            $this->validateOnly($champ);
        }
    }

    protected function messages(): array
    {
        return [
            'sujet.required' => 'Choisissez un sujet.',
            'email.email' => "Cette adresse e-mail n'est pas valide.",
            'email.regex' => "Cette adresse e-mail n'est pas valide.",
            'telephone.regex' => "Ce numéro n'est pas valide.",
            'message.min' => 'Votre message est un peu court (10 caractères minimum).',
        ];
    }

    public function envoyer(): void
    {
        // Bots that fill the hidden field get the success screen and nothing is sent.
        if ($this->site_web !== '') {
            $this->reset(['nom', 'email', 'telephone', 'sujet', 'message', 'site_web']);
            $this->envoye = true;

            return;
        }

        $this->validate();

        $cle = 'contact:'.request()->ip();
        if (RateLimiter::tooManyAttempts($cle, self::LIMITE_ENVOIS)) {
            $minutes = (int) ceil(RateLimiter::availableIn($cle) / 60);
            $this->addError('message', "Vous avez envoyé plusieurs messages en peu de temps. Merci de réessayer dans {$minutes} minute(s).");

            return;
        }
        RateLimiter::hit($cle, self::FENETRE_SECONDES);

        $destinataire = ParametreSite::current()->email_contact;

        if ($destinataire) {
            Mail::raw(
                "Nom : {$this->nom}\nEmail : {$this->email}\n\n{$this->message}",
                function ($mail) use ($destinataire) {
                    $mail->to($destinataire)
                        ->subject('Nouveau message depuis le site '.ParametreSite::current()->nom_plateforme)
                        ->replyTo($this->email, $this->nom);
                }
            );
        }

        $this->reset(['nom', 'email', 'message']);
        $this->envoye = true;
    }

    /** @return array<int, string> subjects offered in the list (editable in "Textes du site") */
    public function sujets(): array
    {
        return Contenu::liste('contact.sujets');
    }

    public function getParametreProperty(): ParametreSite
    {
        return ParametreSite::current();
    }

    public function render()
    {
        return view('livewire.pages.contact')->layoutData([
            'seo' => Seo::page('contact', 'Contact', ['Contact' => Seo::route('contact')]),
        ]);
    }
}
