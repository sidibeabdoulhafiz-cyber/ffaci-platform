<?php

namespace App\Filament\Resources\Parcours;

use App\Filament\Resources\Parcours\Pages\CreateParcours;
use App\Filament\Resources\Parcours\Pages\EditParcours;
use App\Filament\Resources\Parcours\Pages\ListParcours;
use App\Filament\Resources\Parcours\Schemas\ParcoursForm;
use App\Filament\Resources\Parcours\Tables\ParcoursTable;
use App\Models\Parcours;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ParcoursResource extends Resource
{
    protected static ?string $model = Parcours::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Événement';

    protected static ?string $navigationLabel = "Parcours";

    protected static ?string $modelLabel = 'parcours';

    protected static ?string $pluralModelLabel = 'parcours';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nom';

    public static function form(Schema $schema): Schema
    {
        return ParcoursForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ParcoursTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListParcours::route('/'),
            'create' => CreateParcours::route('/create'),
            'edit' => EditParcours::route('/{record}/edit'),
        ];
    }
}
