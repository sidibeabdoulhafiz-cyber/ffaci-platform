<?php

namespace App\Livewire\Pages;

use App\Models\ParametreSite;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.site')]
#[Title('Contact')]
class Contact extends Component
{
    public string $nom = '';
    public string $email = '';
    public string $message = '';

    public bool $envoye = false;

    protected function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ];
    }

    public function envoyer(): void
    {
        $this->validate();

        $destinataire = ParametreSite::current()->email_contact;

        if ($destinataire) {
            Mail::raw(
                "Nom : {$this->nom}\nEmail : {$this->email}\n\n{$this->message}",
                function ($mail) use ($destinataire) {
                    $mail->to($destinataire)
                        ->subject('Nouveau message depuis le site COFFACI')
                        ->replyTo($this->email, $this->nom);
                }
            );
        }

        $this->reset(['nom', 'email', 'message']);
        $this->envoye = true;
    }

    public function getParametreProperty(): ParametreSite
    {
        return ParametreSite::current();
    }

    public function render()
    {
        return view('livewire.pages.contact');
    }
}