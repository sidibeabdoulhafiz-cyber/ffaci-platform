<?php

namespace App\Filament\Resources\PagesLegales\Pages;

use App\Filament\Resources\PagesLegales\PageLegaleResource;
use Filament\Resources\Pages\EditRecord;

class EditPageLegale extends EditRecord
{
    protected static string $resource = PageLegaleResource::class;

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
