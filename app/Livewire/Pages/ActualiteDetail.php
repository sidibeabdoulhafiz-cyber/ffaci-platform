<?php

namespace App\Livewire\Pages;

use App\Models\Actualite;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.site')]
class ActualiteDetail extends Component
{
    public Actualite $actualite;

    public function mount(string $slug): void
    {
        $this->actualite = Actualite::where('slug', $slug)
            ->whereNotNull('published_at')
            ->firstOrFail();
    }

    public function render()
    {
        return view('livewire.pages.actualite-detail')
            ->layoutData(['title' => $this->actualite->titre]);
    }
}