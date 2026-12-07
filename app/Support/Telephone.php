<?php

namespace App\Support;

/**
 * Phone numbers as typed by a visitor, checked against the rules of the
 * country chosen in the form, and stored in international form (+225…).
 */
class Telephone
{
    /**
     * National number rules per country (ISO code):
     * lengths = digits after the country code, trunk = leading 0 dropped
     * when the visitor types it, debut = allowed first digits, exemple = placeholder.
     */
    public const REGLES = [
        'CI' => ['longueurs' => [10], 'debut' => '/^(01|05|07|21|25|27)/', 'exemple' => '07 00 00 00 00'],
        'FR' => ['longueurs' => [9], 'trunk' => true, 'debut' => '/^[1-9]/', 'exemple' => '06 00 00 00 00'],
        'BE' => ['longueurs' => [8, 9], 'trunk' => true, 'exemple' => '0470 00 00 00'],
        'SN' => ['longueurs' => [9], 'debut' => '/^(7|3)/', 'exemple' => '77 000 00 00'],
        'ML' => ['longueurs' => [8], 'exemple' => '70 00 00 00'],
        'BF' => ['longueurs' => [8], 'exemple' => '70 00 00 00'],
        'BJ' => ['longueurs' => [8, 10], 'exemple' => '01 90 00 00 00'],
        'TG' => ['longueurs' => [8], 'exemple' => '90 00 00 00'],
        'NE' => ['longueurs' => [8], 'exemple' => '90 00 00 00'],
        'GN' => ['longueurs' => [9], 'exemple' => '620 00 00 00'],
        'CM' => ['longueurs' => [9], 'exemple' => '6 70 00 00 00'],
        'GH' => ['longueurs' => [9], 'trunk' => true, 'exemple' => '024 000 0000'],
        'NG' => ['longueurs' => [10], 'trunk' => true, 'exemple' => '0803 000 0000'],
        'MA' => ['longueurs' => [9], 'trunk' => true, 'exemple' => '06 00 00 00 00'],
        'LB' => ['longueurs' => [7, 8], 'trunk' => true, 'exemple' => '03 000 000'],
        'US' => ['longueurs' => [10], 'exemple' => '201 555 0123'],
        'CA' => ['longueurs' => [10], 'exemple' => '514 555 0123'],
    ];

    /** Digits the visitor may type: the longest national form, trunk 0 included. */
    public static function longueurMax(?string $iso): int
    {
        $regle = self::REGLES[$iso] ?? null;

        return $regle ? max($regle['longueurs']) + (empty($regle['trunk']) ? 0 : 1) : 12;
    }

    public static function exemple(?string $iso): string
    {
        return self::REGLES[$iso]['exemple'] ?? '';
    }

    /**
     * "+2250700000000", or null when the number cannot belong to that country.
     * A number typed with its own "+" or "00" prefix is accepted as international.
     */
    public static function normaliser(?string $saisie, ?string $iso, ?string $indicatif): ?string
    {
        $brut = trim((string) $saisie);
        $chiffres = preg_replace('/\D/', '', $brut);
        $prefixe = preg_replace('/\D/', '', (string) $indicatif);

        if ($chiffres === '') {
            return null;
        }

        // Typed with its own international prefix.
        if (str_starts_with($brut, '+') || str_starts_with($chiffres, '00')) {
            $chiffres = ltrim(str_starts_with($chiffres, '00') ? substr($chiffres, 2) : $chiffres, '0');
            if ($prefixe !== '' && str_starts_with($chiffres, $prefixe)) {
                $chiffres = substr($chiffres, strlen($prefixe));
            } else {
                // Another country: only the general international length can be checked.
                return strlen($chiffres) >= 8 && strlen($chiffres) <= 15 ? '+'.$chiffres : null;
            }
        }

        $regle = self::REGLES[$iso] ?? null;

        if (! $regle) {
            return strlen($chiffres) >= 6 && strlen($chiffres) <= 12 && $prefixe !== ''
                ? '+'.$prefixe.ltrim($chiffres, '0')
                : null;
        }

        if (! empty($regle['trunk']) && str_starts_with($chiffres, '0')) {
            $chiffres = substr($chiffres, 1);
        }
        if (! in_array(strlen($chiffres), $regle['longueurs'], true)) {
            return null;
        }
        if (isset($regle['debut']) && ! preg_match($regle['debut'], $chiffres)) {
            return null;
        }

        return '+'.$prefixe.$chiffres;
    }
}
