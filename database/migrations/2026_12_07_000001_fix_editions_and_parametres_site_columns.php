<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds the columns the admin forms and public views already use but that were
 * never migrated, and relaxes NOT NULL constraints the admin form does not enforce.
 *
 * The legacy free-text `editions.parcours` column shadowed the parcours()
 * relation (attributes win over relations), which crashed the home page as
 * soon as an edition was current. It is renamed, not dropped, to keep any data.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('editions', function (Blueprint $table) {
            if (! Schema::hasColumn('editions', 'image_couverture')) {
                $table->string('image_couverture')->nullable();
            }
            if (! Schema::hasColumn('editions', 'mot_president')) {
                $table->text('mot_president')->nullable();
            }
            $table->string('theme')->nullable()->change();
            $table->string('parrain')->nullable()->change();
            $table->string('affiche')->nullable()->change();
        });

        if (Schema::hasColumn('editions', 'parcours')) {
            Schema::table('editions', function (Blueprint $table) {
                $table->renameColumn('parcours', 'parcours_texte');
            });
        }

        Schema::table('parametres_site', function (Blueprint $table) {
            if (! Schema::hasColumn('parametres_site', 'image_couverture')) {
                $table->string('image_couverture')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('editions', function (Blueprint $table) {
            $table->dropColumn(['image_couverture', 'mot_president']);
            $table->renameColumn('parcours_texte', 'parcours');
        });

        Schema::table('parametres_site', function (Blueprint $table) {
            $table->dropColumn('image_couverture');
        });
    }
};
