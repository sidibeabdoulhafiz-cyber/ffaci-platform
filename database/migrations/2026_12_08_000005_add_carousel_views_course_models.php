<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Home page carousel slides managed in the admin.
        Schema::create('diapositives', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('titre')->nullable();
            $table->string('sous_titre', 300)->nullable();
            $table->string('bouton_libelle')->nullable();
            $table->string('bouton_lien')->nullable();
            // toujours | evenement (only while an edition runs) | hors_evenement
            $table->string('affichage')->default('toujours');
            $table->unsignedInteger('ordre')->default(0);
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        Schema::table('actualites', function (Blueprint $table) {
            $table->unsignedInteger('vues')->default(0);
        });

        Schema::table('parcours', function (Blueprint $table) {
            $table->string('public_vise')->nullable();
        });

        // Editable public texts and images ("Textes du site"); defaults live in config/contenus.php.
        Schema::create('contenus', function (Blueprint $table) {
            $table->id();
            $table->string('cle')->unique();
            $table->json('valeur')->nullable();
            $table->timestamps();
        });

        // Standard courses shown on the programme page when no edition runs,
        // and used as defaults for an edition's courses.
        Schema::create('parcours_modeles', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('distance');
            $table->string('public_vise')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('ordre')->default(0);
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('parcours_modeles')->insert([
            [
                'nom' => 'Marche découverte', 'distance' => '3', 'ordre' => 1,
                'public_vise' => 'Ouvert à tous, à son rythme : familles, débutants, seniors.',
                'description' => "Le parcours convivial pour vivre l'ambiance des Foulées sans se soucier du chrono. Venez marcher en famille, entre collègues ou entre amis et partager ensemble un moment fort du lien Armée-Nation.",
            ],
            [
                'nom' => 'Course 5 km', 'distance' => '5', 'ordre' => 2,
                'public_vise' => 'Femmes de tout âge et jeunes de moins de 18 ans.',
                'description' => 'Un format accessible et rythmé, à courir ou en alternant course et marche. Le bon parcours pour une première course ou pour se fixer un objectif à portée de main.',
            ],
            [
                'nom' => 'Course 10 km', 'distance' => '10', 'ordre' => 3,
                'public_vise' => null,
                'description' => 'Une distance intermédiaire entre le 5 km et le 15 km.',
            ],
            [
                'nom' => 'Course 15 km', 'distance' => '15', 'ordre' => 4,
                'public_vise' => 'Hommes de 18 ans et plus.',
                'description' => "Le parcours exigeant des Foulées : un vrai défi d'endurance pour les coureurs entraînés, militaires comme civils.",
            ],
        ]);
        DB::table('parcours_modeles')->update(['actif' => true, 'created_at' => $now, 'updated_at' => $now]);
    }

    public function down(): void
    {
        Schema::dropIfExists('parcours_modeles');
        Schema::dropIfExists('contenus');
        Schema::table('parcours', fn (Blueprint $t) => $t->dropColumn('public_vise'));
        Schema::table('actualites', fn (Blueprint $t) => $t->dropColumn('vues'));
        Schema::dropIfExists('diapositives');
    }
};
