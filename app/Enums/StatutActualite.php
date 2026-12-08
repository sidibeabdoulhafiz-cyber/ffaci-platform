<?php
namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatutActualite: string implements HasColor, HasLabel
{
    case Brouillon = 'brouillon';
    case Publie = 'publie';

   public function getLabel(): ?string
    {
        return match ($this) {
            self::Brouillon => 'Brouillon',
            self::Publie => 'Publié',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Brouillon => 'gray',
            self::Publie => 'success',
        };
    }
}