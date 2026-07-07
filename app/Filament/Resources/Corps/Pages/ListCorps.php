<?php

namespace App\Filament\Resources\Corps\Pages;

use App\Filament\Resources\Corps\CorpsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCorps extends ListRecords
{
    protected static string $resource = CorpsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
