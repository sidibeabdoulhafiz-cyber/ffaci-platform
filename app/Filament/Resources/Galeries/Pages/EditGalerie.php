<?php

namespace App\Filament\Resources\Galeries\Pages;

use App\Filament\Resources\Galeries\GalerieResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGalerie extends EditRecord
{
    protected static string $resource = GalerieResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
