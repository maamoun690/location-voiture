<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParametreController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\VoitureController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/reserver', [HomeController::class, 'reserver'])->middleware('throttle:10,1')->name('reserver');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/planning', [DashboardController::class, 'planning'])->name('planning');

    Route::get('/parametres', [ParametreController::class, 'index'])->name('parametres');
    Route::post('/parametres/banniere', [ParametreController::class, 'banniere'])->name('parametres.banniere');
    Route::delete('/parametres/banniere', [ParametreController::class, 'supprimer'])->name('parametres.banniere.supprimer');
    Route::post('/parametres/logo', [ParametreController::class, 'logo'])->name('parametres.logo');
    Route::delete('/parametres/logo', [ParametreController::class, 'supprimerLogo'])->name('parametres.logo.supprimer');
    Route::post('/parametres/enregistrer/{onglet}', [\App\Http\Controllers\ReglageController::class, 'enregistrer'])->name('parametres.enregistrer');

    Route::get('clients/lookup', [ClientController::class, 'lookup'])->name('clients.lookup');
    Route::resource('voitures', VoitureController::class)->except('show');
    Route::resource('clients', ClientController::class)->except('show');
    Route::resource('reservations', ReservationController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    Route::post('demandes/{demande}/confirmer', [DemandeController::class, 'confirmer'])->name('demandes.confirmer');
    Route::resource('demandes', DemandeController::class)->only(['index', 'destroy']);
});