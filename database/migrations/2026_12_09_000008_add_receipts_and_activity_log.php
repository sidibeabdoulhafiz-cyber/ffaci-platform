<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // When the welcome message with the receipt was last sent.
        Schema::table('participants', function (Blueprint $table) {
            $table->timestamp('recu_envoye_at')->nullable();
        });

        // Activity feed for the dashboard: who created / changed / deleted what.
        Schema::create('activites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 20);
            $table->string('sujet_type');
            $table->unsignedBigInteger('sujet_id')->nullable();
            $table->string('libelle');
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activites');
        Schema::table('participants', fn (Blueprint $t) => $t->dropColumn('recu_envoye_at'));
    }
};
