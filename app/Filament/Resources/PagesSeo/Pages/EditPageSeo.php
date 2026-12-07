<?php

namespace App\Filament\Resources\PagesSeo\Pages;

use App\Filament\Resources\PagesSeo\PageSeoResource;
use Filament\Resources\Pages\EditRecord;

class EditPageSeo extends EditRecord
{
    protected static string $resource = PageSeoResource::class;

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
