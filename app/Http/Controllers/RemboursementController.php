<?php

namespace App\Http\Controllers;

use App\Http\Requests\RemboursementRequest;
use App\Models\Echeance;
use App\Models\Pret;
use App\Models\Remboursement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RemboursementController extends Controller
{
    /**
     * Liste tous les remboursements.
     */
    public function index(Request $request)
    {
        $query = Remboursement::with(['pret.membre', 'agent'])->latest();

        if ($search = $request->get('search')) {
            $query->where('reference', 'like', "%{$search}%")
                  ->orWhereHas('pret.membre', function ($q) use ($search) {
                      $q->where('nom', 'like', "%{$search}%")
                        ->orWhere('prenom', 'like', "%{$search}%")
                        ->orWhere('numero_membre', 'like', "%{$search}%");
                  });
        }

        if ($mode = $request->get('mode')) {
            $query->where('mode_paiement', $mode);
        }

        $remboursements = $query->paginate(15)->withQueryString();

        return view('remboursements.index', compact('remboursements'));
    }

    /**
     * Formulaire de nouveau remboursement.
     */
    public function create(Request $request)
    {
        $pretId = $request->get('pret_id');
        $prets = Pret::whereIn('statut', ['en_cours', 'en_retard', 'decaisse'])
                     ->with('membre')
                     ->get();

        $selectedPret = null;
        $montantSuggere = 0;

        if ($pretId) {
            $selectedPret = Pret::with('echeances')->findOrFail($pretId);
            // Suggérer le montant de la prochaine échéance impayée
            $prochaine = $selectedPret->echeances()
                ->where('statut', '!=', 'paye')
                ->orderBy('numero_echeance')
                ->first();

            if ($prochaine) {
                $montantSuggere = $prochaine->montant_total - $prochaine->montant_paye;
            }
        }

        return view('remboursements.create', compact('prets', 'selectedPret', 'montantSuggere'));
    }

    /**
     * Enregistre un remboursement et met à jour les échéances.
     */
    public function store(RemboursementRequest $request)
    {
        $pret = Pret::lockForUpdate()->findOrFail($request->pret_id);

        if (in_array($pret->statut, ['solde', 'annule', 'rejete'])) {
            return back()->with('error', 'Impossible d\'effectuer un paiement sur un prêt ' . $pret->statut . '.');
        }

        return DB::transaction(function () use ($request, $pret) {
            $montantPayeOriginal = (float) $request->montant_paye;
            $montantRestant = $montantPayeOriginal;

            // 1. Créer l'entrée Remboursement
            $remboursement = Remboursement::create([
                'pret_id'            => $pret->id,
                'agent_id'           => auth()->id(),
                'montant_paye'       => $montantPayeOriginal,
                'date_paiement'      => $request->date_paiement,
                'mode_paiement'      => $request->mode_paiement,
                'reference_externe'  => $request->reference_externe,
                'note'               => $request->note,
            ]);

            // 2. Répartir sur les échéances (par ordre chronologique)
            $echeances = $pret->echeances()
                ->where('statut', '!=', 'paye')
                ->orderBy('numero_echeance')
                ->get();

            foreach ($echeances as $ech) {
                if ($montantRestant <= 0) break;

                $resteSurEcheance = $ech->montant_total - $ech->montant_paye;

                if ($montantRestant >= $resteSurEcheance) {
                    // On solde cette échéance
                    $ech->update([
                        'montant_paye'  => $ech->montant_total,
                        'statut'        => 'paye',
                        'date_paiement' => $request->date_paiement,
                    ]);
                    $montantRestant -= $resteSurEcheance;
                } else {
                    // On paie partiellement cette échéance
                    $ech->update([
                        'montant_paye'  => $ech->montant_paye + $montantRestant,
                        'statut'        => 'partiel',
                    ]);
                    $montantRestant = 0;
                }
            }

            // 3. Vérifier si le prêt est totalement soldé
            $totalDu = $pret->echeances()->sum('montant_total');
            $totalPaye = $pret->echeances()->sum('montant_paye');

            if ($totalPaye >= $totalDu) {
                $pret->update(['statut' => 'solde']);
            } elseif ($pret->statut === 'en_retard') {
                // Vérifier s'il reste des échéances en retard
                $hasRetard = $pret->echeances()->where('statut', 'en_retard')->exists();
                if (!$hasRetard) {
                    $pret->update(['statut' => 'en_cours']);
                }
            }

            return redirect()->route('prets.show', $pret->getKey())
                ->with('success', 'Paiement de ' . number_format($montantPayeOriginal, 0, ',', ' ') . ' FCFA enregistré.');
        });
    }

    /**
     * Détails d'un remboursement (Reçu).
     */
    public function show(Remboursement $remboursement)
    {
        $remboursement->load(['pret.membre', 'agent']);
        return view('remboursements.show', compact('remboursement'));
    }
}
