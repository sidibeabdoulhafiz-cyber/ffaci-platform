<?php

namespace App\Livewire\Pages;

use App\Models\ParametreSite;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.site')]
#[Title('À propos')]
class APropos extends Component
{
    public function getParametreProperty(): ParametreSite
    {
        return ParametreSite::current();
    }

    public function render()
    {
        return view('livewire.pages.a-propos');
    }
}