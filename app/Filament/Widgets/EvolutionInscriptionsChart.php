<?php

namespace App\Filament\Widgets;

use App\Models\Edition;
use App\Models\Participant;
use Filament\Widgets\ChartWidget;

class EvolutionInscriptionsChart extends ChartWidget
{
    protected int | string | array $columnSpan = 'full';
    protected ?string $heading = 'Évolution des inscriptions';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $edition = Edition::where('est_courante', true)->first();

        if (! $edition) {
            return ['datasets' => [], 'labels' => []];
        }

        $donnees = Participant::where('edition_id', $edition->id)
            ->selectRaw('DATE(created_at) as jour, COUNT(*) as total')
            ->groupBy('jour')
            ->orderBy('jour')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Inscriptions',
                    'data' => $donnees->pluck('total'),
                    'borderColor' => '#000A67',
                    'backgroundColor' => 'rgba(0, 10, 103, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $donnees->pluck('jour'),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}