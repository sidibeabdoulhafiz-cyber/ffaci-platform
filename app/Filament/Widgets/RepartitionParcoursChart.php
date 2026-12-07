<?php

namespace App\Filament\Widgets;

use App\Models\Edition;
use App\Models\Parcours;
use Filament\Widgets\ChartWidget;

class RepartitionParcoursChart extends ChartWidget
{
    protected int|string|array $columnSpan = ['default' => 'full', 'lg' => 1];

    protected ?string $pollingInterval = '30s';

    protected ?string $heading = 'Répartition par parcours';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $edition = Edition::where('est_courante', true)->first();

        if (! $edition) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        $parcours = Parcours::where('edition_id', $edition->id)
            ->withCount('participants')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Inscrits',
                    'data' => $parcours->pluck('participants_count'),
                    'backgroundColor' => [
                        '#FEF503',
                        '#000A67',
                        '#22c55e',
                        '#ef4444',
                        '#a855f7',
                    ],
                ],
            ],
            'labels' => $parcours->pluck('nom'),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}