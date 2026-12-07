<?php

namespace App\Livewire\Pages;

use App\Models\Galerie;
use App\Support\Seo;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.site')]
class GalerieDetail extends Component
{
    public Galerie $galerie;

    public function mount(Galerie $galerie): void
    {
        abort_unless($galerie->publie, 404);

        $this->galerie = $galerie->load(['photos' => fn ($query) => $query->orderBy('ordre')]);
    }

    public function render()
    {
        $g = $this->galerie;
        $seo = new Seo(
            titre: $g->nom.' — Galerie photos',
            description: $g->description,
            image: $g->couverture ?: $g->photos->first()?->image,
            fil: [
                'Galerie' => Seo::route('galerie'),
                $g->nom => Seo::route('galerie.show', $g),
            ],
        );

        return view('livewire.pages.galerie-detail')->layoutData(['seo' => $seo]);
    }
}