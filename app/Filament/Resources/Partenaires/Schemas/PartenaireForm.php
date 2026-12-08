<?php

namespace App\Filament\Resources\Partenaires\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PartenaireForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('edition_id')
                    ->relationship('edition', 'nom')->searchable()->preload()->required(),
                TextInput::make('nom')
                    ->required(),
                FileUpload::make('logo')
                    ->image()->imageEditor()->imageEditorAspectRatios([null, '1:1', '16:9'])
                    ->disk('public')
                    ->visibility('public')
                    ->directory('partenaires')
                    ->required(),
                TextInput::make('site_web')
                    ->url(),
                Select::make('type')->options(['sponsor' => 'Sponsor', 'institutionnel' => 'Partenaire institutionnel', 'media' => 'Partenaire média'])
                    ->required(),
                TextInput::make('ordre_affichage')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('actif')
                    ->default(true)
                    ->required(),
            ]);
    }
}
