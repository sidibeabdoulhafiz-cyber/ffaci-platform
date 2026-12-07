<?php

namespace App\Filament\Resources\ParcoursModeles;

use App\Filament\Resources\ParcoursModeles\Pages\ManageParcoursModeles;
use App\Models\ParcoursModele;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ParcoursModeleResource extends Resource
{
    protected static ?string $model = ParcoursModele::class;

    protected static ?string $slug = 'parcours-types';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static string|\UnitEnum|null $navigationGroup = 'Événement';

    protected static ?string $navigationLabel = 'Parcours types';

    protected static ?string $modelLabel = 'parcours type';

    protected static ?string $pluralModelLabel = 'Parcours types';

    protected static ?int $navigationSort = 30;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nom')->label('Nom')->required()->maxLength(120),
            TextInput::make('distance')->label('Distance (km)')->numeric()->required(),
            TextInput::make('public_vise')->label('À qui s\'adresse ce parcours')->maxLength(255)->columnSpanFull(),
            Textarea::make('description')->label('Description')->rows(3)->columnSpanFull(),
            Toggle::make('actif')->label('Affiché sur le site hors édition')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->description('Présentés sur le programme quand aucune édition n\'est en cours, et utilisés pour compléter les parcours d\'une édition (public, description).')
            ->reorderable('ordre')
            ->defaultSort('ordre')
            ->columns([
                TextColumn::make('distance')->label('Distance')->suffix(' km'),
                TextColumn::make('nom')->label('Nom'),
                TextColumn::make('public_vise')->label('Public')->placeholder('Non précisé')->wrap(),
                ToggleColumn::make('actif')->label('Affiché'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->paginated(false);
    }

    public static function getPages(): array
    {
        return ['index' => ManageParcoursModeles::route('/')];
    }
}
