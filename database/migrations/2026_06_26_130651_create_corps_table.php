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
    Schema::create('corps', function (Blueprint $table) {
        $table->id();
        $table->string('nom'); // "Civil", "Armée de Terre", "Gendarmerie"...
        $table->string('slug')->unique();
        $table->boolean('actif')->default(true);
        $table->unsignedSmallInteger('ordre')->default(0);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('corps');
}
};
