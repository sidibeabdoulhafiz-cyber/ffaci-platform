<?php

namespace App\Filament\Resources\Envois\Pages;

use App\Filament\Resources\Envois\EnvoiResource;
use Filament\Resources\Pages\ListRecords;

class ListeEnvois extends ListRecords
{
    protected static string $resource = EnvoiResource::class;

    public function getSubheading(): ?string
    {
        return 'Les envois se lancent depuis Participants → « Envoyer les reçus ». Ouvrez un envoi pour suivre chaque message.';
    }
}
