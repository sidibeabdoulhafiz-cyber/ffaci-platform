<?php

namespace App\Livewire\Pages;

use App\Models\Actualite;
use App\Models\Edition;
use App\Models\ParametreSite;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.site')]
#[Title('Accueil')]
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
        return Actualite::latest('published_at')
            ->take(3)
            ->get();
    }

    public function render()
    {
        return view('livewire.pages.accueil');
    }
}