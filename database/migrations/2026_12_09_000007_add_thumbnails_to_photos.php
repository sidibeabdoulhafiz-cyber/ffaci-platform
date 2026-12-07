<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Light thumbnail for grids, and the size of the (resized) original.
        Schema::table('photos', function (Blueprint $table) {
            $table->string('miniature')->nullable();
            $table->unsignedSmallInteger('largeur')->nullable();
            $table->unsignedSmallInteger('hauteur')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('photos', fn (Blueprint $t) => $t->dropColumn(['miniature', 'largeur', 'hauteur']));
    }
};
