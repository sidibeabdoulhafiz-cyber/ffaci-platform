<?php

use App\Http\Controllers\AbonnementPushController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PwaController;
use App\Http\Controllers\RecuController;
use App\Http\Controllers\SeoController;
use App\Livewire\FormulaireInscription;
use App\Livewire\Pages\Accueil;
use App\Livewire\Pages\ActualiteDetail;
use App\Livewire\Pages\Actualites;
use App\Livewire\Pages\APropos;
use App\Livewire\Pages\Contact;
use App\Livewire\Pages\GalerieDetail;
use App\Livewire\Pages\Galeries;
use App\Livewire\Pages\Programme;
use App\Models\Galerie;
use Illuminate\Support\Facades\Route;

Route::get('/', Accueil::class)->name('accueil');
Route::get('/programme', Programme::class)->name('programme');
Route::get('/galerie', Galeries::class)->name('galerie');

// Legacy numeric album addresses → permanent redirect to the readable one.
Route::get('/galerie/{id}', function (int $id) {
    $galerie = Galerie::where('publie', true)->findOrFail($id);

    return redirect()->route('galerie.show', $galerie, 301);
})->whereNumber('id');

Route::get('/galerie/{galerie:slug}', GalerieDetail::class)->name('galerie.show');
Route::get('/actualites', Actualites::class)->name('actualites');
Route::get('/actualites/{slug}', ActualiteDetail::class)->name('actualites.show');
Route::get('/a-propos', APropos::class)->name('a-propos');
Route::get('/contact', Contact::class)->name('contact');
Route::get('/inscription', FormulaireInscription::class)->name('inscription');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

Route::get('/newsletter/confirmer/{token}', [NewsletterController::class, 'confirmer'])->name('newsletter.confirmer');
Route::get('/newsletter/desinscription/{token}', [NewsletterController::class, 'desinscrire'])->name('newsletter.desinscrire');

// Signed link sent in announcement e-mails.
Route::get('/communication/desinscription', [NewsletterController::class, 'desinscrireAnnonces'])
    ->middleware('signed')->name('communication.desinscrire');

// Registration receipt (signed link sent by e-mail / WhatsApp).
Route::get('/inscription/recu/{participant:numero_inscription}', RecuController::class)
    ->middleware('signed')->name('inscription.recu');
Route::get('/inscription/recu/{participant:numero_inscription}/pdf', [RecuController::class, 'pdf'])
    ->middleware(['signed', 'throttle:20,1'])->name('inscription.recu.pdf');

// Installable app and browser notifications.
Route::get('/manifest.webmanifest', [PwaController::class, 'manifest'])->name('pwa.manifest');
Route::get('/hors-ligne', [PwaController::class, 'horsLigne'])->name('pwa.hors-ligne');
Route::post('/notifications/abonnement', [AbonnementPushController::class, 'enregistrer'])
    ->middleware('throttle:10,1')->name('push.abonner');
Route::delete('/notifications/abonnement', [AbonnementPushController::class, 'supprimer'])
    ->middleware('throttle:10,1')->name('push.desabonner');

Route::get('/{page}', LegalController::class)
    ->whereIn('page', ['mentions-legales', 'confidentialite', 'cookies'])
    ->name('legal');

// Delivery reports from the e-mail provider (secret in the URL).
Route::post('/webhooks/emails/{secret}', \App\Http\Controllers\RapportEmailController::class)
    ->middleware('throttle:600,1')->name('webhooks.emails');
