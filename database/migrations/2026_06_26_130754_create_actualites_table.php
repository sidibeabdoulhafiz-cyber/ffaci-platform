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
    Schema::create('actualites', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
        $table->string('titre');
        $table->string('slug')->unique();
        $table->string('image')->nullable();
        $table->text('resume')->nullable();
        $table->longText('contenu');
        $table->string('statut')->default('brouillon'); // backé par Enum StatutActualite
        $table->timestamp('published_at')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('actualites');
}
};
