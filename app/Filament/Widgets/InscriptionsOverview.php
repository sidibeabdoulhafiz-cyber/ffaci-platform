<?php

namespace App\Filament\Widgets;

use App\Enums\Sexe;
use App\Models\Edition;
use App\Models\Participant;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InscriptionsOverview extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $edition = Edition::where('est_courante', true)->first();

        if (! $edition) {
            return [
                Stat::make('Édition courante', 'Aucune')
                    ->description('Marque une édition comme "courante" pour voir les stats'),
            ];
        }

        $participants = Participant::where('edition_id', $edition->id);

        $total = $participants->count();
        $hommes = $participants->clone()->where('sexe', Sexe::Homme)->count();
        $femmes = $participants->clone()->where('sexe', Sexe::Femme)->count();

        return [
            Stat::make('Total inscrits', $total)
                ->description($edition->nom)
                ->color('primary'),

            Stat::make('Hommes', $hommes)
                ->description($total > 0 ? round($hommes / $total * 100) . '%' : '0%')
                ->color('info'),

            Stat::make('Femmes', $femmes)
                ->description($total > 0 ? round($femmes / $total * 100) . '%' : '0%')
                ->color('warning'),
        ];
    }
}