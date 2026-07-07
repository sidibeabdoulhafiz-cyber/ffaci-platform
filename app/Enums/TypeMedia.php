<?php

namespace App\Enums;

enum TypeMedia: string
{
    case Photo = 'photo';
    case Affiche = 'affiche';

     public function getLabel(): ?string
    {
        return match ($this) {
            self::Photo => 'Photo',
            self::Affiche => 'Affiche',
        };
    }
    
}