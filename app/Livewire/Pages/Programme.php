<?php

namespace App\Livewire\Pages;

use App\Models\Edition;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.site')]
#[Title('Programme')]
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
        return view('livewire.pages.programme');
    }
}