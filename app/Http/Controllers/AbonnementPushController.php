<?php

namespace App\Http\Controllers;

use App\Models\AbonnementPush;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Saves or removes a visitor's browser subscription (sent by the service worker page). */
class AbonnementPushController extends Controller
{
    public function enregistrer(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'endpoint' => ['required', 'url:https', 'max:500'],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth' => ['required', 'string', 'max:255'],
        ]);

        AbonnementPush::updateOrCreate(
            ['endpoint_hash' => AbonnementPush::empreinte($donnees['endpoint'])],
            [
                'endpoint' => $donnees['endpoint'],
                'cle_p256dh' => $donnees['keys']['p256dh'],
                'cle_auth' => $donnees['keys']['auth'],
                'appareil' => mb_strimwidth((string) $request->userAgent(), 0, 120),
            ],
        );

        return response()->json(['ok' => true]);
    }

    public function supprimer(Request $request): JsonResponse
    {
        $request->validate(['endpoint' => ['required', 'string', 'max:500']]);
        AbonnementPush::pourEndpoint($request->input('endpoint'))->delete();

        return response()->json(['ok' => true]);
    }
}
