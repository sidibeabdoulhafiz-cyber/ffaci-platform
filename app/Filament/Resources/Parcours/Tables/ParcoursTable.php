<?php

namespace App\Filament\Resources\Parcours\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ParcoursTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('edition.nom')
                    ->label('Édition')
                    ->searchable()
                    ->sortable()
                    ->default('—'),
                TextColumn::make('nom')
                    ->searchable(),
                TextColumn::make('distance')
                    ->label('Distance (Km)')
                    ->searchable(),
                IconColumn::make('actif')
                    ->boolean(),
                TextColumn::make('ordre')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('participants_count')
                    ->counts('participants')
                    ->label('Inscrits'),
            ])
            ->defaultSort('ordre')
            ->filters([
                SelectFilter::make('edition_id')
                    ->label('Édition')
                    ->relationship('edition', 'nom'),
                TernaryFilter::make('actif'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->disabled(fn ($record) => $record->participants()->exists())
                    ->tooltip(fn ($record) => $record->participants()->exists()
                        ? 'Des participants sont inscrits sur ce parcours. Désactivez-le plutôt.'
                        : null
                    ),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}