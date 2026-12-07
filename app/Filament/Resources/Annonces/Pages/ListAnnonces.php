<?php

namespace App\Filament\Resources\Annonces\Pages;

use App\Filament\Resources\Annonces\AnnonceResource;
use App\Models\Annonce;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListAnnonces extends ListRecords
{
    protected static string $resource = AnnonceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exporterWhatsapp')
                ->label('Exporter les numéros WhatsApp')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->action(fn (): StreamedResponse => response()->streamDownload(function () {
                    $sortie = fopen('php://output', 'w');
                    fputcsv($sortie, ['numero_whatsapp']);
                    foreach ((new Annonce)->numerosWhatsApp() as $numero) {
                        fputcsv($sortie, ['+'.$numero]);
                    }
                    fclose($sortie);
                }, 'numeros-whatsapp-participants-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv'])),
            CreateAction::make()->label('Nouvelle annonce'),
        ];
    }
}
