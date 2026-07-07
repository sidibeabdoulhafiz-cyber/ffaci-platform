<?php

namespace App\Filament\Resources\Parcours\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ParcoursForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('edition_id')
                    ->label('Édition')
                    ->relationship('edition', 'nom')
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->placeholder('Aucune (parcours modèle)'),

                TextInput::make('nom')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(
                        fn($state, callable $set) =>
                        $set('slug', Str::slug($state))
                    ),

                TextInput::make('distance')
                    ->numeric()
                    ->placeholder('ex: 10'),
                Textarea::make('description')
                    ->label('Critères d\'éligibilité / description')
                    ->rows(2)
                    ->columnSpanFull(),
                Toggle::make('actif')
                    ->default(true),

                TextInput::make('ordre')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
