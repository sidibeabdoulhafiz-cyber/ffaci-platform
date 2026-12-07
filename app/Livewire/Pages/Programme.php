<?php

namespace App\Livewire\Pages;

use App\Models\Edition;
use App\Models\ParametreSite;
use App\Support\Seo;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.site')]
class Programme extends Component
{
    public function getEditionProperty(): ?Edition
    {
        return Edition::aAfficher()?->load('parcours');
    }

    public function getInscriptionsOuvertesProperty(): bool
    {
        return (bool) $this->edition?->inscriptionsSontOuvertes();
    }

    public function render()
    {
        $seo = Seo::page('programme', 'Programme', ['Programme' => Seo::route('programme')]);

        if ($this->edition) {
            $seo->titre = $seo->titreComplet ? $seo->titre : 'Programme '.$this->edition->annee;
            $seo->description ??= trim('Date, lieu et parcours de la '.$this->edition->nom.' édition des '.Seo::SOUS_TITRE
                .($this->edition->lieu ? ', à '.$this->edition->lieu : '').'.');
            $seo->schemas[] = Seo::evenement($this->edition, ParametreSite::current());
        }

        return view('livewire.pages.programme')->layoutData(['seo' => $seo]);
    }
}
