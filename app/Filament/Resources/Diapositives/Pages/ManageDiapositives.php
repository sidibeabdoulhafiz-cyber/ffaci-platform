<?php

namespace App\Filament\Resources\Diapositives\Pages;

use App\Filament\Resources\Diapositives\DiapositiveResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageDiapositives extends ManageRecords
{
    protected static string $resource = DiapositiveResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Ajouter une diapositive')];
    }
}
