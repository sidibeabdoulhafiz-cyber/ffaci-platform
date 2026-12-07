<?php

namespace App\Livewire\Pages;

use App\Models\ParametreSite;
use Livewire\Attributes\Layout;
use App\Support\Seo;
use Livewire\Component;

#[Layout('components.layouts.site')]
class APropos extends Component
{
    public function getParametreProperty(): ParametreSite
    {
        return ParametreSite::current();
    }

    public function render()
    {
        return view('livewire.pages.a-propos')->layoutData([
            'seo' => Seo::page('a-propos', 'À propos', ['À propos' => Seo::route('a-propos')]),
        ]);
    }
}