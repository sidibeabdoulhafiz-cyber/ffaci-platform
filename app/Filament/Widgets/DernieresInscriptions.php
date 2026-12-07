<?php

namespace App\Filament\Widgets;

use App\Models\Edition;
use App\Models\Participant;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/** The latest registrations, live. */
class DernieresInscriptions extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = ['default' => 'full', 'lg' => 1];

    protected static ?string $heading = 'Dernières inscriptions';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Participant::query()
                ->when(Edition::courante(), fn ($q, $e) => $q->where('edition_id', $e->id))
                ->with('parcours')
                ->latest()
                ->limit(8))
            ->poll('10s')
            ->paginated(false)
            ->columns([
                TextColumn::make('nom_complet')->label('Participant')
                    ->state(fn (Participant $r) => $r->prenom.' '.$r->nom)
                    ->description(fn (Participant $r) => $r->numero_inscription),
                TextColumn::make('parcours.nom')->label('Parcours')->badge()->color('gray'),
                IconColumn::make('recu')->label('Reçu')->boolean()
                    ->state(fn (Participant $r) => (bool) $r->recu_envoye_at),
                TextColumn::make('created_at')->label('')->since()->color('gray'),
            ])
            ->recordUrl(fn (Participant $r) => route('filament.admin.resources.participants.view', $r))
            ->emptyStateHeading('Pas encore d\'inscription');
    }
}
