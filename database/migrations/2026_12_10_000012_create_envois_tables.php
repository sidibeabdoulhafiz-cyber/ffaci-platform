<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One sending campaign started from the admin (e.g. receipts of an edition).
        Schema::create('envois', function (Blueprint $table) {
            $table->id();
            $table->string('libelle');
            $table->foreignId('edition_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('total')->default(0);
            $table->timestamp('termine_at')->nullable();
            $table->timestamps();
        });

        // One message to one participant on one channel, with its delivery status.
        Schema::create('envois_destinataires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('envoi_id')->nullable()->constrained('envois')->cascadeOnDelete();
            $table->foreignId('participant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('canal', 20);          // email | whatsapp | aucun
            $table->string('adresse', 191)->nullable();
            $table->string('statut', 20)->default('en_attente');
            $table->string('erreur')->nullable();
            $table->string('message_id', 191)->nullable()->index();
            $table->timestamp('envoye_at')->nullable();
            $table->timestamps();
            $table->index(['envoi_id', 'statut']);
        });

        // Receipts "sent" while e-mail was not configured never left the server:
        // clear the mark so they can be sent for real.
        if (in_array(config('mail.default'), ['log', 'array'], true) && Schema::hasColumn('participants', 'recu_envoye_at')) {
            DB::table('participants')->update(['recu_envoye_at' => null]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('envois_destinataires');
        Schema::dropIfExists('envois');
    }
};
