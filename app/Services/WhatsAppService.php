<?php

namespace App\Services;

use App\Models\Participant;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Sends approved template messages through the WhatsApp Business Cloud API.
 * Inert until WHATSAPP_TOKEN and WHATSAPP_PHONE_NUMBER_ID are configured.
 */
class WhatsAppService
{
    public function estConfigure(): bool
    {
        return filled(config('services.whatsapp.token')) && filled(config('services.whatsapp.phone_number_id'));
    }

    public function modeleDisponible(string $cle): bool
    {
        return $this->estConfigure() && filled(config("services.whatsapp.modeles.{$cle}"));
    }

    /**
     * International number without "+" (e.g. 2250700000000), using the
     * participant's country dialling code when the number has none.
     */
    public static function numeroInternational(string $numero, ?string $indicatif = '225'): ?string
    {
        $brut = trim($numero);
        $chiffres = preg_replace('/\D/', '', $brut);

        if ($chiffres === '') {
            return null;
        }
        if (str_starts_with($brut, '+')) {
            return $chiffres;
        }
        if (str_starts_with($chiffres, '00')) {
            return substr($chiffres, 2);
        }

        $prefixe = preg_replace('/\D/', '', (string) ($indicatif ?: '225'));

        return str_starts_with($chiffres, $prefixe) && strlen($chiffres) > 10 ? $chiffres : $prefixe.$chiffres;
    }

    public static function numeroParticipant(Participant $participant): ?string
    {
        return self::numeroInternational($participant->whatsapp, $participant->pays?->indicatif_telephone);
    }

    /**
     * @param  array<int, string>  $variables  Values for {{1}}, {{2}}… in the template body.
     */
    public function envoyerModele(string $numero, string $cleModele, array $variables = []): bool
    {
        if (! $this->modeleDisponible($cleModele)) {
            return false;
        }

        $version = config('services.whatsapp.version', 'v21.0');
        $url = "https://graph.facebook.com/{$version}/".config('services.whatsapp.phone_number_id').'/messages';

        try {
            $reponse = Http::withToken(config('services.whatsapp.token'))
                ->acceptJson()
                ->timeout(10)
                ->post($url, [
                    'messaging_product' => 'whatsapp',
                    'to' => $numero,
                    'type' => 'template',
                    'template' => [
                        'name' => config("services.whatsapp.modeles.{$cleModele}"),
                        'language' => ['code' => config('services.whatsapp.langue', 'fr')],
                        'components' => $variables ? [[
                            'type' => 'body',
                            'parameters' => array_map(fn ($v) => ['type' => 'text', 'text' => (string) $v], $variables),
                        ]] : [],
                    ],
                ]);

            if ($reponse->failed()) {
                Log::warning('WhatsApp message failed', ['status' => $reponse->status(), 'body' => $reponse->body()]);
            }

            return $reponse->successful();
        } catch (Throwable $e) {
            Log::warning('WhatsApp message error', ['error' => $e->getMessage()]);

            return false;
        }
    }
}
