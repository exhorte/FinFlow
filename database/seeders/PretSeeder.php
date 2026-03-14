<?php

namespace Database\Seeders;

use App\Models\Membre;
use App\Models\Pret;
use App\Models\ProduitFinancier;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PretSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $membres = Membre::all();
        $produits = ProduitFinancier::all();
        $agents = User::where('role', 'agent')->get();
        $admin = User::where('role', 'admin')->first();
        $loanService = app(LoanService::class);

        // 1. 5 Prêts EN COURS (Décaissés)
        for ($i = 0; $i < 5; $i++) {
            $membre = $membres[$i];
            $produit = $produits->random();
            $montant = rand($produit->montant_min, $produit->montant_max);
            
            $pret = Pret::create([
                'reference' => 'PRE-' . date('Y') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'membre_id' => $membre->id,
                'produit_id' => $produit->id,
                'agent_id' => $membre->agent_id,
                'montant_demande' => $montant,
                'montant_approuve' => $montant,
                'duree_mois' => rand($produit->duree_min, $produit->duree_max),
                'taux_interet' => $produit->taux_interet,
                'date_demande' => now()->subMonths(2)->toDateString(),
                'date_approbation' => now()->subMonths(2)->addDays(2)->toDateString(),
                'date_decaissement' => now()->subMonths(2)->addDays(5)->toDateString(),
                'statut' => 'en_cours',
                'approuve_par' => $admin->id,
            ]);

            // Générer les échéances
            $loanService->genererEcheances($pret);
        }

        // 2. 3 Prêts EN ATTENTE
        for ($i = 5; $i < 8; $i++) {
            $membre = $membres[$i];
            $produit = $produits->random();
            Pret::create([
                'reference' => 'PRE-' . date('Y') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'membre_id' => $membre->id,
                'produit_id' => $produit->id,
                'agent_id' => $membre->agent_id,
                'montant_demande' => 500000,
                'duree_mois' => 12,
                'taux_interet' => $produit->taux_interet,
                'date_demande' => now()->subDays(5)->toDateString(),
                'statut' => 'en_attente',
            ]);
        }

        // 3. 3 Prêts SOLDÉS
        for ($i = 8; $i < 11; $i++) {
            $membre = $membres[$i - 8]; // Re-use some members
            $produit = $produits->random();
            Pret::create([
                'reference' => 'PRE-' . date('Y') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'membre_id' => $membre->id,
                'produit_id' => $produit->id,
                'agent_id' => $membre->agent_id,
                'montant_demande' => 200000,
                'montant_approuve' => 200000,
                'duree_mois' => 6,
                'taux_interet' => $produit->taux_interet,
                'date_demande' => now()->subYear()->toDateString(),
                'date_approbation' => now()->subYear()->addDays(2)->toDateString(),
                'date_decaissement' => now()->subYear()->addDays(5)->toDateString(),
                'statut' => 'solde',
                'approuve_par' => $admin->id,
            ]);
        }

        // 4. 2 Prêts EN RETARD
        for ($i = 11; $i < 13; $i++) {
            $membre = $membres->random();
            $produit = $produits->random();
            $pret = Pret::create([
                'reference' => 'PRE-' . date('Y') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'membre_id' => $membre->id,
                'produit_id' => $produit->id,
                'agent_id' => $membre->agent_id,
                'montant_demande' => 1000000,
                'montant_approuve' => 1000000,
                'duree_mois' => 12,
                'taux_interet' => $produit->taux_interet,
                'date_demande' => now()->subMonths(6)->toDateString(),
                'date_approbation' => now()->subMonths(6)->addDays(2)->toDateString(),
                'date_decaissement' => now()->subMonths(6)->addDays(5)->toDateString(),
                'statut' => 'en_retard',
                'approuve_par' => $admin->id,
            ]);
            $loanService->genererEcheances($pret);
            // On force le statut de la première échéance à en_retard pour simuler
            $pret->echeances()->first()->update(['statut' => 'en_retard']);
        }

        // 5. 2 Prêts APPROUVÉS (En attente de décaissement)
        for ($i = 13; $i < 15; $i++) {
            $membre = $membres->random();
            $produit = $produits->random();
            Pret::create([
                'reference' => 'PRE-' . date('Y') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'membre_id' => $membre->id,
                'produit_id' => $produit->id,
                'agent_id' => $membre->agent_id,
                'montant_demande' => 300000,
                'montant_approuve' => 300000,
                'duree_mois' => 12,
                'taux_interet' => $produit->taux_interet,
                'date_demande' => now()->subDays(10)->toDateString(),
                'date_approbation' => now()->subDays(2)->toDateString(),
                'statut' => 'approuve',
                'approuve_par' => $admin->id,
            ]);
        }
    }
}
