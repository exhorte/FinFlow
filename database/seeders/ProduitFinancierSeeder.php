<?php

namespace Database\Seeders;

use App\Models\ProduitFinancier;
use Illuminate\Database\Seeder;

class ProduitFinancierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProduitFinancier::create([
            'nom' => 'Prêt Personnel',
            'description' => 'Crédit à la consommation pour besoins divers.',
            'taux_interet' => 15.00,
            'montant_min' => 50000,
            'montant_max' => 2000000,
            'duree_min' => 3,
            'duree_max' => 24,
            'methode_calcul' => 'degressif',
            'penalite_retard' => 2.00,
            'is_actif' => true,
        ]);

        ProduitFinancier::create([
            'nom' => 'Prêt Agricole',
            'description' => 'Financement des campagnes agricoles et équipements.',
            'taux_interet' => 10.00,
            'montant_min' => 100000,
            'montant_max' => 5000000,
            'duree_min' => 6,
            'duree_max' => 36,
            'methode_calcul' => 'lineaire',
            'penalite_retard' => 1.50,
            'is_actif' => true,
        ]);

        ProduitFinancier::create([
            'nom' => 'Prêt PME',
            'description' => 'Soutien au développement des petites et moyennes entreprises.',
            'taux_interet' => 12.00,
            'montant_min' => 200000,
            'montant_max' => 10000000,
            'duree_min' => 6,
            'duree_max' => 48,
            'methode_calcul' => 'degressif',
            'penalite_retard' => 3.00,
            'is_actif' => true,
        ]);
    }
}
