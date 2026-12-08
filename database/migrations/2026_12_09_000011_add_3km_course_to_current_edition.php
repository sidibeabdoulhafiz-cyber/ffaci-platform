<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The home page presents three courses: 3 km, 5 km and 15 km. Add the 3 km
 * walk to the current edition when it does not have one yet. Its public and
 * description come from the "3 km" course template, editable in the admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        $edition = DB::table('editions')->where('est_courante', true)->first();
        if (! $edition) {
            return;
        }

        $parcours = DB::table('parcours')->where('edition_id', $edition->id)->get();
        if ($parcours->contains(fn ($p) => (float) $p->distance === 3.0)) {
            return;
        }

        DB::table('parcours')->insert([
            'edition_id' => $edition->id,
            'nom' => 'Parcours 3 km',
            'distance' => 3,
            'actif' => true,
            'ordre' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        // Kept: participants may already be registered on it.
    }
};
