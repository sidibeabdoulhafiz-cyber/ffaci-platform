<?php

namespace App\Livewire\Pages;

use App\Models\Edition;
use App\Models\Galerie;
use Livewire\Attributes\Layout;
use App\Support\Seo;
use Livewire\Component;

#[Layout('components.layouts.site')]
class Galeries extends Component
{
    public int $limite = 3;

    public function voirPlus(): void
    {
        $this->limite += 3;
    }

    public function render()
    {
        $editionCouranteId = Edition::where('est_courante', true)->value('id');

        $total = Galerie::query()
            ->where('publie', true)
            ->when($editionCouranteId, fn ($query) => $query->where('edition_id', '!=', $editionCouranteId))
            ->count();

        $galeries = Galerie::query()
            ->where('publie', true)
            // ->when($editionCouranteId, fn ($query) => $query->where('edition_id', '!=', $editionCouranteId))
            ->with('edition')
            ->latest()
            ->take($this->limite)
            ->get();

        return view('livewire.pages.galeries', [
            'galeries' => $galeries,
            'total' => $total,
        ])->layoutData([
            'seo' => Seo::page('galerie', 'Galerie photos', ['Galerie' => Seo::route('galerie')]),
        ]);
    }
}