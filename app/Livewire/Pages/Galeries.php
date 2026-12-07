<?php

namespace App\Livewire\Pages;

use App\Models\Edition;
use App\Models\Galerie;
use App\Support\Seo;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.site')]
class Galeries extends Component
{
    public const PAR_PAGE = 9;

    public int $limite = self::PAR_PAGE;

    /** Filter by edition year (kept in the address so it can be shared). */
    #[Url(as: 'annee', except: null)]
    public ?int $annee = null;

    public function voirPlus(): void
    {
        $this->limite += self::PAR_PAGE;
    }

    public function filtrer(?int $annee): void
    {
        $this->annee = $annee;
        $this->limite = self::PAR_PAGE;
    }

    public function render()
    {
        $requete = Galerie::query()
            ->where('publie', true)
            ->whereHas('photos')
            ->when($this->annee, fn ($q) => $q->whereHas('edition', fn ($e) => $e->where('annee', $this->annee)));

        $total = (clone $requete)->count();

        $galeries = $requete
            ->with(['edition', 'photos' => fn ($q) => $q->limit(1)])
            ->withCount('photos')
            ->latest()
            ->take($this->limite)
            ->get();

        $annees = Edition::whereHas('galeries', fn ($q) => $q->where('publie', true))
            ->orderByDesc('annee')->pluck('annee')->unique()->values();

        return view('livewire.pages.galeries', compact('galeries', 'total', 'annees'))->layoutData([
            'seo' => Seo::page('galerie', 'Galerie photos', ['Galerie' => Seo::route('galerie')]),
        ]);
    }
}
