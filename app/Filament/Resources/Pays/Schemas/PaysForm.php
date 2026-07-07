<?php

namespace App\Filament\Resources\Pays\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;


class PaysForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                    ->unique(ignoreRecord: true)
                    ->required(),
                TextInput::make('code_iso')
                    ->required()
                    ->maxLength(3)
                    ->unique(ignoreRecord: true)
                    ->extraInputAttributes(['style' => 'text-transform: uppercase'])
                    ->dehydrateStateUsing(fn(string $state): string => strtoupper($state)),
                TextInput::make('indicatif_telephone')
                    ->tel()
                    ->placeholder('+225')
                    ->required(),
            ]);
    }
}
