<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// ── Commande de démonstration de Laravel ─────────────────────────────────────
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ══════════════════════════════════════════════════════════════════════════════
//  PLANIFICATION DES TÂCHES FINFLOW
// ══════════════════════════════════════════════════════════════════════════════

/**
 * Détection quotidienne des retards de paiement.
 *
 * Passe toutes les échéances non payées dont la date est dépassée
 * au statut 'en_retard' et met à jour les prêts concernés.
 *
 * Exécution : tous les jours à 08h00 (heure serveur).
 * Logs disponibles dans : storage/logs/laravel.log
 */
Schedule::command('finflow:detecter-retards')
    ->dailyAt('08:00')
    ->withoutOverlapping()          // évite les exécutions parallèles
    ->runInBackground()             // n'interrompt pas les autres tâches
    ->appendOutputTo(storage_path('logs/retards.log')); // log dédié

