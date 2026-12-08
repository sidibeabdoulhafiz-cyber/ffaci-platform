<?php

namespace App\Filament\Resources\Actualites\Schemas;

use App\Enums\StatutActualite;
use App\Models\Actualite;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class ActualiteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                // Main column: the article itself.
                Section::make('Article')
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        TextInput::make('titre')->label('Titre')
                            ->required()->maxLength(160)
                            ->placeholder('Ex. : Les inscriptions de la 6e édition sont ouvertes')
                            ->helperText(fn (?Actualite $record) => $record?->slug
                                ? new HtmlString('Adresse de l’article : <strong>/actualites/'.e($record->slug).'</strong> (créée automatiquement, elle ne change pas pour que les liens partagés restent valides).')
                                : 'L’adresse de l’article est créée automatiquement à partir du titre.'),
                        Textarea::make('resume')->label('Chapeau')
                            ->helperText('Deux ou trois lignes qui résument l’article. Affiché sur la liste des actualités et dans Google.')
                            ->rows(3)->maxLength(400)
                            ->live(debounce: 500)
                            ->hint(fn (?string $state) => mb_strlen((string) $state).' / 400'),
                        RichEditor::make('contenu')->label('Texte de l’article')
                            ->required()
                            ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('actualites/contenu'),
                    ]),

                // Side column: picture and publication.
                Grid::make(1)
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Photo')
                            ->schema([
                                FileUpload::make('image')->hiddenLabel()
                                    ->image()->required()
                                    ->disk('public')->directory('actualites')
                                    ->maxSize(8192)
                                    ->imageEditor()->imageEditorAspectRatios(['16:9', '4:3', '1:1', null])
                                    ->imageResizeMode('contain')->imageResizeTargetWidth('1920')->imageResizeUpscale(false)
                                    ->helperText('Photo en largeur conseillée. Cliquez sur le crayon pour la recadrer.'),
                            ]),
                        Section::make('Publication')
                            ->schema([
                                ToggleButtons::make('statut')->hiddenLabel()
                                    ->options(StatutActualite::class)
                                    ->default(StatutActualite::Brouillon)
                                    ->inline()->required()->live()
                                    ->afterStateUpdated(function ($state, callable $set, Get $get) {
                                        if (self::estPublie($state) && blank($get('published_at'))) {
                                            $set('published_at', now()->format('Y-m-d H:i'));
                                        }
                                    }),
                                DateTimePicker::make('published_at')->label('Date de publication')
                                    ->seconds(false)
                                    ->helperText('Une date future programme la publication : l’article apparaîtra seul à cette date.')
                                    ->visible(fn (Get $get) => self::estPublie($get('statut')))
                                    ->required(fn (Get $get) => self::estPublie($get('statut'))),
                                Toggle::make('a_la_une')->label('À la une')
                                    ->helperText('Mis en avant en haut de la page Actualités et de l’accueil. Un seul article à la fois : cocher ici retire l’ancien.'),
                                Toggle::make('dans_carrousel')->label('Dans le carrousel de l’accueil')
                                    ->helperText('L’article devient une diapositive du carrousel, avec sa photo, son titre et un bouton « Lire l’article ».'),
                            ]),
                        Section::make('Apparence dans Google')
                            ->description('Facultatif : le titre et le chapeau sont utilisés sinon.')
                            ->collapsed()
                            ->schema([
                                TextInput::make('meta_titre')->label('Titre dans Google')
                                    ->maxLength(70)->live(debounce: 500)
                                    ->hint(fn (?string $state) => mb_strlen((string) $state).' / 60'),
                                Textarea::make('meta_description')->label('Résumé dans Google')
                                    ->maxLength(320)->rows(3)->live(debounce: 500)
                                    ->hint(fn (?string $state) => mb_strlen((string) $state).' / 155'),
                            ]),
                    ]),
            ]);
    }

    private static function estPublie(mixed $statut): bool
    {
        return ($statut instanceof StatutActualite ? $statut : StatutActualite::tryFrom((string) $statut)) === StatutActualite::Publie;
    }
}
