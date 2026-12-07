<?php

namespace App\Services;

use App\Models\Edition;
use App\Models\Participant;

class NumeroInscriptionService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
      public function generate(Edition $edition): string
    {
        // Next number after the highest one issued (a plain count would reuse
        // numbers after a deletion and hit the unique index).
        $prefixe = sprintf('FFACI%d-', $edition->annee);
        $dernier = Participant::where('numero_inscription', 'like', $prefixe.'%')
            ->orderByDesc('numero_inscription')
            ->value('numero_inscription');

        $suivant = $dernier ? ((int) substr($dernier, strlen($prefixe))) + 1 : 1;

        return sprintf('%s%06d', $prefixe, $suivant);
    }

    
}
