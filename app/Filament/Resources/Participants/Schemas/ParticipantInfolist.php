<?php

namespace App\Filament\Resources\Participants\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ParticipantInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('edition.id')
                    ->label('Edition'),
                TextEntry::make('parcours_id')
                    ->numeric(),
                TextEntry::make('pays.id')
                    ->label('Pays'),
                TextEntry::make('numero_inscription'),
                TextEntry::make('nom'),
                TextEntry::make('prenom'),
                TextEntry::make('whatsapp'),
                TextEntry::make('sexe')
                    ->badge(),
                TextEntry::make('date_naissance')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('email')
                    ->label('Email address')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
