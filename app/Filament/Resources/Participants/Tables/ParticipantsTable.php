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
use App\Jobs\EnvoyerRecuInscription;
use App\Models\Edition;
use App\Models\Participant;
use App\Support\ExportParticipants;
use Filament\Actions\BulkAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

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
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                IconColumn::make('recu_envoye_at')->label('Reçu')
                    ->state(fn (Participant $r) => (bool) $r->recu_envoye_at)
                    ->boolean()
                    ->tooltip(fn (Participant $r) => $r->recu_envoye_at ? 'Envoyé le '.$r->recu_envoye_at->format('d/m/Y H:i') : 'Pas encore envoyé'),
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
                TernaryFilter::make('recu')->label('Reçu envoyé')
                    ->queries(
                        true: fn (Builder $q) => $q->whereNotNull('recu_envoye_at'),
                        false: fn (Builder $q) => $q->whereNull('recu_envoye_at'),
                    ),
            ])
            ->recordActions([
                Action::make('recu')
                    ->label('Envoyer le reçu')
                    ->icon('heroicon-o-envelope')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->modalHeading(fn (Participant $r) => 'Envoyer le message de bienvenue à '.$r->prenom.' '.$r->nom)
                    ->modalDescription(fn (Participant $r) => $r->email
                        ? 'Le reçu part par e-mail à '.$r->email.' (et par WhatsApp si le compte WhatsApp Business est connecté).'
                        : 'Pas d\'e-mail : utilisez le bouton « Bienvenue WhatsApp » pour l\'envoyer depuis votre téléphone.')
                    ->modalSubmitActionLabel('Envoyer')
                    ->action(function (Participant $record) {
                        EnvoyerRecuInscription::dispatchSync($record);
                        $record->refresh();
                        $record->recu_envoye_at?->isToday()
                            ? Notification::make()->title('Reçu envoyé')->success()->send()
                            : Notification::make()->title('Rien n\'a été envoyé')->body('Ce participant n\'a pas d\'e-mail. Utilisez « Bienvenue WhatsApp ».')->warning()->send();
                    }),
                Action::make('whatsapp')
                    ->label('Bienvenue WhatsApp')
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
                self::actionExporter(),
                Action::make('recusEdition')
                    ->label('Envoyer les reçus')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('gray')
                    ->modalHeading('Envoyer le message de bienvenue avec le reçu')
                    ->modalDescription('Envoi par e-mail (et WhatsApp si le compte Business est connecté). Les envois partent progressivement en arrière-plan.')
                    ->schema([
                        Select::make('edition_id')->label('Édition')
                            ->options(Edition::orderByDesc('annee')->pluck('nom', 'id'))
                            ->default(fn () => Edition::courante()?->id)->required(),
                        Radio::make('cible')->label('À qui')
                            ->options([
                                'restants' => 'Seulement ceux qui ne l\'ont pas encore reçu',
                                'tous' => 'Tous les inscrits de l\'édition',
                            ])->default('restants')->required(),
                    ])
                    ->modalSubmitActionLabel('Lancer l\'envoi')
                    ->action(function (array $data) {
                        $n = 0;
                        Participant::where('edition_id', $data['edition_id'])
                            ->when($data['cible'] === 'restants', fn ($q) => $q->whereNull('recu_envoye_at'))
                            ->each(function (Participant $p) use (&$n) {
                                EnvoyerRecuInscription::dispatch($p);
                                $n++;
                            });
                        Notification::make()->title($n.' envoi(s) programmé(s)')->body('Ceux qui n\'ont pas d\'e-mail ne recevront le reçu que par WhatsApp Business, une fois connecté.')->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('recus')
                        ->label('Envoyer le reçu')
                        ->icon('heroicon-o-envelope')
                        ->requiresConfirmation()
                        ->modalHeading('Envoyer le message de bienvenue aux participants sélectionnés')
                        ->action(function (Collection $records) {
                            $records->each(fn (Participant $p) => EnvoyerRecuInscription::dispatch($p));
                            Notification::make()->title($records->count().' envoi(s) programmé(s)')->success()->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('exporterSelection')
                        ->label('Exporter la sélection')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->schema(self::champsExport(false))
                        ->action(fn (Collection $records, array $data) => ExportParticipants::telecharger(
                            Participant::whereKey($records->modelKeys()),
                            $data['modele'] === 'perso' ? $data['colonnes'] : ExportParticipants::colonnesDuModele($data['modele']),
                            $data['format'],
                            'participants-selection-'.now()->format('Y-m-d'),
                        )),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /** Export window fields: edition, ready-made column set or custom columns, format. */
    private static function champsExport(bool $avecEdition = true): array
    {
        $modeles = array_map(fn ($m) => $m[0], ExportParticipants::MODELES) + ['perso' => 'Je choisis les colonnes'];

        return array_values(array_filter([
            $avecEdition ? Select::make('edition_id')->label('Édition')
                ->options(Edition::orderByDesc('annee')->pluck('nom', 'id'))
                ->placeholder('Toutes les éditions')
                ->default(fn () => Edition::courante()?->id) : null,
            Radio::make('modele')->label('Contenu')->options($modeles)->default('complet')->required()->live(),
            CheckboxList::make('colonnes')->label('Colonnes')
                ->options(array_map(fn ($c) => $c[0], ExportParticipants::colonnes()))
                ->default(['nom', 'prenom', 'whatsapp'])
                ->columns(2)->bulkToggleable()
                ->visible(fn (Get $get) => $get('modele') === 'perso')
                ->required(fn (Get $get) => $get('modele') === 'perso'),
            Radio::make('format')->label('Format')
                ->options(['xlsx' => 'Excel (.xlsx)', 'csv' => 'CSV'])->default('xlsx')->inline()->required(),
        ]));
    }

    private static function actionExporter(): Action
    {
        return Action::make('exporter')
            ->label('Exporter')
            ->icon('heroicon-o-arrow-down-tray')
            ->modalHeading('Exporter les participants')
            ->modalSubmitActionLabel('Télécharger')
            ->schema(self::champsExport())
            ->action(function (array $data) {
                $edition = filled($data['edition_id'] ?? null) ? Edition::find($data['edition_id']) : null;

                return ExportParticipants::telecharger(
                    Participant::query()->when($edition, fn ($q) => $q->where('edition_id', $edition->id)),
                    $data['modele'] === 'perso' ? $data['colonnes'] : ExportParticipants::colonnesDuModele($data['modele']),
                    $data['format'],
                    'participants-'.($edition?->annee ?? 'toutes-editions').'-'.$data['modele'],
                );
            });
    }
}
