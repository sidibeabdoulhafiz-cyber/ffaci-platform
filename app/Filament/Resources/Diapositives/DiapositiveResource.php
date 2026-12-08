<?php

namespace App\Filament\Resources\Diapositives;

use App\Filament\Resources\Diapositives\Pages\ManageDiapositives;
use App\Models\Diapositive;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class DiapositiveResource extends Resource
{
    protected static ?string $model = Diapositive::class;

    protected static ?string $slug = 'carrousel';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|\UnitEnum|null $navigationGroup = 'Contenu du site';

    protected static ?string $navigationLabel = "Carrousel d'accueil";

    protected static ?string $modelLabel = 'diapositive';

    protected static ?string $pluralModelLabel = "Carrousel d'accueil";

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('image')
                ->label('Image')
                ->helperText('Format paysage conseillé (1920 × 1080). Le texte s\'affiche par-dessus, en bas.')
                ->image()->imageEditor()->imageEditorAspectRatios(['16:9', '4:3', null])->maxSize(10240)
                ->disk('public')->directory('carrousel')
                ->required()->columnSpanFull(),
            TextInput::make('titre')->label('Titre')->maxLength(120),
            TextInput::make('sous_titre')->label('Sous-titre')->maxLength(300),
            TextInput::make('bouton_libelle')->label('Texte du bouton')->maxLength(40)
                ->helperText('Laissez vide pour ne pas afficher de bouton.'),
            TextInput::make('bouton_lien')->label('Lien du bouton')
                ->placeholder('/inscription ou https://…')->maxLength(255),
            Select::make('affichage')->label('Quand l\'afficher')
                ->options(Diapositive::AFFICHAGES)->default('toujours')->required(),
            Toggle::make('actif')->label('Visible sur le site')->default(true)->inline(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->description('La première diapositive est toujours le bandeau principal (édition en cours ou présentation du COFFACI). Celles-ci défilent ensuite. Glissez-déposez pour changer l\'ordre.')
            ->reorderable('ordre')
            ->defaultSort('ordre')
            ->columns([
                ImageColumn::make('image')->label('Image')->disk('public')->imageHeight(56),
                TextColumn::make('titre')->label('Titre')->placeholder('Sans titre')->wrap(),
                TextColumn::make('affichage')->label('Affichage')->badge()
                    ->formatStateUsing(fn (string $state) => Diapositive::AFFICHAGES[$state] ?? $state),
                ToggleColumn::make('actif')->label('Visible'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->emptyStateHeading('Aucune diapositive')
            ->emptyStateDescription('Ajoutez des photos des éditions passées pour animer la page d\'accueil.');
    }

    public static function getPages(): array
    {
        return ['index' => ManageDiapositives::route('/')];
    }
}
