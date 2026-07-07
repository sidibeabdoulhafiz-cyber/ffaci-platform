<?php

namespace App\Livewire\Pages;

use App\Models\Galerie;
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
        return view('livewire.pages.galerie-detail')
            ->layoutData(['title' => $this->galerie->nom]);
    }
}