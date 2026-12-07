<?php

namespace App\Filament\Resources\Editions\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class EditionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('annee')
                    ->numeric(),
                TextEntry::make('nom'),
                TextEntry::make('slug'),
                TextEntry::make('date_debut')
                    ->date(),
                TextEntry::make('date_fin')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('lieu')
                    ->placeholder('-'),
                TextEntry::make('horaires')
                    ->placeholder('-'),
                TextEntry::make('parcours.nom')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('statut'),
                IconEntry::make('est_courante')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
