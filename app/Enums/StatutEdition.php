<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatutEdition: string implements HasLabel, HasColor
{
    case Brouillon = 'brouillon';
    case Active = 'active';
    case Terminee = 'terminee';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Brouillon => 'Brouillon',
            self::Active => 'Active',
            self::Terminee => 'Terminée',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Brouillon => 'gray',
            self::Active => 'success',
            self::Terminee => 'danger',
        };
    }
}