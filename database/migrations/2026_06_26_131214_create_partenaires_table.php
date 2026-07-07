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
    Schema::create('partenaires', function (Blueprint $table) {
        $table->id();
        $table->foreignId('edition_id')->constrained('editions')->cascadeOnDelete();
        $table->string('nom');
        $table->string('logo');
        $table->string('site_web')->nullable();
        $table->string('type')->nullable(); // sponsor, partenaire institutionnel...
        $table->unsignedSmallInteger('ordre_affichage')->default(0);
        $table->boolean('actif')->default(true);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('partenaires');
}
};
