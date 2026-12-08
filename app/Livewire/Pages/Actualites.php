<?php

namespace App\Livewire\Pages;

use App\Models\Actualite;
use App\Support\Seo;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.site')]
class Actualites extends Component
{
    /** Articles shown under the featured one; "Voir plus" adds more. */
    public int $nombre = 6;

    public function voirPlus(): void
    {
        $this->nombre += 6;
    }

    public function render()
    {
        $une = Actualite::publiees()->parImportance()->first();

        $liste = $une
            ? Actualite::publiees()->whereKeyNot($une->id)->latest('published_at')->take($this->nombre + 1)->get()
            : collect();

        return view('livewire.pages.actualites', [
            'une' => $une,
            'actualites' => $liste->take($this->nombre),
            'encore' => $liste->count() > $this->nombre,
        ])->layoutData([
            'seo' => Seo::page('actualites', 'Actualités', ['Actualités' => Seo::route('actualites')]),
        ]);
    }
}
