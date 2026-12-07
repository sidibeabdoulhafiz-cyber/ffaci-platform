<?php

namespace App\Filament\Resources\Galeries\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalerieForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Album')
                    ->description('Après l\'enregistrement, ajoutez les photos en bas de la page.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('nom')->label('Titre de l\'album')->required()->maxLength(120)
                            ->placeholder('ex. Foulées 2025 : le départ'),
                        Select::make('edition_id')->label('Édition')
                            ->relationship('edition', 'nom')->searchable()->preload()->required(),
                        Textarea::make('description')->label('Description (facultative)')->rows(2)->columnSpanFull(),
                        FileUpload::make('couverture')->label('Image de couverture (facultative)')
                            ->helperText('Vide : la première photo de l\'album sert de couverture.')
                            ->disk('public')->directory('galeries')->image()->imageEditor()
                            ->imageResizeMode('contain')->imageResizeTargetWidth('1600')->imageResizeUpscale(false),
                        Toggle::make('publie')->label('Album en ligne')->default(true)->inline(false),
                        TextInput::make('slug')->label('Adresse de l\'album')->prefix('/galerie/')
                            ->helperText('Laissez vide : créée automatiquement à partir du titre.')
                            ->maxLength(191)->columnSpanFull(),
                    ]),
            ]);
    }
}
