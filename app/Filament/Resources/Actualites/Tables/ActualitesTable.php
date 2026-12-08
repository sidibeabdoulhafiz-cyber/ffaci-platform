<?php

namespace App\Filament\Resources\Actualites\Tables;

use App\Enums\StatutActualite;
use App\Models\Actualite;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActualitesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->width(72)->height(48)->extraImgAttributes(['class' => 'rounded-lg object-cover']),
                TextColumn::make('titre')->label('Titre')->searchable()->wrap()->weight('semibold')
                    ->description(fn (Actualite $record) => $record->auteur?->name),
                TextColumn::make('statut')->label('Statut')->badge()
                    ->state(fn (Actualite $record) => $record->statut === StatutActualite::Publie && $record->published_at?->isFuture() ? 'Programmé' : $record->statut->getLabel())
                    ->color(fn (string $state) => match ($state) { 'Publié' => 'success', 'Programmé' => 'warning', default => 'gray' }),
                ToggleColumn::make('a_la_une')->label('À la une'),
                ToggleColumn::make('dans_carrousel')->label('Carrousel'),
                TextColumn::make('published_at')->label('Publiée le')->dateTime('d/m/Y H:i')->sortable()->placeholder('—'),
                TextColumn::make('vues')->label('Lectures')->numeric()->sortable()->toggleable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                SelectFilter::make('statut')->label('Statut')->options(StatutActualite::class),
            ])
            ->recordActions([
                Action::make('voir')->label('Voir')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')
                    ->url(fn (Actualite $record) => route('actualites.show', $record->slug), shouldOpenInNewTab: true)
                    ->visible(fn (Actualite $record) => $record->statut === StatutActualite::Publie),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
