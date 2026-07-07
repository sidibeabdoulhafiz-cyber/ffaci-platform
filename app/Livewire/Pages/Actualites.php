<?php

namespace App\Livewire\Pages;

use App\Enums\StatutActualite;
use App\Models\Actualite;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.site')]
#[Title('Actualités')]
class Actualites extends Component
{
    use WithPagination;

    public function render()
    {
        $actualites = Actualite::query()
            ->where('statut', StatutActualite::Publie)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(9);

        return view('livewire.pages.actualites', compact('actualites'));
    }
}