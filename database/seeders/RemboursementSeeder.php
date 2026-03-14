<?php

namespace Database\Seeders;

use App\Models\Echeance;
use App\Models\Pret;
use App\Models\Remboursement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RemboursementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pretsActifs = Pret::where('statut', 'en_cours')->get();
        $admin = User::where('role', 'admin')->first();

        foreach ($pretsActifs as $pret) {
            // On prend les 2 premières échéances
            $echeances = $pret->echeances()->orderBy('numero_echeance')->take(2)->get();

            foreach ($echeances as $echeance) {
                $montant = $echeance->montant_total;

                Remboursement::create([
                    'reference' => 'RMB-' . strtoupper(Str::random(10)),
                    'pret_id' => $pret->id,
                    'echeance_id' => $echeance->id,
                    'agent_id' => $admin->id,
                    'montant_paye' => $montant,
                    'date_paiement' => $echeance->date_prevue,
                    'mode_paiement' => collect(['especes', 'mobile_money'])->random(),
                    'reference_externe' => 'EXT-' . strtoupper(Str::random(8)),
                ]);

                // Mettre à jour l'échéance
                $echeance->update([
                    'montant_paye' => $montant,
                    'statut' => 'paye',
                    'date_paiement' => $echeance->date_prevue,
                ]);
            }
        }
    }
}
