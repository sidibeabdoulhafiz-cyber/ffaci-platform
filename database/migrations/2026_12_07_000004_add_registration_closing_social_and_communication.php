<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Registrations can be closed by hand or at a date, with a public message.
        Schema::table('editions', function (Blueprint $table) {
            $table->boolean('inscriptions_ouvertes')->default(true);
            $table->dateTime('cloture_inscriptions_at')->nullable();
            $table->text('message_inscriptions_fermees')->nullable();
        });

        // Social profiles, information group and legal identity of the organiser.
        Schema::table('parametres_site', function (Blueprint $table) {
            $table->string('instagram')->nullable();
            $table->string('tiktok')->nullable();
            $table->string('x_twitter')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('whatsapp_groupe_url')->nullable();
            $table->string('adresse_postale')->nullable();
            $table->string('responsable_publication')->nullable();
            $table->text('hebergeur')->nullable();
            $table->string('google_site_verification')->nullable();
        });

        DB::table('parametres_site')->whereNull('whatsapp_groupe_url')
            ->update(['whatsapp_groupe_url' => 'https://chat.whatsapp.com/D7rry2YUBNtL7DFMOkWlwh']);

        // Participants choose whether they want news of the next editions.
        Schema::table('participants', function (Blueprint $table) {
            $table->boolean('accepte_communications')->nullable();
        });

        // Addresses that asked to stop receiving announcements.
        Schema::create('contacts_exclus', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->timestamps();
        });

        // E-mail announcements sent from the admin.
        Schema::create('annonces', function (Blueprint $table) {
            $table->id();
            $table->string('sujet');
            $table->longText('message');
            $table->boolean('cible_participants')->default(true);
            $table->boolean('cible_abonnes')->default(true);
            $table->boolean('envoyer_whatsapp')->default(false);
            $table->unsignedInteger('nombre_destinataires')->nullable();
            $table->unsignedInteger('nombre_whatsapp')->nullable();
            $table->timestamp('envoyee_at')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Editable legal pages (empty content = default draft shown).
        Schema::create('pages_legales', function (Blueprint $table) {
            $table->id();
            $table->string('cle')->unique();
            $table->string('titre');
            $table->longText('contenu')->nullable();
            $table->timestamps();
        });

        $now = now();
        DB::table('pages_legales')->insert([
            ['cle' => 'mentions-legales', 'titre' => 'Mentions légales', 'created_at' => $now, 'updated_at' => $now],
            ['cle' => 'confidentialite', 'titre' => 'Politique de confidentialité', 'created_at' => $now, 'updated_at' => $now],
            ['cle' => 'cookies', 'titre' => 'Politique de cookies', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('pages_legales');
        Schema::dropIfExists('annonces');
        Schema::dropIfExists('contacts_exclus');
        Schema::table('participants', fn (Blueprint $t) => $t->dropColumn('accepte_communications'));
        Schema::table('parametres_site', fn (Blueprint $t) => $t->dropColumn([
            'instagram', 'tiktok', 'x_twitter', 'linkedin', 'whatsapp_groupe_url',
            'adresse_postale', 'responsable_publication', 'hebergeur', 'google_site_verification',
        ]));
        Schema::table('editions', fn (Blueprint $t) => $t->dropColumn([
            'inscriptions_ouvertes', 'cloture_inscriptions_at', 'message_inscriptions_fermees',
        ]));
    }
};
