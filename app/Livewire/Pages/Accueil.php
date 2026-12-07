<?php

namespace App\Livewire\Pages;

use App\Models\Actualite;
use App\Models\Edition;
use App\Models\ParametreSite;
use Livewire\Attributes\Layout;
use App\Support\Seo;
use Livewire\Component;

#[Layout('components.layouts.site')]
class Accueil extends Component
{
    public function getEditionProperty(): ?Edition
    {
        return Edition::where('est_courante', true)->first();
    }

    public function getPartenairesProperty()
{
    if (! $this->edition) {
        return collect();
    }

    return \App\Models\Partenaire::where('edition_id', $this->edition->id)
        ->where('actif', true)
        ->orderBy('ordre_affichage')
        ->get();
}

    public function getParametreProperty(): ParametreSite
    {
        return ParametreSite::current();
    }

    public function getActualitesPharesProperty()
    {
        return Actualite::publiees()
            ->latest('published_at')
            ->take(3)
            ->get();
    }

    public function render()
    {
        $seo = Seo::page('accueil', $this->parametre->nom_plateforme.' — '.Seo::SOUS_TITRE);
        $seo->titreComplet = true;

        if ($this->edition) {
            $seo->schemas[] = Seo::evenement($this->edition, $this->parametre);
        }

        return view('livewire.pages.accueil')->layoutData(['seo' => $seo]);
    }
}