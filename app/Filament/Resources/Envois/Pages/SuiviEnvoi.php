<?php

namespace App\Filament\Resources\Envois\Pages;

use App\Filament\Resources\Envois\EnvoiResource;
use App\Models\Envoi;
use App\Models\EnvoiDestinataire;
use App\Services\EnvoiRecus;
use Filament\Actions\Action;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

/**
 * Live follow-up of one campaign. While the page is open it also sends the
 * next messages (a few per tick), so no background worker is needed.
 */
class SuiviEnvoi extends ManageRelatedRecords
{
    protected static string $resource = EnvoiResource::class;

    protected static string $relationship = 'destinataires';

    public function getTitle(): string|Htmlable
    {
        return $this->getRecord()->libelle;
    }

    public function getBreadcrumbs(): array
    {
        return [EnvoiResource::getUrl() => 'Suivi des envois', 'Détail'];
    }

    /** Called every 2 s by the page while messages are waiting. */
    public function avancer(EnvoiRecus $service): void
    {
        /** @var Envoi $envoi */
        $envoi = $this->getRecord();
        if (! $envoi->termine_at) {
            $service->avancer($envoi, 3);
            $envoi->refresh();
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('relancerEchecs')
                ->label('Relancer les échecs')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->visible(fn () => $this->getRecord()->destinataires()->where('statut', EnvoiDestinataire::ECHEC)->exists())
                ->requiresConfirmation()
                ->action(function () {
                    $this->getRecord()->destinataires()->where('statut', EnvoiDestinataire::ECHEC)
                        ->update(['statut' => EnvoiDestinataire::EN_ATTENTE, 'erreur' => null]);
                    $this->getRecord()->update(['termine_at' => null]);
                }),
        ];
    }

    public function getSubheading(): string|Htmlable|null
    {
        /** @var Envoi $envoi */
        $envoi = $this->getRecord();
        $c = $envoi->compteParStatut();
        $pct = $envoi->progression();
        $en = fn (string $s) => $c[$s] ?? 0;
        $attente = $en(EnvoiDestinataire::EN_ATTENTE) + $en(EnvoiDestinataire::EN_COURS);
        $partis = $en(EnvoiDestinataire::ENVOYE);

        $pastille = fn (string $libelle, int $n, string $couleur) => $n
            ? "<span style=\"display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .65rem;border-radius:999px;background:{$couleur}1a;color:{$couleur};font-weight:600;font-size:.8rem\">{$libelle} : {$n}</span>"
            : '';

        $etat = $envoi->termine_at
            ? 'Terminé le '.$envoi->termine_at->format('d/m/Y à H:i')
            : 'Envoi en cours… gardez cette page ouverte pour aller plus vite.';
        $poll = $envoi->termine_at ? '' : '<span wire:poll.2s="avancer"></span>';
        $couleurBarre = $envoi->termine_at ? '#16a34a' : '#7c3aed';

        return new HtmlString(<<<HTML
            {$poll}
            <div style="margin-top:.5rem;width:min(40rem,80vw)">
                <div style="display:flex;justify-content:space-between;font-size:.85rem;margin-bottom:.35rem">
                    <span>{$etat}</span><strong style="margin-left:1rem">{$pct} %</strong>
                </div>
                <div style="height:.75rem;border-radius:999px;background:rgba(127,127,127,.2);overflow:hidden">
                    <div style="height:100%;width:{$pct}%;background:{$couleurBarre};border-radius:999px;transition:width .6s ease"></div>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:.4rem;margin-top:.75rem">
                    {$pastille('En attente', $attente, '#6b7280')}
                    {$pastille('Envoyés', $partis, '#2563eb')}
                    {$pastille('Délivrés', $en(EnvoiDestinataire::DELIVRE), '#16a34a')}
                    {$pastille('Ouverts', $en(EnvoiDestinataire::OUVERT), '#15803d')}
                    {$pastille('Échecs', $en(EnvoiDestinataire::ECHEC), '#dc2626')}
                    {$pastille('Sans canal', $en(EnvoiDestinataire::IMPOSSIBLE), '#d97706')}
                </div>
            </div>
            HTML);
    }

    public function table(Table $table): Table
    {
        return $table
            ->poll(fn () => $this->getRecord()->termine_at ? '15s' : '3s')
            ->defaultSort('id')
            ->columns([
                TextColumn::make('participant.numero_inscription')->label('N°')->searchable(),
                TextColumn::make('participant.nom')->label('Nom')
                    ->formatStateUsing(fn ($state, EnvoiDestinataire $d) => trim(($d->participant?->nom ?? '').' '.($d->participant?->prenom ?? '')))
                    ->searchable(['nom', 'prenom']),
                TextColumn::make('canal')->label('Canal')->badge()
                    ->formatStateUsing(fn (string $state) => EnvoiDestinataire::CANAUX[$state] ?? $state)
                    ->color(fn (string $state) => $state === 'whatsapp' ? 'success' : ($state === 'email' ? 'info' : 'gray')),
                TextColumn::make('adresse')->label('Adresse')->placeholder('—')->toggleable(),
                TextColumn::make('statut')->label('Statut')->badge()
                    ->formatStateUsing(fn (string $state) => EnvoiDestinataire::LIBELLES[$state] ?? $state)
                    ->color(fn (string $state) => EnvoiDestinataire::COULEURS[$state] ?? 'gray'),
                TextColumn::make('erreur')->label('Détail')->placeholder('—')->wrap()->color('danger'),
                TextColumn::make('updated_at')->label('Mis à jour')->since(),
            ])
            ->filters([
                SelectFilter::make('statut')->options(EnvoiDestinataire::LIBELLES),
                SelectFilter::make('canal')->options(EnvoiDestinataire::CANAUX),
            ]);
    }
}
