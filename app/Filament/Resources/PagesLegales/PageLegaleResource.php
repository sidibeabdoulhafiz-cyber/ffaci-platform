<?php

namespace App\Filament\Resources\PagesLegales;

use App\Filament\Resources\PagesLegales\Pages\EditPageLegale;
use App\Filament\Resources\PagesLegales\Pages\ListPagesLegales;
use App\Models\PageLegale;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PageLegaleResource extends Resource
{
    protected static ?string $model = PageLegale::class;

    protected static ?string $slug = 'pages-legales';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static string|\UnitEnum|null $navigationGroup = 'Configuration';

    protected static ?string $navigationLabel = 'Pages légales';

    protected static ?string $modelLabel = 'page légale';

    protected static ?string $pluralModelLabel = 'Pages légales';

    protected static ?int $navigationSort = 95;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('titre')->label('Titre')->required()->columnSpanFull(),
            RichEditor::make('contenu')
                ->label('Texte de la page')
                ->helperText('Laissez vide pour afficher le texte proposé par défaut (visible sur le site). Pour le modifier, copiez-le depuis le site, collez-le ici et adaptez-le.')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('titre')->label('Page'),
                TextColumn::make('contenu')->label('Texte')
                    ->state(fn (PageLegale $r) => filled($r->contenu) ? 'Personnalisé' : 'Texte par défaut')
                    ->badge()
                    ->color(fn (string $state) => $state === 'Personnalisé' ? 'success' : 'gray'),
                TextColumn::make('updated_at')->label('Modifiée le')->dateTime('d/m/Y'),
            ])
            ->paginated(false)
            ->recordActions([
                Action::make('voir')->label('Voir')->icon('heroicon-o-eye')
                    ->url(fn (PageLegale $r) => route('legal', $r->cle))->openUrlInNewTab(),
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPagesLegales::route('/'),
            'edit' => EditPageLegale::route('/{record}/edit'),
        ];
    }
}
