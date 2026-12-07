<?php

namespace App\Filament\Widgets;

use App\Models\Edition;
use App\Models\Participant;
use Filament\Widgets\ChartWidget;

class EvolutionInscriptionsChart extends ChartWidget
{
    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Inscriptions des 30 derniers jours';

    protected static ?int $sort = 3;

    protected ?string $pollingInterval = '30s';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $edition = Edition::courante();
        if (! $edition) {
            return ['datasets' => [], 'labels' => []];
        }

        $parJour = Participant::where('edition_id', $edition->id)
            ->where('created_at', '>=', today()->subDays(29))
            ->selectRaw('DATE(created_at) as jour, COUNT(*) as total')
            ->groupBy('jour')
            ->pluck('total', 'jour');

        $jours = collect(range(29, 0))->map(fn ($d) => today()->subDays($d));

        return [
            'datasets' => [[
                'label' => 'Inscriptions',
                'data' => $jours->map(fn ($j) => (int) ($parJour[$j->toDateString()] ?? 0))->all(),
                'borderColor' => '#4B2E83',
                'backgroundColor' => 'rgba(75, 46, 131, 0.12)',
                'fill' => true,
                'tension' => 0.35,
            ]],
            'labels' => $jours->map(fn ($j) => $j->translatedFormat('j M'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
