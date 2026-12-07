<?php

namespace App\Filament\Resources\Actualites\Schemas;

use App\Enums\StatutActualite;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ActualiteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('auteur', 'name')
                    ->default(fn() => auth()->id())
                    ->disabled()
                    ->dehydrated(),
                TextInput::make('titre')
                    ->live(onBlur: true)->afterStateUpdated(fn($state, callable $set) => $set('slug', \Str::slug($state)))
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                FileUpload::make('image')->image()
                    ->disk('public')
                    ->directory('actualites')->required(),
                Textarea::make('resume')
                    ->columnSpanFull(),
                RichEditor::make('contenu')
                    ->label('Contenu')
                    ->required()
                    ->columnSpanFull(),
                Select::make('statut')
                    ->options(\App\Enums\StatutActualite::class)->required()
                    ->default(\App\Enums\StatutActualite::Brouillon)
                    ->live(),
                DateTimePicker::make('published_at')->visible(fn(callable $get) => $get('statut') === \App\Enums\StatutActualite::Publie),
                Section::make('Apparence dans Google et sur les réseaux sociaux')
                    ->description('Facultatif. Vide : le titre et le résumé de l\'article sont utilisés.')
                    ->collapsed()
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('meta_titre')
                            ->label('Titre affiché dans Google')
                            ->helperText('Idéalement 50 à 60 caractères.')
                            ->maxLength(70),
                        Textarea::make('meta_description')
                            ->label('Résumé affiché sous le titre')
                            ->helperText('Idéalement 120 à 155 caractères.')
                            ->maxLength(320)
                            ->rows(3),
                    ]),
            ]);
    }
}
