<?php

namespace App\Console\Commands;

use App\Services\LoanService;
use Illuminate\Console\Command;

/**
 * Commande Artisan : finflow:detecter-retards
 *
 * Détecte toutes les échéances impayées dont la date est dépassée
 * et met à jour les statuts (échéances + prêts) en base de données.
 *
 * Usage :
 *   php artisan finflow:detecter-retards
 *
 * Planification (voir routes/console.php) :
 *   Exécutée automatiquement tous les jours à 08h00
 */
class DetecterRetards extends Command
{
    /**
     * Nom et signature de la commande Artisan.
     *
     * @var string
     */
    protected $signature = 'finflow:detecter-retards';

    /**
     * Description affichée dans `php artisan list`.
     *
     * @var string
     */
    protected $description = 'Détecte les échéances en retard et met à jour les statuts';

    /**
     * Service métier injecté par le conteneur IoC de Laravel.
     */
    public function __construct(protected LoanService $loanService)
    {
        parent::__construct();
    }

    /**
     * Exécution de la commande.
     *
     * Retourne 0 (Command::SUCCESS) si tout s'est bien passé,
     * 1 (Command::FAILURE) en cas d'erreur.
     */
    public function handle(): int
    {
        $this->line('');
        $this->line('  <fg=blue>FinFlow</> — Détection des retards de paiement');
        $this->line('  ' . str_repeat('─', 45));
        $this->line('');

        try {
            $this->info("  ⏳ Analyse des échéances en cours…");

            $count = $this->loanService->detecterRetards();

            $this->line('');

            if ($count === 0) {
                $this->info("  ✅ Aucun retard détecté. Tous les paiements sont à jour.");
            } else {
                $this->warn("  ⚠️  {$count} échéance(s) passée(s) en retard.");
                $this->info("  📋 Les prêts concernés ont également été mis à jour.");
            }

            // Afficher aussi le PAR-30
            $par30 = $this->loanService->calculerPAR(30);
            $this->line('');
            $this->line("  <fg=cyan>PAR-30</> (Portfolio At Risk > 30 jours) : <fg=yellow>{$par30}%</>");

            $this->line('');
            $this->info("  🎉 Traitement terminé avec succès.");
            $this->line('');

            return Command::SUCCESS;

        } catch (\Throwable $e) {
            $this->line('');
            $this->error("  ❌ Erreur : " . $e->getMessage());
            $this->error("  Fichier : " . $e->getFile() . " (ligne " . $e->getLine() . ")");
            $this->line('');

            return Command::FAILURE;
        }
    }
}
