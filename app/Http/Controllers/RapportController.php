<?php

namespace App\Http\Controllers;

use App\Models\Echeance;
use App\Models\Membre;
use App\Models\Pret;
use App\Models\ProduitFinancier;
use App\Models\Remboursement;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RapportController extends Controller
{
    protected $loanService;

    public function __construct(LoanService $loanService)
    {
        $this->loanService = $loanService;
    }

    public function index()
    {
        return view('rapports.index');
    }

    /**
     * Analyse du portefeuille de prêts.
     */
    public function portefeuille(Request $request)
    {
        // 1. KPI de base
        $encours_total = (float) Pret::whereIn('statut', ['decaisse', 'en_cours', 'en_retard'])->sum('montant_approuve');
        
        $par30 = $this->loanService->calculerPAR(30);
        $par60 = $this->loanService->calculerPAR(60);
        $par90 = $this->loanService->calculerPAR(90);

        // 2. Répartition par produit
        $par_produit = ProduitFinancier::withCount(['prets as nb_prets' => function($q) {
            $q->whereIn('statut', ['decaisse', 'en_cours', 'en_retard']);
        }])
        ->get()
        ->mapWithKeys(function($p) {
            $montant = (float) Pret::where('produit_id', $p->id)
                ->whereIn('statut', ['decaisse', 'en_cours', 'en_retard'])
                ->sum('montant_approuve');
            return [$p->nom => [
                'nb' => $p->nb_prets,
                'montant' => $montant
            ]];
        });

        // 3. Répartition par agent
        $par_agent = User::where('role', 'agent')
            ->get()
            ->map(function($agent) {
                $nb_membres = Membre::where('agent_id', $agent->id)->count();
                $prets_actifs = Pret::where('agent_id', $agent->id)
                    ->whereIn('statut', ['decaisse', 'en_cours', 'en_retard'])
                    ->get();
                
                $montant_attendu = 0;
                $montant_recouve = 0;

                // On calcule le taux de recouvrement sur les échéances passées
                $echeances = Echeance::whereIn('pret_id', $prets_actifs->pluck('id'))
                    ->where('date_prevue', '<=', now())
                    ->get();
                
                $montant_attendu = $echeances->sum('montant_total');
                $montant_recouve = $echeances->sum('montant_paye');
                
                $taux = $montant_attendu > 0 ? round(($montant_recouve / $montant_attendu) * 100, 2) : 100;

                return [
                    'nom' => $agent->name,
                    'membres' => $nb_membres,
                    'prets' => $prets_actifs->count(),
                    'taux' => $taux
                ];
            });

        return view('rapports.portefeuille', compact(
            'encours_total', 'par30', 'par60', 'par90', 'par_produit', 'par_agent'
        ));
    }

    /**
     * Liste détaillée des impayés groupés par ancienneté.
     */
    public function impayes()
    {
        $aujourdhui = now();

        $impayes = Pret::where('statut', 'en_retard')
            ->with(['membre', 'agent', 'echeances' => function($q) {
                $q->whereNotIn('statut', ['paye'])->where('date_prevue', '<', now());
            }])
            ->get()
            ->map(function($pret) use ($aujourdhui) {
                // On cherche l'échéance la plus ancienne non payée
                $oldest = $pret->echeances->sortBy('date_prevue')->first();
                $jours = $oldest ? $aujourdhui->diffInDays(Carbon::parse($oldest->date_prevue)) : 0;
                
                $montant_retard = $pret->echeances->sum(function($e) {
                    return $e->montant_total - $e->montant_paye;
                });

                return [
                    'pret' => $pret,
                    'jours' => $jours,
                    'montant_retard' => $montant_retard
                ];
            });

        $groupes = [
            '1-30' => $impayes->filter(fn($i) => $i['jours'] <= 30),
            '31-60' => $impayes->filter(fn($i) => $i['jours'] > 30 && $i['jours'] <= 60),
            '61-90' => $impayes->filter(fn($i) => $i['jours'] > 60 && $i['jours'] <= 90),
            'plus90' => $impayes->filter(fn($i) => $i['jours'] > 90),
        ];

        return view('rapports.impayes', compact('groupes'));
    }

    /**
     * Activité mensuelle sur les 12 derniers mois.
     */
    public function activite()
    {
        $labels = [];
        $data_decaisse = [];
        $data_rembourse = [];
        $data_membres = [];
        $tableau = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $mois = $date->format('m');
            $annee = $date->format('Y');
            $label = $date->translatedFormat('M Y');

            $decaisse = (float) Pret::whereMonth('date_decaissement', $mois)
                ->whereYear('date_decaissement', $annee)
                ->sum('montant_approuve');

            $rembourse = (float) Remboursement::whereMonth('date_paiement', $mois)
                ->whereYear('date_paiement', $annee)
                ->sum('montant_paye');

            $nouveaux_membres = Membre::whereMonth('created_at', $mois)
                ->whereYear('created_at', $annee)
                ->count();

            $nb_prets = Pret::whereMonth('date_approbation', $mois)
                ->whereYear('date_approbation', $annee)
                ->count();

            $labels[] = $label;
            $data_decaisse[] = $decaisse;
            $data_rembourse[] = $rembourse;
            $data_membres[] = $nouveaux_membres;

            $tableau[] = [
                'mois' => $label,
                'nb_prets' => $nb_prets,
                'decaisse' => $decaisse,
                'rembourse' => $rembourse,
                'membres' => $nouveaux_membres
            ];
        }

        return view('rapports.activite', compact('labels', 'data_decaisse', 'data_rembourse', 'data_membres', 'tableau'));
    }
}
