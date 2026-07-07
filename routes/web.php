<?php

use App\Livewire\Pages\Accueil;
use App\Livewire\FormulaireInscription;
use App\Livewire\Pages\ActualiteDetail;
use App\Livewire\Pages\Actualites;
use App\Livewire\Pages\APropos;
use App\Livewire\Pages\Contact;
use App\Livewire\Pages\GalerieDetail;
use App\Livewire\Pages\Galeries;
use App\Livewire\Pages\Programme;
use Illuminate\Support\Facades\Route;

Route::get('/', Accueil::class)->name('accueil');
Route::get('/programme', Programme::class)->name('programme');
Route::get('/galerie', Galeries::class)->name('galerie');
Route::get('/galerie/{galerie}', GalerieDetail::class)->name('galerie.show');
Route::get('/actualites', Actualites::class)->name('actualites');
Route::get('/actualites/{slug}', ActualiteDetail::class)->name('actualites.show');
Route::get('/a-propos', APropos::class)->name('a-propos');
Route::get('/contact', Contact::class)->name('contact');
Route::get('/inscription', FormulaireInscription::class)->name('inscription');