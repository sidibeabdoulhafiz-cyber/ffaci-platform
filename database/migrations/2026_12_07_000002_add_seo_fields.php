<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages_seo', function (Blueprint $table) {
            $table->id();
            $table->string('cle')->unique();
            $table->string('nom');
            $table->string('titre')->nullable();
            $table->string('description', 320)->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        $now = now();
        DB::table('pages_seo')->insert(collect([
            'accueil' => 'Accueil',
            'programme' => 'Programme',
            'actualites' => 'Actualités',
            'galerie' => 'Galerie',
            'a-propos' => 'À propos',
            'contact' => 'Contact',
            'inscription' => 'Inscription',
        ])->map(fn ($nom, $cle) => [
            'cle' => $cle, 'nom' => $nom, 'created_at' => $now, 'updated_at' => $now,
        ])->values()->all());

        Schema::table('actualites', function (Blueprint $table) {
            $table->string('meta_titre')->nullable();
            $table->string('meta_description', 320)->nullable();
        });

        Schema::table('galeries', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
        });

        // Backfill readable addresses for existing albums.
        $pris = [];
        foreach (DB::table('galeries')->orderBy('id')->get(['id', 'nom']) as $galerie) {
            $base = Str::slug($galerie->nom) ?: 'album';
            if (ctype_digit($base)) {
                $base = 'album-'.$base;
            }
            $slug = $base;
            $i = 2;
            while (in_array($slug, $pris, true)) {
                $slug = $base.'-'.$i++;
            }
            $pris[] = $slug;
            DB::table('galeries')->where('id', $galerie->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        Schema::table('galeries', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
        Schema::table('actualites', function (Blueprint $table) {
            $table->dropColumn(['meta_titre', 'meta_description']);
        });
        Schema::dropIfExists('pages_seo');
    }
};
