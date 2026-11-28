<?php

use App\Http\Controllers\AuthController as Auth;
use App\Http\Controllers\DashboardController as Dashboard;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Page d'accueil : on envoie vers le dashboard
// (si l'utilisateur n'est pas connecté, le middleware 'auth' l'enverra vers /login)
Route::redirect('/', '/dashboard');

// ---------- Visiteurs (pas connectés)
Route::middleware('guest')->group(function () {
    Route::get('login', [Auth::class, 'LoginFrom'])->name('login');
    Route::post('login', [Auth::class, 'Login'])->name('checkLogin');

    Route::get('register', [Auth::class, 'RegisterFrom'])->name('register');
    Route::post('register', [Auth::class, 'Register'])->name('checkRegister');
});

// ---------- Utilisateurs connectés
Route::middleware('auth')->group(function () {
    Route::get('dashboard', [Dashboard::class, 'index'])->name('dashboard');
    // Clients : liste + ajout + suppression
    Route::get('dashboard/clients', [UserController::class, 'index'])->name('clients');
    Route::post('dashboard/clients', [UserController::class, 'store'])->name('clients.store');
    Route::delete('dashboard/clients/{user}', [UserController::class, 'destroy'])->name('clients.destroy');

    Route::post('logout', [Auth::class, 'Logout'])->name('logout');
});
