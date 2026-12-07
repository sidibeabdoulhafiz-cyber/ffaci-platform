<?php

namespace App\Livewire\Pages;

use App\Models\Actualite;
use Livewire\Attributes\Layout;
use App\Support\Seo;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.site')]
class Actualites extends Component
{
    use WithPagination;

    public function render()
    {
        $actualites = Actualite::query()
            ->publiees()
            ->latest('published_at')
            ->paginate(9);

        return view('livewire.pages.actualites', compact('actualites'))->layoutData([
            'seo' => Seo::page('actualites', 'Actualités', ['Actualités' => Seo::route('actualites')]),
        ]);
    }
}