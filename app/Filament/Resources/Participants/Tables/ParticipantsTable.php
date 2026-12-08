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
use App\Filament\Resources\Envois\EnvoiResource;
use App\Mail\RecuInscriptionMail;
use App\Models\EnvoiDestinataire;
use App\Services\EnvoiRecus;
use Filament\Schemas\Components\Html;
use Illuminate\Support\HtmlString;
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
                        $depuis = now()->subSecond();
                        app(EnvoiRecus::class)->envoyerMaintenant($record);
                        $lignes = EnvoiDestinataire::where('participant_id', $record->id)->where('created_at', '>=', $depuis)->get();
                        $partis = $lignes->where('statut', EnvoiDestinataire::ENVOYE);

                        $partis->isNotEmpty()
                            ? Notification::make()->title('Reçu envoyé')->body('Par '.$partis->map(fn ($l) => EnvoiDestinataire::CANAUX[$l->canal])->join(' et ').'.')->success()->send()
                            : Notification::make()->title('Rien n\'a été envoyé')->body($lignes->pluck('erreur')->filter()->first() ?? 'Aucun canal disponible. Utilisez « Bienvenue WhatsApp ».')->warning()->send();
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
                    ->modalDescription('Vérifiez le message et les canaux, puis lancez : vous suivrez chaque envoi en direct.')
                    ->modalWidth('4xl')
                    ->schema([
                        Select::make('edition_id')->label('Édition')
                            ->options(Edition::orderByDesc('annee')->pluck('nom', 'id'))
                            ->default(fn () => Edition::courante()?->id)->required()->live(),
                        Radio::make('cible')->label('À qui')
                            ->options([
                                'restants' => 'Seulement ceux qui ne l\'ont pas encore reçu',
                                'tous' => 'Tous les inscrits de l\'édition',
                            ])->default('restants')->required()->live(),
                        Html::make(fn (Get $get) => self::apercuEnvoi(self::cibleRecus($get('edition_id'), $get('cible')))),
                    ])
                    ->modalSubmitActionLabel('Lancer l\'envoi')
                    ->action(function (array $data, Action $action) {
                        if (! EnvoiRecus::emailConfigure() && ! app(EnvoiRecus::class)->whatsappConfigure()) {
                            Notification::make()->title('Envoi impossible')->body('Ni l\'e-mail ni WhatsApp ne sont configurés : aucun message ne partirait.')->danger()->send();
                            $action->halt();
                        }
                        $edition = Edition::find($data['edition_id']);
                        $envoi = app(EnvoiRecus::class)->creer(
                            'Reçus — '.($edition?->nom ? $edition->nom.' édition' : 'édition').($data['cible'] === 'tous' ? ' (tous)' : ' (non encore reçus)'),
                            self::cibleRecus($data['edition_id'], $data['cible']),
                            $edition?->id,
                        );

                        return redirect(EnvoiResource::getUrl('suivi', ['record' => $envoi]));
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('recus')
                        ->label('Envoyer le reçu')
                        ->icon('heroicon-o-envelope')
                        ->modalHeading('Envoyer le message de bienvenue aux participants sélectionnés')
                        ->modalWidth('4xl')
                        ->schema(fn (Collection $records) => [
                            Html::make(fn () => self::apercuEnvoi(Participant::whereKey($records->modelKeys()))),
                        ])
                        ->modalSubmitActionLabel('Lancer l\'envoi')
                        ->action(function (Collection $records) {
                            $envoi = app(EnvoiRecus::class)->creer(
                                'Reçus — sélection de '.$records->count().' participant(s)',
                                Participant::whereKey($records->modelKeys()),
                            );

                            return redirect(EnvoiResource::getUrl('suivi', ['record' => $envoi]));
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

    private static function cibleRecus(mixed $editionId, ?string $cible): Builder
    {
        return Participant::query()
            ->where('edition_id', $editionId ?: 0)
            ->when($cible !== 'tous', fn ($q) => $q->whereNull('recu_envoye_at'));
    }

    /** Who receives what, on which channel, and the exact e-mail they will get. */
    private static function apercuEnvoi(Builder $participants): HtmlString
    {
        $service = app(EnvoiRecus::class);
        $r = $service->repartition($participants);
        $emailOk = EnvoiRecus::emailConfigure();
        $waOk = $service->whatsappConfigure();

        $carte = fn (string $titre, string $valeur, string $note, string $couleur) => '<div style="flex:1;min-width:9rem;padding:.75rem 1rem;border-radius:.75rem;border:1px solid rgba(127,127,127,.25)">'
            .'<div style="font-size:.75rem;opacity:.7">'.e($titre).'</div>'
            .'<div style="font-size:1.5rem;font-weight:700;color:'.$couleur.'">'.e($valeur).'</div>'
            .'<div style="font-size:.75rem;opacity:.7">'.e($note).'</div></div>';

        $html = '<div style="display:flex;flex-wrap:wrap;gap:.6rem">'
            .$carte('Participants visés', (string) $r['total'], 'selon votre choix', 'inherit')
            .$carte('Par e-mail', (string) $r['email'], $emailOk ? 'avec le reçu PDF joint' : 'e-mail non configuré', $emailOk ? '#2563eb' : '#dc2626')
            .$carte('Par WhatsApp', $waOk ? (string) $r['whatsapp'] : '—', $waOk ? 'message WhatsApp Business' : 'WhatsApp Business non connecté', $waOk ? '#16a34a' : '#6b7280')
            .$carte('Sans canal', (string) $r['aucun'], 'ne recevront rien', $r['aucun'] ? '#d97706' : 'inherit')
            .'</div>';

        if (! $emailOk) {
            $html .= '<div style="margin-top:.75rem;padding:.75rem 1rem;border-radius:.75rem;background:#dc26261a;color:#dc2626;font-size:.85rem">'
                .'L\'envoi d\'e-mails n\'est pas encore configuré sur le site : les e-mails seraient marqués « Échec ». Configurez-le avant de lancer.</div>';
        }

        $exemple = (clone $participants)->with(['edition', 'parcours'])->first();
        if ($exemple) {
            $rendu = (new RecuInscriptionMail($exemple))->render();
            $html .= '<div style="margin-top:1rem;font-size:.85rem;font-weight:600">Aperçu de l\'e-mail (exemple : '.e($exemple->prenom).')</div>'
                .'<div style="font-size:.8rem;opacity:.7;margin-bottom:.4rem">Objet : '.e((new RecuInscriptionMail($exemple))->envelope()->subject).' · reçu PDF en pièce jointe</div>'
                .'<iframe srcdoc="'.e($rendu).'" style="width:100%;height:460px;border:1px solid rgba(127,127,127,.25);border-radius:.75rem;background:#fff"></iframe>';
        } else {
            $html .= '<div style="margin-top:1rem;font-size:.85rem;opacity:.7">Aucun participant ne correspond : rien à envoyer.</div>';
        }

        return new HtmlString($html);
    }
}
