<?php

namespace App\Filament\Resources\NotificationsPush\Pages;

use App\Filament\Resources\NotificationsPush\NotificationPushResource;
use App\Models\AbonnementPush;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageNotificationsPush extends ManageRecords
{
    protected static string $resource = NotificationPushResource::class;

    public function getSubheading(): ?string
    {
        $n = AbonnementPush::count();

        return $n === 0
            ? "Aucun appareil abonné pour l'instant. Les visiteurs s'abonnent depuis le site (invitation ou bas de page)."
            : $n.' appareil'.($n > 1 ? 's' : '').' recevront la notification.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Écrire une notification')->modalHeading('Nouvelle notification'),
        ];
    }
}
