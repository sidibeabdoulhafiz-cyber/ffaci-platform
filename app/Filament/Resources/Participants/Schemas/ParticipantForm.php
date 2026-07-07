<?php

namespace App\Filament\Resources\Participants\Schemas;

use App\Enums\Sexe;
use App\Models\Edition;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ParticipantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('edition_id')
                    ->relationship('edition', 'nom')
                    ->default(fn() => Edition::where('est_courante', true)->value('id'))
                    ->disabled()
                    ->dehydrated() // Important : enregistre la valeur même si le champ est désactivé
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live(),
                      TextInput::make('numero_cni')
                    ->label('N° CNI')
                    ->maxLength(20),
                Select::make('parcours_id')
                    ->label('Parcours')
                    ->relationship('parcours', 'nom')
                    ->searchable()
                    ->preload()
                    ->required(),
              
                Select::make('corps_id')
                    ->label('Corps')
                    ->relationship('corps', 'nom')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('pays_id')
                    ->relationship('pays', 'nom')
                    ->searchable()
                    ->preload()
                    ->required(),
                // TextInput::make('numero_inscription')
                //     ->disabled()
                //     ->dehydrated(false),
                TextInput::make('nom')
                    ->required(),
                TextInput::make('prenom')
                    ->required(),
                TextInput::make('whatsapp')
                    ->tel()
                    ->regex('/^\+?[0-9]{8,15}$/')
                    ->required(),
                Select::make('sexe')
                    ->options(Sexe::class)
                    ->required(),
                DatePicker::make('date_naissance')
                    ->maxDate(now()),
                TextInput::make('email')
                    ->label('Email')
                    ->email(),
            ]);
    }
}
