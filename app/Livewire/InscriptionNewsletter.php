<?php

namespace App\Livewire;

use App\Mail\ConfirmationNewsletter;
use App\Models\AbonneNewsletter;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Component;

class InscriptionNewsletter extends Component
{
    public string $email = '';

    /** Honeypot. */
    public string $entreprise = '';

    public bool $envoye = false;

    /** 'sombre' (footer) or 'clair' (light page background). */
    public string $variante = 'sombre';

    public function inscrire(): void
    {
        if ($this->entreprise !== '') {
            $this->envoye = true;

            return;
        }

        $this->validate(['email' => ['required', 'email', 'max:255']]);

        $cle = 'newsletter:'.request()->ip();
        if (RateLimiter::tooManyAttempts($cle, 5)) {
            $this->addError('email', 'Trop de tentatives. Merci de réessayer un peu plus tard.');

            return;
        }
        RateLimiter::hit($cle, 3600);

        $email = Str::lower(trim($this->email));
        $abonne = AbonneNewsletter::firstOrNew(['email' => $email]);

        // Already confirmed and active: show the same message, send nothing
        // (no way for a visitor to learn whether an address is on the list).
        if (! $abonne->exists || ! $abonne->estActif()) {
            $abonne->fill(['ip' => request()->ip(), 'desabonne_at' => null, 'confirme_at' => null]);
            $abonne->save();
            Mail::to($abonne->email)->send(new ConfirmationNewsletter($abonne));
        }

        $this->reset('email');
        $this->envoye = true;
    }

    public function render()
    {
        return view('livewire.inscription-newsletter');
    }
}
