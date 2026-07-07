<?php

namespace App\Filament\Resources\Corps\Pages;

use App\Filament\Resources\Corps\CorpsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCorps extends EditRecord
{
    protected static string $resource = CorpsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
