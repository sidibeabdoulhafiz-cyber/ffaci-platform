<?php

namespace App\Filament\Resources\Parcours\Schemas;

use App\Models\ParcoursModele;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ParcoursForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('modele')
                    ->label('Partir d\'un parcours type')
                    ->helperText('Remplit le nom, la distance, le public et la description ; vous pouvez ensuite les adapter.')
                    ->options(fn () => ParcoursModele::orderBy('ordre')->pluck('nom', 'id'))
                    ->placeholder('Choisir…')
                    ->dehydrated(false)
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($modele = ParcoursModele::find($state)) {
                            $set('nom', $modele->nom);
                            $set('distance', $modele->distance);
                            $set('public_vise', $modele->public_vise);
                            $set('description', $modele->description);
                        }
                    })
                    ->columnSpanFull(),

                Select::make('edition_id')
                    ->label('Édition')
                    ->relationship('edition', 'nom')
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->placeholder('Aucune'),

                TextInput::make('nom')
                    ->required(),

                TextInput::make('distance')
                    ->label('Distance (km)')
                    ->numeric()
                    ->placeholder('ex. 10'),

                TextInput::make('public_vise')
                    ->label('À qui s\'adresse ce parcours')
                    ->placeholder('ex. Femmes de tout âge et jeunes de moins de 18 ans')
                    ->helperText('Vide : le texte du parcours type de même distance est affiché.')
                    ->maxLength(255),

                Textarea::make('description')
                    ->label('Description')
                    ->helperText('Vide : la description du parcours type de même distance est affichée.')
                    ->rows(3)
                    ->columnSpanFull(),

                Toggle::make('actif')
                    ->default(true),

                TextInput::make('ordre')
                    ->label('Ordre d\'affichage')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
