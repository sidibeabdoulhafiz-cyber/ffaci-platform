<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_editions_table.php
    public function up(): void
    {
        Schema::create('editions', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('annee')->unique();
            $table->string('nom');
            $table->string('theme');
            $table->string('parrain');
            $table->string('affiche');
            $table->string('slug')->unique();
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->string('lieu')->nullable();
            $table->string('horaires')->nullable();
            $table->text('parcours')->nullable();
            $table->json('activites')->nullable();
            $table->string('statut')->default('brouillon');
            $table->boolean('est_courante')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('editions');
    }
};
