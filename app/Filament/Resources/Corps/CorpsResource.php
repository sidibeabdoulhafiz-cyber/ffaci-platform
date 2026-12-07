<?php

namespace App\Filament\Resources\Corps;

use App\Filament\Resources\Corps\Pages\CreateCorps;
use App\Filament\Resources\Corps\Pages\EditCorps;
use App\Filament\Resources\Corps\Pages\ListCorps;
use App\Filament\Resources\Corps\Schemas\CorpsForm;
use App\Filament\Resources\Corps\Tables\CorpsTable;
use App\Models\Corps;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CorpsResource extends Resource
{
    protected static ?string $model = Corps::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Configuration';

    protected static ?string $navigationLabel = 'Corps';

    protected static ?string $modelLabel = 'corps';

    protected static ?string $pluralModelLabel = 'corps';

    protected static ?int $navigationSort = 120;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nom';

    public static function form(Schema $schema): Schema
    {
        return CorpsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CorpsTable::configure($table);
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
            'index' => ListCorps::route('/'),
            'create' => CreateCorps::route('/create'),
            'edit' => EditCorps::route('/{record}/edit'),
        ];
    }
}
