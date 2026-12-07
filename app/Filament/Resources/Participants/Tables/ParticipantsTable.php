<?php

namespace App\Filament\Resources\Participants\Tables;

use App\Enums\Sexe;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use App\Services\WhatsAppService;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use App\Filament\Exports\ParticipantExporter;
use Filament\Actions\ExportAction;
use Filament\Actions\ExportBulkAction;

class ParticipantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('numero_inscription')
                    ->copyable()
                    ->searchable(),
                TextColumn::make('edition.nom')
                    ->label('Édition')
                    ->searchable(),
                TextColumn::make('nom')
                    ->searchable(),
                TextColumn::make('prenom')
                    ->searchable(),
                TextColumn::make('parcours.nom')
                    ->label('Parcours')
                    ->searchable(),
                TextColumn::make('pays.nom')
                    ->label('Pays')
                    ->searchable(),
                TextColumn::make('whatsapp')
                    ->searchable(),
                TextColumn::make('sexe')
                    ->badge(),
                TextColumn::make('date_naissance')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('numero_cni')
                    ->label('N° CNI')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Inscrit le')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('edition_id')
                    ->label('Édition')
                    ->relationship('edition', 'nom'),
                SelectFilter::make('parcours_id')
                    ->label('Parcours')
                    ->relationship('parcours', 'nom'),
                SelectFilter::make('sexe')
                    ->options(Sexe::class),
                TernaryFilter::make('accepte_communications')
                    ->label('Accepte les annonces'),
            ])
            ->recordActions([
                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->url(fn ($record) => ($numero = WhatsAppService::numeroParticipant($record))
                        ? 'https://wa.me/'.$numero.'?text='.rawurlencode(
                            'Bonjour '.$record->prenom.', votre inscription aux Foulées des Forces Armées de Côte d\'Ivoire est confirmée. '
                            .'N° '.$record->numero_inscription.'. Votre reçu : '.$record->urlRecu())
                        : null)
                    ->openUrlInNewTab(),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->headerActions([
                ExportAction::make()
                    ->exporter(ParticipantExporter::class)
                    ->label('Exporter en Excel'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ExportBulkAction::make()
                        ->exporter(ParticipantExporter::class),
                ]),

            ]);
    }
}
