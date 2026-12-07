<?php

namespace App\Filament\Resources\AbonnesNewsletter;

use App\Filament\Resources\AbonnesNewsletter\Pages\ListAbonnesNewsletter;
use App\Models\AbonneNewsletter;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AbonneNewsletterResource extends Resource
{
    protected static ?string $model = AbonneNewsletter::class;

    protected static ?string $slug = 'abonnes';

    protected static string|\UnitEnum|null $navigationGroup = 'Communication';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?string $navigationLabel = 'Abonnés à la lettre';

    protected static ?string $modelLabel = 'abonné';

    protected static ?string $pluralModelLabel = 'Abonnés à la lettre d\'information';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('email')->label('E-mail')->searchable()->copyable(),
                TextColumn::make('statut')->label('Statut')->badge()
                    ->state(fn (AbonneNewsletter $r) => match (true) {
                        $r->desabonne_at !== null => 'Désinscrit',
                        $r->confirme_at !== null => 'Confirmé',
                        default => 'En attente',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'Confirmé' => 'success',
                        'Désinscrit' => 'gray',
                        default => 'warning',
                    }),
                TextColumn::make('confirme_at')->label('Confirmé le')->dateTime('d/m/Y H:i')->placeholder('—'),
                TextColumn::make('created_at')->label('Demande le')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                TernaryFilter::make('actifs')
                    ->label('Abonnés actifs')
                    ->queries(
                        true: fn (Builder $q) => $q->actifs(),
                        false: fn (Builder $q) => $q->where(fn ($q) => $q->whereNull('confirme_at')->orWhereNotNull('desabonne_at')),
                    ),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAbonnesNewsletter::route('/'),
        ];
    }
}
