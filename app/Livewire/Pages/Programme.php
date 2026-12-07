<?php

namespace App\Livewire\Pages;

use App\Models\Edition;
use App\Models\ParametreSite;
use App\Models\ParcoursModele;
use App\Support\Seo;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.site')]
class Programme extends Component
{
    /**
     * The edition being prepared or run: current and race day not over.
     * Otherwise the page presents the standard courses.
     */
    public function getEditionProperty(): ?Edition
    {
        $edition = Edition::courante();

        return $edition && ! $edition->estTerminee() ? $edition : null;
    }

    public function getParcoursProperty()
    {
        return $this->edition
            ? $this->edition->parcours()->where('actif', true)->orderBy('ordre')->get()
            : ParcoursModele::where('actif', true)->orderBy('ordre')->get();
    }

    public function getInscriptionsOuvertesProperty(): bool
    {
        return (bool) $this->edition?->inscriptionsSontOuvertes();
    }

    public function render()
    {
        $seo = Seo::page('programme', 'Programme et parcours', ['Programme' => Seo::route('programme')]);

        if ($this->edition) {
            $seo->titre = $seo->titreComplet ? $seo->titre : 'Programme '.$this->edition->annee;
            $seo->description ??= trim('Date, lieu et parcours de l\'édition '.$this->edition->annee.' des '.Seo::SOUS_TITRE
                .($this->edition->lieu ? ', à '.$this->edition->lieu : '').'.');
            $seo->schemas[] = Seo::evenement($this->edition, ParametreSite::current());
        } else {
            $seo->description ??= 'Marche de 3 km ouverte à tous et courses à pied : découvrez les parcours des '.Seo::SOUS_TITRE.' et à qui chacun s\'adresse.';
        }

        return view('livewire.pages.programme')->layoutData(['seo' => $seo]);
    }
}
