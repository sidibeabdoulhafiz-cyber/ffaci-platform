<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->timestamp('consentement_at')->nullable();
        });

        Schema::create('abonnes_newsletter', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('token', 64)->unique();
            $table->timestamp('confirme_at')->nullable();
            $table->timestamp('desabonne_at')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abonnes_newsletter');
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn('consentement_at');
        });
    }
};
