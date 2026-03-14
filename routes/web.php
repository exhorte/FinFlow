<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// ══════════════════════════════════════════
//  PAGE D'ACCUEIL PUBLIQUE
// ══════════════════════════════════════════

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ══════════════════════════════════════════
//  AUTHENTIFICATION (invités uniquement)
// ══════════════════════════════════════════

Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// ══════════════════════════════════════════
//  DÉCONNEXION (authentifiés uniquement)
// ══════════════════════════════════════════

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ══════════════════════════════════════════
//  ESPACE CONNECTÉ
// ══════════════════════════════════════════

Route::middleware('auth')->group(function () {

    // Tableau de bord
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Membres ──────────────────────────────────────────────────────────────
    Route::resource('membres', \App\Http\Controllers\MembreController::class);

    // ── Prêts ─────────────────────────────────────────────────────────────────
    Route::resource('prets', \App\Http\Controllers\PretController::class);

    // Actions spéciales sur les prêts (réservées aux admins)
    Route::patch('prets/{pret}/approuver', [\App\Http\Controllers\PretController::class, 'approuver'])
         ->middleware('role:admin')
         ->name('prets.approuver');

    Route::patch('prets/{pret}/rejeter', [\App\Http\Controllers\PretController::class, 'rejeter'])
         ->middleware('role:admin')
         ->name('prets.rejeter');

    Route::patch('prets/{pret}/decaisser', [\App\Http\Controllers\PretController::class, 'decaisser'])
         ->middleware('role:admin')
         ->name('prets.decaisser');

    // ── Remboursements ──────────────────────────────────────────────────────
    Route::resource('remboursements', \App\Http\Controllers\RemboursementController::class);

    // ── Produits Financiers ────────────────────────────────────────────────
    Route::resource('produits', \App\Http\Controllers\ProduitFinancierController::class)
         ->middleware('role:admin');
    
    Route::patch('produits/{produit}/toggle', [\App\Http\Controllers\ProduitFinancierController::class, 'toggle'])
         ->name('produits.toggle')
         ->middleware('role:admin');

    // ── Utilisateurs ───────────────────────────────────────────────────────
    Route::resource('users', \App\Http\Controllers\UserController::class)
         ->middleware('role:admin');
    
    Route::patch('users/{user}/toggle', [\App\Http\Controllers\UserController::class, 'toggleActif'])
         ->name('users.toggle')
         ->middleware('role:admin');
    
    Route::post('users/{user}/reset-password', [\App\Http\Controllers\UserController::class, 'resetPassword'])
         ->name('users.reset-password')
         ->middleware('role:admin');

    // Profil (tous les utilisateurs authentifiés)
    Route::get('/profil', [\App\Http\Controllers\UserController::class, 'profil'])->name('profil');
    Route::put('/profil', [\App\Http\Controllers\UserController::class, 'updateProfil'])->name('profil.update');

    // ── Rapports ──────────────────────────────────────────────────────────
    Route::prefix('rapports')->name('rapports.')->middleware('role:admin')->group(function () {
        Route::get('/', [\App\Http\Controllers\RapportController::class, 'index'])->name('index');
        Route::get('/portefeuille', [\App\Http\Controllers\RapportController::class, 'portefeuille'])->name('portefeuille');
        Route::get('/impayes', [\App\Http\Controllers\RapportController::class, 'impayes'])->name('impayes');
        Route::get('/activite', [\App\Http\Controllers\RapportController::class, 'activite'])->name('activite');
    });

});
