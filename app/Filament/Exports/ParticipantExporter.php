<?php

namespace App\Filament\Exports;

use App\Models\Participant;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class ParticipantExporter extends Exporter
{
    protected static ?string $model = Participant::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('numero_inscription')->label('N° inscription'),
            ExportColumn::make('nom'),
            ExportColumn::make('prenom'),
            ExportColumn::make('whatsapp'),
            ExportColumn::make('sexe')
                ->formatStateUsing(fn ($state) => $state?->getLabel()),
            ExportColumn::make('date_naissance')->label('Date de naissance'),
            ExportColumn::make('email'),
            ExportColumn::make('pays.nom')->label('Pays'),
            ExportColumn::make('parcours.nom')->label('Catégorie'),
            ExportColumn::make('edition.nom')->label('Édition'),
            ExportColumn::make('created_at')->label('Date d\'inscription'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $count = number_format($export->successful_rows);
        $body = "L'export des participants est terminé : {$count} ligne(s) exportée(s).";

        if ($failedRows = $export->getFailedRowsCount()) {
            $body .= " {$failedRows} ligne(s) ont échoué.";
        }

        return $body;
    }
}