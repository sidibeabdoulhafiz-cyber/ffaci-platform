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
    Schema::create('photos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('galerie_id')->constrained('galeries')->cascadeOnDelete();
        $table->string('image');
        $table->string('legende')->nullable();
        $table->unsignedSmallInteger('ordre')->default(0);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('photos');
}
};
