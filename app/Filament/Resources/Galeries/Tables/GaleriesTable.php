<?php

namespace App\Filament\Resources\Galeries\Tables;

use App\Models\Galerie;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class GaleriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('apercu')->label('')->disk('public')->imageHeight(56)->square()
                    ->state(fn (Galerie $r) => $r->imageCouverture()),
                TextColumn::make('nom')->label('Album')->searchable()->weight('bold')
                    ->description(fn (Galerie $r) => $r->edition?->nom ? 'Édition '.$r->edition->annee : null),
                TextColumn::make('photos_count')->counts('photos')->label('Photos')->badge(),
                ToggleColumn::make('publie')->label('En ligne'),
            ])
            ->recordUrl(fn (Galerie $r) => route('filament.admin.resources.galeries.edit', $r))
            ->recordActions([
                Action::make('voir')->label('Voir')->icon('heroicon-o-eye')->color('gray')
                    ->url(fn (Galerie $r) => route('galerie.show', $r))->openUrlInNewTab()
                    ->visible(fn (Galerie $r) => $r->publie),
                EditAction::make()->label('Gérer les photos'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ])
            ->emptyStateHeading('Aucun album')
            ->emptyStateDescription('Créez un album, puis glissez-y vos photos.');
    }
}
