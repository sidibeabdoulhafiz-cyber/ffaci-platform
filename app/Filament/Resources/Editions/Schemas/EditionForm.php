<?php

namespace App\Filament\Resources\Editions\Schemas;

use App\Enums\StatutEdition;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class EditionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('L’édition')
                    ->description('L’adresse des pages de l’édition est créée automatiquement à partir du nom.')
                    ->columns(['default' => 1, 'md' => 3])
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('nom')->label('Nom de l’édition')
                            ->required()->maxLength(150)
                            ->placeholder('Ex. : 6e édition des Foulées des Forces Armées de Côte d’Ivoire')
                            ->columnSpan(['md' => 2]),
                        TextInput::make('annee')->label('Année')
                            ->required()->numeric()->minValue(2022)->maxValue(now()->year + 5)
                            ->default(now()->year)
                            ->helperText('Remplie seule à partir de la date de la course.'),
                        TextInput::make('theme')->label('Thème')
                            ->placeholder('Ex. : Sécurité et cohésion sociale pour une Côte d’Ivoire au travail')
                            ->columnSpanFull(),
                        TextInput::make('parrain')->label('Parrain')
                            ->placeholder('Nom et fonction')
                            ->columnSpanFull(),
                        Textarea::make('mot_president')->label('Mot du président')
                            ->rows(4)->columnSpanFull(),
                    ]),

                Section::make('Date et lieu')
                    ->columns(['default' => 1, 'md' => 2])
                    ->columnSpanFull()
                    ->schema([
                        DatePicker::make('date_debut')->label('Jour de la course')
                            ->required()->native(false)->displayFormat('d/m/Y')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, Set $set) {
                                if ($state) {
                                    $set('annee', (int) substr((string) $state, 0, 4));
                                }
                            }),
                        DatePicker::make('date_fin')->label('Dernier jour (si plusieurs jours)')
                            ->native(false)->displayFormat('d/m/Y')
                            ->minDate(fn (Get $get) => $get('date_debut'))
                            ->helperText('Laissez vide pour un événement d’une journée.'),
                        TextInput::make('lieu')->label('Lieu')->placeholder('Ex. : Abidjan, Plateau'),
                        TextInput::make('horaires')->label('Horaires')->placeholder('Ex. : Départ à 6 h 30'),
                        Select::make('parcours')->label('Parcours')
                            ->multiple()
                            ->relationship(name: 'parcours', titleAttribute: 'nom', modifyQueryUsing: fn ($query) => $query->where('actif', true))
                            ->searchable()->preload()
                            ->columnSpanFull(),
                        Repeater::make('activites')->label('Programme de la journée')
                            ->simple(TextInput::make('activite')->required()->placeholder('Ex. : 6 h 30, départ du 15 km'))
                            ->addActionLabel('Ajouter une activité')
                            ->reorderable()->defaultItems(0)
                            ->columnSpanFull(),
                    ]),

                Section::make('Visuels')
                    ->description('Cliquez sur le crayon d’une image pour la recadrer ou la faire pivoter.')
                    ->columns(['default' => 1, 'md' => 2])
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image_couverture')->label('Image de couverture (en largeur)')
                            ->disk('public')->directory('editions')
                            ->image()->maxSize(10240)
                            ->imageEditor()->imageEditorAspectRatios(['16:9', '4:3', null])
                            ->imageResizeMode('contain')->imageResizeTargetWidth('2000')->imageResizeUpscale(false),
                        FileUpload::make('affiche')->label('Affiche officielle')
                            ->disk('public')->directory('editions/affiches')
                            ->image()->maxSize(10240)
                            ->imageEditor()->imageEditorAspectRatios([null, '3:4', '1:1']),
                    ]),

                Section::make('Publication et inscriptions')
                    ->columns(['default' => 1, 'md' => 2])
                    ->columnSpanFull()
                    ->schema([
                        ToggleButtons::make('statut')->label('Statut')
                            ->options(StatutEdition::class)->inline()
                            ->required()->default(StatutEdition::Brouillon),
                        Toggle::make('est_courante')->label('Édition affichée sur le site')
                            ->helperText('Une seule à la fois : cocher ici retire l’édition affichée jusque-là.')
                            ->inline(false)->live(),
                        Toggle::make('inscriptions_ouvertes')->label('Inscriptions ouvertes')
                            ->helperText('Décochez pour fermer les inscriptions immédiatement.')
                            ->default(true)->inline(false)->live()
                            ->visible(fn (Get $get) => (bool) $get('est_courante')),
                        DateTimePicker::make('cloture_inscriptions_at')->label('Fermeture automatique le')
                            ->helperText('Facultatif. Les inscriptions se ferment seules à cette date.')
                            ->native(false)->seconds(false)->displayFormat('d/m/Y H:i')
                            ->maxDate(fn (Get $get) => $get('date_debut') ? $get('date_debut').' 23:59' : null)
                            ->visible(fn (Get $get) => $get('est_courante') && $get('inscriptions_ouvertes')),
                        Textarea::make('message_inscriptions_fermees')->label('Message quand les inscriptions sont fermées')
                            ->placeholder('Ex. : Les inscriptions sont closes, merci pour votre engouement ! Rendez-vous le jour J.')
                            ->rows(3)->columnSpanFull()
                            ->visible(fn (Get $get) => (bool) $get('est_courante')),
                    ]),
            ]);
    }
}
