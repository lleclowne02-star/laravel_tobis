<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BusController;
use App\Http\Controllers\Admin\TrajetController;
use App\Http\Controllers\Admin\VoyageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TransportController;
use Illuminate\Support\Facades\Route;

// Les visiteurs peuvent consulter les lignes et les horaires sans compte.
Route::get('/', [TransportController::class, 'accueil'])->name('accueil');
Route::get('/horaires', [TransportController::class, 'horaires'])->name('horaires');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'connecter'])->middleware('throttle:10,1');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'inscrire'])->middleware('throttle:10,1');
});
Route::post('/logout', [AuthController::class, 'deconnecter'])->middleware('auth')->name('logout');
Route::view('/email/verify', 'auth.verification')->middleware('auth')->name('verification.notice');

// Chaque espace exige une session ouverte et le rôle correspondant.
Route::middleware(['auth', 'client'])->prefix('client')->name('client.')->group(function () {
    Route::get('dashboard', [ClientController::class, 'dashboard'])->name('dashboard');
    Route::get('billets', [ClientController::class, 'billets'])->name('billets');
    Route::get('reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('reservations/create/{voyage}', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('reservations/create/{voyage}', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('reservations/{reservation}', [ReservationController::class, 'show'])->name('reservations.show');
    Route::patch('reservations/{reservation}/annuler', [ReservationController::class, 'annuler'])->name('reservations.annuler');
    Route::get('paiement/{reservation}', [ReservationController::class, 'paiement'])->name('paiement');
    Route::post('paiement/{reservation}', [ReservationController::class, 'simuler'])->name('paiement.simuler');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('reservations', [AdminController::class, 'reservations'])->name('reservations');
    Route::resource('bus', BusController::class)->parameters(['bus' => 'bus'])->except('show');
    Route::resource('trajets', TrajetController::class)->except('show');
    Route::resource('voyages', VoyageController::class)->except('show');
});
