<?php

namespace App\Filament\Resources\Galeries\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GalerieForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('edition_id')
                    ->relationship('edition', 'nom')->searchable()->preload()->required(),
                TextInput::make('nom')
                    ->required(),
                TextInput::make('slug')
                    ->label('Adresse de l\'album')
                    ->prefix('/galerie/')
                    ->helperText('Laissez vide : elle est créée automatiquement à partir du nom.')
                    ->maxLength(191),
                Textarea::make('description')
                    ->columnSpanFull(),
                FileUpload::make('couverture')->disk('public')->image()->directory('galeries'),
                Toggle::make('publie')
                    ->default(false),
            ]);
    }
}
