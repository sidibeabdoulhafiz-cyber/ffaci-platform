<?php

namespace App\Filament\Widgets;

use App\Enums\Sexe;
use App\Models\Edition;
use App\Models\MessageContact;
use App\Models\Participant;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InscriptionsOverview extends BaseWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 1;

    /** Live figures: refreshed every 10 seconds. */
    protected ?string $pollingInterval = '10s';

    protected function getStats(): array
    {
        $edition = Edition::courante();
        $nonLus = MessageContact::nonLus()->count();
        $messages = Stat::make('Messages non lus', $nonLus)
            ->description($nonLus ? 'À traiter dans « Messages reçus »' : 'Boîte à jour')
            ->color($nonLus ? 'warning' : 'gray')
            ->url(route('filament.admin.resources.messages.index'));

        if (! $edition) {
            return [
                Stat::make('Édition en cours', 'Aucune')->description('Cochez « édition courante » sur une édition pour suivre ses inscriptions.'),
                $messages,
            ];
        }

        $base = Participant::where('edition_id', $edition->id);
        $total = (clone $base)->count();
        $aujourdhui = (clone $base)->whereDate('created_at', today())->count();
        $hier = (clone $base)->whereDate('created_at', today()->subDay())->count();
        $semaine = (clone $base)->where('created_at', '>=', now()->subDays(7))->count();
        $femmes = (clone $base)->where('sexe', Sexe::Femme)->count();
        $recus = (clone $base)->whereNotNull('recu_envoye_at')->count();

        // Last 14 days, for the small curves.
        $parJour = (clone $base)->where('created_at', '>=', today()->subDays(13))
            ->selectRaw('DATE(created_at) as jour, COUNT(*) as n')->groupBy('jour')->pluck('n', 'jour');
        $courbe = collect(range(13, 0))->map(fn ($d) => (int) ($parJour[today()->subDays($d)->toDateString()] ?? 0))->all();

        return [
            Stat::make('Inscrits '.$edition->annee, number_format($total, 0, ',', ' '))
                ->description($edition->inscriptionsSontOuvertes() ? 'Inscriptions ouvertes' : 'Inscriptions fermées')
                ->descriptionIcon($edition->inscriptionsSontOuvertes() ? 'heroicon-m-lock-open' : 'heroicon-m-lock-closed')
                ->chart($courbe)->color('primary'),
            Stat::make('Aujourd\'hui', $aujourdhui)
                ->description('Hier : '.$hier)
                ->descriptionIcon($aujourdhui >= $hier ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($aujourdhui >= $hier ? 'success' : 'danger'),
            Stat::make('7 derniers jours', $semaine)
                ->description($total ? round($femmes / $total * 100).' % de femmes' : '—'),
            Stat::make('Reçus envoyés', $total ? round($recus / $total * 100).' %' : '—')
                ->description($recus.' sur '.$total)
                ->color($total && $recus < $total ? 'warning' : 'success'),
            $messages,
        ];
    }
}
