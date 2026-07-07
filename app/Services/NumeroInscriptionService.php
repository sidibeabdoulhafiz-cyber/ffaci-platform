<?php

namespace App\Services;

use App\Models\Edition;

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
        $dernier = $edition->participants()->count() + 1;

        return sprintf('FFACI%d-%06d', $edition->annee, $dernier);
    }

    
}
