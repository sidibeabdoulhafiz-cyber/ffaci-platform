<?php

namespace App\Filament\Resources\Corps\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CorpsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                   TextInput::make('nom')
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
