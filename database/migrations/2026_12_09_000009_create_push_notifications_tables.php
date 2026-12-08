<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Browsers that accepted the site's notifications.
        Schema::create('abonnements_push', function (Blueprint $table) {
            $table->id();
            // Long address: uniqueness is kept on its fixed-length hash so the
            // index fits older MySQL key-length limits.
            $table->text('endpoint');
            $table->char('endpoint_hash', 64)->unique();
            $table->string('cle_p256dh');
            $table->string('cle_auth');
            $table->string('appareil', 120)->nullable();
            $table->timestamps();
        });

        // Notifications written in the admin.
        Schema::create('notifications_push', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 80);
            $table->string('message', 200);
            $table->string('lien')->nullable();
            $table->timestamp('envoyee_at')->nullable();
            $table->unsignedInteger('nb_recus')->default(0);
            $table->unsignedInteger('nb_echecs')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications_push');
        Schema::dropIfExists('abonnements_push');
    }
};
