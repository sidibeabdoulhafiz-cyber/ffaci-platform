<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Support\Icons\Heroicon;

/** All pictures of the fixed pages, with where each one appears and a crop tool. */
class PhotosDuSite extends TextesDuSite
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $navigationLabel = 'Photos du site';

    protected static ?string $title = 'Photos du site';

    protected static ?int $navigationSort = 0;

    protected static ?string $slug = 'photos-du-site';

    public function getSubheading(): ?string
    {
        return 'Ajoutez, rangez et recadrez les photos des pages fixes. Les photos des actualités, des galeries et du carrousel se gèrent dans leurs propres rubriques.';
    }

    protected function ecrans(): array
    {
        return ['photos' => config('contenus.photos')];
    }
}
