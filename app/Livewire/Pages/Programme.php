<?php

namespace App\Livewire\Pages;

use App\Models\Edition;
use App\Models\ParametreSite;
use App\Support\Seo;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.site')]
class Programme extends Component
{
    public ?Edition $edition = null;

    public function mount(): void
    {
        $this->edition = Edition::where('est_courante', true)
            ->with('parcours')
            ->first();

        if (! $this->edition) {
            $this->redirectRoute('accueil');
        }
    }

    public function render()
    {
        $seo = Seo::page('programme', 'Programme', ['Programme' => Seo::route('programme')]);

        if ($this->edition) {
            $seo->schemas[] = Seo::evenement($this->edition, ParametreSite::current());
        }

        return view('livewire.pages.programme')->layoutData(['seo' => $seo]);
    }
}