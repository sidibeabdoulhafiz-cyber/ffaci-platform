<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('actualites', function (Blueprint $table) {
            // Pinned at the top of the news page and of the home page.
            $table->boolean('a_la_une')->default(false);
            // Also shown as a slide of the home page carousel.
            $table->boolean('dans_carrousel')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('actualites', fn (Blueprint $t) => $t->dropColumn(['a_la_une', 'dans_carrousel']));
    }
};
