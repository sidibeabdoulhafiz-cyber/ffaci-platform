<?php

namespace App\Filament\Resources\Galeries;

use App\Filament\Resources\Galeries\Pages\CreateGalerie;
use App\Filament\Resources\Galeries\Pages\EditGalerie;
use App\Filament\Resources\Galeries\Pages\ListGaleries;
use App\Filament\Resources\Galeries\RelationManagers\PhotosRelationManager;
use App\Filament\Resources\Galeries\Schemas\GalerieForm;
use App\Filament\Resources\Galeries\Tables\GaleriesTable;
use App\Models\Galerie;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GalerieResource extends Resource
{
    protected static ?string $model = Galerie::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Contenu du site';

    protected static ?string $navigationLabel = "Galeries photos";

    protected static ?string $modelLabel = 'album';

    protected static ?string $pluralModelLabel = 'albums';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nom';

    public static function form(Schema $schema): Schema
    {
        return GalerieForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GaleriesTable::configure($table);
    }


    public static function getRelations(): array
{
    return [
        PhotosRelationManager::class,
    ];
}
    public static function getPages(): array
    {
        return [
            'index' => ListGaleries::route('/'),
            'create' => CreateGalerie::route('/create'),
            'edit' => EditGalerie::route('/{record}/edit'),
        ];
    }
}
