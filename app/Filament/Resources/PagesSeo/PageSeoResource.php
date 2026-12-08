<?php

namespace App\Filament\Resources\PagesSeo;

use App\Filament\Resources\PagesSeo\Pages\EditPageSeo;
use App\Filament\Resources\PagesSeo\Pages\ListPagesSeo;
use App\Models\PageSeo;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PageSeoResource extends Resource
{
    protected static ?string $model = PageSeo::class;

    protected static ?string $slug = 'referencement';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMagnifyingGlass;

    protected static string|\UnitEnum|null $navigationGroup = 'Configuration';

    protected static ?string $navigationLabel = 'Référencement des pages';

    protected static ?string $modelLabel = 'page';

    protected static ?string $pluralModelLabel = 'Référencement des pages';

    protected static ?string $recordTitleAttribute = 'nom';

    protected static ?int $navigationSort = 90;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('titre')
                ->label('Titre affiché dans Google')
                ->helperText('Laissez vide pour garder le titre par défaut. Idéalement 50 à 60 caractères.')
                ->maxLength(70)
                ->columnSpanFull(),
            Textarea::make('description')
                ->label('Résumé affiché sous le titre dans Google')
                ->helperText('Une ou deux phrases qui donnent envie de cliquer. Idéalement 120 à 155 caractères. Laissez vide pour garder le résumé écrit automatiquement (affiché en gris).')
                ->placeholder(fn (?PageSeo $record) => \App\Support\Seo::DESCRIPTIONS[$record?->cle] ?? ($record?->cle === 'accueil' ? 'Écrit automatiquement à partir de l’édition : nom, date, lieu et parcours.' : ($record?->cle === 'programme' ? 'Écrit automatiquement à partir de l’édition : date, lieu et parcours.' : null)))
                ->maxLength(320)
                ->rows(3)
                ->columnSpanFull(),
            FileUpload::make('image')
                ->label('Image de partage (réseaux sociaux, messageries)')
                ->helperText('Format paysage conseillé : 1200 × 630 pixels. Vide : l\'image de couverture du site est utilisée.')
                ->image()->imageEditor()->imageEditorAspectRatios(['1.91:1', null])
                ->disk('public')
                ->directory('seo')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nom')->label('Page'),
                TextColumn::make('titre')->label('Titre')->placeholder('Par défaut')->limit(50),
                TextColumn::make('description')->label('Résumé')
                    ->state(fn (PageSeo $record) => filled($record->description) ? 'Personnalisé' : 'Automatique')
                    ->badge()->color(fn (string $state) => $state === 'Personnalisé' ? 'success' : 'gray'),
            ])
            ->paginated(false)
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPagesSeo::route('/'),
            'edit' => EditPageSeo::route('/{record}/edit'),
        ];
    }
}
