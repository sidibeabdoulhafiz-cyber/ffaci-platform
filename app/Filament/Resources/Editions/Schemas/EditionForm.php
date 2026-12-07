<?php

namespace App\Filament\Resources\Editions\Schemas;

use App\Enums\StatutEdition;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EditionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('annee')
                    ->required()
                    ->numeric(),
                TextInput::make('nom')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('theme')
                    ->label('Thème de l\'édition')
                    ->placeholder('Ex: Sécurité-cohésion sociale pour une Côte d\'Ivoire au travail')
                    ->columnSpanFull(),
                TextInput::make('parrain')
                    ->label('Parrain de l\'édition')
                    ->placeholder('Ex: Téné Birahima Ouattara, Vice-Premier Ministre, Ministre de la Défense')
                    ->columnSpanFull(),
                Textarea::make('mot_president')
                    ->label('Le mot du président')
                    ->rows(4)
                    ->columnSpanFull(),
                DatePicker::make('date_debut')
                    ->required(),
                DatePicker::make('date_fin'),
                TextInput::make('lieu'),
                TextInput::make('horaires'),
                Select::make('parcours')
                    ->label('Parcours')
                    ->multiple()
                    ->relationship(
                        name: 'parcours',
                        titleAttribute: 'nom',
                        modifyQueryUsing: fn($query) => $query->where('actif', true)
                    )
                    ->searchable()
                    ->preload()
                    ->columnSpanFull(),
                Repeater::make('activites')
                    ->simple(
                        TextInput::make('activite')->required()
                    )
                    ->columnSpanFull()
                    ->addActionLabel('Ajouter une activité'),
                FileUpload::make('image_couverture')
                    ->label('Image de couverture')
                    ->disk('public')
                    ->image()
                    ->maxSize(10240)
                    ->directory('editions')
                    ->imageEditor()
                    ->columnSpanFull(),
                FileUpload::make('affiche')
                    ->label('Affiche principale de l\'édition')
                    ->disk('public')
                    ->image()
                    ->maxSize(10240)
                    ->directory('editions/affiches')
                    ->imageEditor()
                    ->columnSpanFull(),
                Select::make('statut')
                    ->options(StatutEdition::class)
                    ->required()
                    ->default(StatutEdition::Brouillon),
                Toggle::make('est_courante')
                    ->label('Édition affichée sur le site')
                    ->default(false),
                Section::make('Inscriptions')
                    ->description('Les pages Programme et Inscription restent en ligne même quand les inscriptions sont fermées.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Toggle::make('inscriptions_ouvertes')
                            ->label('Inscriptions ouvertes')
                            ->helperText('Décochez pour fermer les inscriptions immédiatement.')
                            ->default(true),
                        DateTimePicker::make('cloture_inscriptions_at')
                            ->label('Fermeture automatique le')
                            ->helperText('Facultatif. Les inscriptions se ferment seules à cette date.')
                            ->seconds(false),
                        Textarea::make('message_inscriptions_fermees')
                            ->label('Message affiché quand les inscriptions sont fermées')
                            ->placeholder('Ex. : Les inscriptions sont closes, merci pour votre engouement ! Rendez-vous le jour J.')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
