<?php

namespace App\Http\Controllers;

use App\Http\Requests\PretRequest;
use App\Models\Membre;
use App\Models\ProduitFinancier;
use App\Models\Pret;
use App\Services\LoanService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PretController extends Controller
{
    public function __construct(protected LoanService $loanService)
    {
    }

    // ══════════════════════════════════════════
    //  INDEX
    // ══════════════════════════════════════════

    public function index(Request $request)
    {
        $query = Pret::with(['membre', 'produit', 'agent'])->latest();

        // Filtre statut
        if ($statut = $request->get('statut')) {
            $query->where('statut', $statut);
        }

        // Recherche membre
        if ($search = $request->get('search')) {
            $query->whereHas('membre', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('numero_membre', 'like', "%{$search}%");
            });
        }

        // Filtre période
        if ($debut = $request->get('date_debut')) {
            $query->where('date_demande', '>=', $debut);
        }
        if ($fin = $request->get('date_fin')) {
            $query->where('date_demande', '<=', $fin);
        }

        $prets = $query->paginate(15)->withQueryString();

        // Statistiques rapides (indépendantes du filtre)
        $stats = [
            'total'           => Pret::count(),
            'portefeuille'    => Pret::whereIn('statut', ['decaisse', 'en_cours', 'en_retard'])->sum('montant_approuve'),
            'en_attente'      => Pret::where('statut', 'en_attente')->count(),
            'en_retard'       => Pret::where('statut', 'en_retard')->count(),
        ];

        return view('prets.index', compact('prets', 'stats'));
    }

    // ══════════════════════════════════════════
    //  CREATE
    // ══════════════════════════════════════════

    public function create(Request $request)
    {
        $membres  = Membre::where('statut', 'actif')
                          ->orderBy('nom')->orderBy('prenom')
                          ->get(['id', 'nom', 'prenom', 'numero_membre']);

        $produits = ProduitFinancier::actif()
                          ->orderBy('nom')
                          ->get();

        // Pré-sélection depuis l'URL (ex: depuis la fiche membre)
        $membreId = $request->get('membre_id');

        return view('prets.create', compact('membres', 'produits', 'membreId'));
    }

    // ══════════════════════════════════════════
    //  STORE
    // ══════════════════════════════════════════

    public function store(PretRequest $request)
    {
        $produit = ProduitFinancier::findOrFail($request->produit_id);

        Pret::create([
            ...$request->validated(),
            'agent_id'      => auth()->id(),
            'date_demande'  => Carbon::today(),
            'statut'        => 'en_attente',
            'taux_interet'  => $produit->taux_interet,
        ]);

        return redirect()->route('prets.index')
            ->with('success', 'Demande de prêt enregistrée avec succès.');
    }

    // ══════════════════════════════════════════
    //  SHOW
    // ══════════════════════════════════════════

    public function show(Pret $pret)
    {
        $pret->load([
            'membre',
            'produit',
            'agent',
            'approbateur',
            'echeances',
            'remboursements.agent',
        ]);

        return view('prets.show', compact('pret'));
    }

    // ══════════════════════════════════════════
    //  APPROUVER  [role:admin]
    // ══════════════════════════════════════════

    public function approuver(Pret $pret, Request $request)
    {
        $produit = $pret->produit;

        $request->validate([
            'montant_approuve' => [
                'required', 'numeric',
                'min:' . $produit->montant_min,
                'max:' . $produit->montant_max,
            ],
        ], [
            'montant_approuve.required' => 'Le montant approuvé est obligatoire.',
            'montant_approuve.min'      => "Montant minimum : " . number_format($produit->montant_min, 0, ',', ' ') . ' FCFA.',
            'montant_approuve.max'      => "Montant maximum : " . number_format($produit->montant_max, 0, ',', ' ') . ' FCFA.',
        ]);

        if (! in_array($pret->statut, ['en_attente', 'en_instruction'])) {
            return back()->with('error', "Ce prêt ne peut pas être approuvé (statut actuel : {$pret->statut}).");
        }

        $pret->update([
            'statut'           => 'approuve',
            'montant_approuve' => $request->montant_approuve,
            'date_approbation' => Carbon::today(),
            'approuve_par'     => auth()->id(),
        ]);

        return redirect()->route('prets.show', $pret)
            ->with('success', 'Prêt approuvé avec succès.');
    }

    // ══════════════════════════════════════════
    //  REJETER  [role:admin]
    // ══════════════════════════════════════════

    public function rejeter(Pret $pret, Request $request)
    {
        $request->validate([
            'motif_rejet' => ['required', 'string', 'max:500'],
        ], [
            'motif_rejet.required' => 'Le motif de rejet est obligatoire.',
        ]);

        if (! in_array($pret->statut, ['en_attente', 'en_instruction', 'approuve'])) {
            return back()->with('error', "Ce prêt ne peut pas être rejeté.");
        }

        $pret->update([
            'statut'      => 'rejete',
            'motif_rejet' => $request->motif_rejet,
        ]);

        return redirect()->route('prets.show', $pret)
            ->with('success', 'Prêt rejeté.');
    }

    // ══════════════════════════════════════════
    //  DÉCAISSER  [role:admin]
    // ══════════════════════════════════════════

    public function decaisser(Pret $pret, Request $request)
    {
        $request->validate([
            'date_decaissement' => [
                'required', 'date',
                'after_or_equal:' . ($pret->date_approbation?->toDateString() ?? 'today'),
            ],
        ], [
            'date_decaissement.required'        => 'La date de décaissement est obligatoire.',
            'date_decaissement.after_or_equal'  => 'La date de décaissement doit être ≥ à la date d\'approbation.',
        ]);

        if ($pret->statut !== 'approuve') {
            return back()->with('error', "Seul un prêt approuvé peut être décaissé.");
        }

        DB::transaction(function () use ($pret, $request) {
            $pret->update([
                'statut'            => 'en_cours',
                'date_decaissement' => $request->date_decaissement,
            ]);

            // Génération de l'échéancier via LoanService
            $this->loanService->genererEcheances($pret->fresh());
        });

        return redirect()->route('prets.show', $pret)
            ->with('success', 'Prêt décaissé. L\'échéancier a été généré avec succès.');
    }

    // ══════════════════════════════════════════
    //  DESTROY
    // ══════════════════════════════════════════

    public function destroy(Pret $pret)
    {
        if (! in_array($pret->statut, ['en_attente', 'rejete', 'annule'])) {
            return back()->with('error', 'Impossible de supprimer un prêt actif.');
        }

        $pret->delete();

        return redirect()->route('prets.index')
            ->with('success', 'Prêt supprimé.');
    }
}
