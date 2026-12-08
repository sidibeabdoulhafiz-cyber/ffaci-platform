<?php

namespace App\Filament\Resources\Envois;

use App\Filament\Resources\Envois\Pages\ListeEnvois;
use App\Filament\Resources\Envois\Pages\SuiviEnvoi;
use App\Models\Envoi;
use App\Models\EnvoiDestinataire;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/** Follow-up of every sending campaign: progress and status of each message. */
class EnvoiResource extends Resource
{
    protected static ?string $model = Envoi::class;

    protected static ?string $slug = 'envois';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaperAirplane;

    protected static string|\UnitEnum|null $navigationGroup = 'Communication';

    protected static ?string $navigationLabel = 'Suivi des envois';

    protected static ?string $modelLabel = 'envoi';

    protected static ?string $pluralModelLabel = 'Suivi des envois';

    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordUrl(fn (Envoi $e) => static::getUrl('suivi', ['record' => $e]))
            ->columns([
                TextColumn::make('created_at')->label('Lancé le')->dateTime('d/m/Y H:i'),
                TextColumn::make('libelle')->label('Envoi')->wrap(),
                TextColumn::make('total')->label('Participants'),
                TextColumn::make('progression')->label('Avancement')
                    ->state(fn (Envoi $e) => $e->progression().' %')
                    ->badge()->color(fn (Envoi $e) => $e->termine_at ? 'success' : 'info'),
                TextColumn::make('bilan')->label('Résultat')
                    ->state(function (Envoi $e) {
                        $c = $e->compteParStatut();
                        $ok = ($c[EnvoiDestinataire::ENVOYE] ?? 0) + ($c[EnvoiDestinataire::DELIVRE] ?? 0) + ($c[EnvoiDestinataire::OUVERT] ?? 0);

                        return $ok.' partis · '.($c[EnvoiDestinataire::ECHEC] ?? 0).' échecs · '.($c[EnvoiDestinataire::IMPOSSIBLE] ?? 0).' sans canal';
                    }),
                TextColumn::make('auteur.name')->label('Par')->placeholder('—'),
            ])
            ->recordActions([
                Action::make('suivre')->label('Suivre')->icon('heroicon-o-chart-bar')
                    ->url(fn (Envoi $e) => static::getUrl('suivi', ['record' => $e])),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListeEnvois::route('/'),
            'suivi' => SuiviEnvoi::route('/{record}'),
        ];
    }
}
