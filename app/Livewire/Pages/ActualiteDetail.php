<?php

namespace App\Livewire\Pages;

use App\Models\Actualite;
use App\Models\ParametreSite;
use App\Support\Seo;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.site')]
class ActualiteDetail extends Component
{
    public Actualite $actualite;

    public function mount(string $slug): void
    {
        $this->actualite = Actualite::publiees()
            ->where('slug', $slug)
            ->firstOrFail();

        $this->actualite->compterVue();
    }

    public function getAutresProperty()
    {
        return Actualite::publiees()
            ->whereKeyNot($this->actualite->id)
            ->latest('published_at')
            ->take(3)
            ->get();
    }

    public function render()
    {
        $a = $this->actualite;
        $seo = new Seo(
            titre: $a->meta_titre ?: $a->titre,
            description: $a->meta_description ?: $a->resume ?: $a->contenu,
            image: $a->image,
            type: 'article',
            fil: [
                'Actualités' => Seo::route('actualites'),
                $a->titre => Seo::route('actualites.show', $a->slug),
            ],
            schemas: [Seo::article($a, ParametreSite::current())],
        );

        return view('livewire.pages.actualite-detail')->layoutData(['seo' => $seo]);
    }
}
