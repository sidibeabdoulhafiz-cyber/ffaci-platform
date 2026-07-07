<?php

namespace App\Enums;

enum Sexe: string
{
    case Homme = 'homme';
    case Femme = 'femme';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Homme => 'Homme',
            self::Femme => 'Femme',
        };
    }
}