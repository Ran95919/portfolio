<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjetController;


Route::get('/', function () {
    $projets = ProjetController::getProjets();
    return view('welcome', compact('projets'));
})->name('home');
Route::get('/', [ProjetController::class, 'getProjets'])->name('home');



// ✅ Liste des projets
Route::get('/projets', [ProjetController::class, 'index'])->name('projets');

// ✅ Détails d’un projet
Route::get('/projets/{slug}', [ProjetController::class, 'show'])->name('projets.show');

// ✅ Page contact
Route::get('/contact', function () {
    return view('contact');
})->name('contact');


