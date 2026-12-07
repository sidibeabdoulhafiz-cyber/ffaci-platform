<?php

namespace App\Filament\Resources\ParcoursModeles\Pages;

use App\Filament\Resources\ParcoursModeles\ParcoursModeleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageParcoursModeles extends ManageRecords
{
    protected static string $resource = ParcoursModeleResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Ajouter un parcours type')];
    }
}
