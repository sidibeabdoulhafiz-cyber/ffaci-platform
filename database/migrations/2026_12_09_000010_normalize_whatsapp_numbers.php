<?php

use App\Support\Telephone;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Registration now stores WhatsApp numbers in international form (+225…) so
 * that duplicates are caught: earlier rows are converted the same way.
 * Numbers that do not fit their country's rules are left untouched.
 * Also applies the new wording of the 3 km course where it was never edited.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Already added by hand on the live database; missing elsewhere.
        if (! Schema::hasColumn('participants', 'numero_cni')) {
            Schema::table('participants', fn (Blueprint $t) => $t->string('numero_cni', 50)->nullable());
        }

        $pays = DB::table('pays')->get(['id', 'code_iso', 'indicatif_telephone'])->keyBy('id');

        DB::table('participants')->where('whatsapp', 'not like', '+%')->orderBy('id')
            ->chunkById(500, function ($lignes) use ($pays) {
                foreach ($lignes as $p) {
                    $pay = $pays[$p->pays_id] ?? $pays->firstWhere('code_iso', 'CI');
                    $numero = Telephone::normaliser($p->whatsapp, $pay?->code_iso, $pay?->indicatif_telephone);
                    if ($numero) {
                        DB::table('participants')->where('id', $p->id)->update(['whatsapp' => $numero]);
                    }
                }
            });

        // Three standard courses (3, 5 and 15 km): the 10 km placeholder is switched
        // off until the committee writes its text (it can be switched back on in the admin).
        DB::table('parcours_modeles')->where('distance', '10')
            ->where('description', 'Une distance intermédiaire entre le 5 km et le 15 km.')
            ->update(['actif' => false]);

        DB::table('parcours_modeles')
            ->where('distance', '3')
            ->where('public_vise', 'Ouvert à tous, à son rythme : familles, débutants, seniors.')
            ->update(['public_vise' => 'Femmes, aînés et même les enfants : chacun à son rythme.']);
    }

    public function down(): void
    {
        // Converted numbers stay valid in international form.
    }
};
