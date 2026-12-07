<?php

namespace App\Filament\Widgets;

use App\Models\Activite;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/** Who added, changed or deleted what, live. */
class JournalActivite extends TableWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = ['default' => 'full', 'lg' => 1];

    protected static ?string $heading = 'Activité récente';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Activite::query()->with('utilisateur')->latest('created_at')->limit(10))
            ->poll('10s')
            ->paginated(false)
            ->columns([
                TextColumn::make('action')->label('')->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'ajout' => 'Ajout', 'modification' => 'Modification', 'suppression' => 'Suppression', default => $state,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'ajout' => 'success', 'suppression' => 'danger', default => 'info',
                    }),
                TextColumn::make('libelle')->label('Élément')->wrap()
                    ->description(fn (Activite $r) => $r->utilisateur?->name ? 'par '.$r->utilisateur->name : 'depuis le site'),
                TextColumn::make('created_at')->label('')->since()->color('gray'),
            ])
            ->emptyStateHeading('Aucune activité pour le moment');
    }
}
