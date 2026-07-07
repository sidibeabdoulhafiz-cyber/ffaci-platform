<?php

namespace App\Filament\Resources\Partenaires\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PartenairesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('edition.nom')
                    ->searchable(),
                TextColumn::make('nom')
                    ->searchable(),
                ImageColumn::make('logo'),
                TextColumn::make('site_web')
                    ->searchable(),
                TextColumn::make('type')
                    ->searchable(),
                TextColumn::make('ordre_affichage')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('actif')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('ordre_affichage')
            ->filters([
                 SelectFilter::make('edition_id')->relationship('edition', 'nom')
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
