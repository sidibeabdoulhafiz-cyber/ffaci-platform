<?php

namespace App\Filament\Resources\Diapositives\Pages;

use App\Filament\Resources\Diapositives\DiapositiveResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageDiapositives extends ManageRecords
{
    protected static string $resource = DiapositiveResource::class;

    public function getSubheading(): ?string
    {
        $n = \App\Models\Actualite::publiees()->where('dans_carrousel', true)->count();

        return 'Les diapositives s’affichent dans l’ordre sur l’accueil. '
            .($n ? "{$n} actualité(s) cochée(s) « Dans le carrousel » s’ajoutent automatiquement à la suite."
                 : 'Pour y mettre une actualité, cochez « Dans le carrousel » dans l’actualité.');
    }

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Ajouter une diapositive')];
    }
}
