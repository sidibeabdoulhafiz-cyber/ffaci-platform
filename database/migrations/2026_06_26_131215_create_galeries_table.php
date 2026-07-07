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
    Schema::create('galeries', function (Blueprint $table) {
        $table->id();
        $table->foreignId('edition_id')->constrained('editions')->cascadeOnDelete();
        $table->string('nom');
        $table->text('description')->nullable();
        $table->string('couverture')->nullable();
        $table->boolean('publie')->default(false);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('galeries');
}
};
