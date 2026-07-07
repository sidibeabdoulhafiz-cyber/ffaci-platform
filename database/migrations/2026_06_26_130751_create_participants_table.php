<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

public function up(): void
{
    Schema::create('participants', function (Blueprint $table) {
        $table->id();
        $table->foreignId('edition_id')->constrained('editions')->cascadeOnDelete();
        $table->foreignId('parcours_id')->constrained('parcours')->cascadeOnDelete();
        $table->foreignId('pays_id')->constrained('pays')->cascadeOnDelete();
          $table->foreignId('corps_id')->nullable()->constrained('corps')->nullOnDelete();
          
        $table->string('numero_inscription')->unique(); // FFACI2026-000123
        $table->string('nom');
        $table->string('prenom');
        $table->string('whatsapp');
        $table->string('sexe');
        $table->date('date_naissance')->nullable();
        $table->string('email')->nullable();
        $table->timestamps();

        $table->index(['nom', 'prenom', 'whatsapp']);
    });
}

public function down(): void
{
    Schema::table('participants', function (Blueprint $table) {
        $table->dropForeign(['corps_id']);
        $table->dropColumn('corps_id');
    });
}
};
