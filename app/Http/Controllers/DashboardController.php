<?php

namespace App\Http\Controllers;

use App\Models\Echeance;
use App\Models\Membre;
use App\Models\Pret;
use App\Models\Remboursement;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ══════════════════════════════════════════
        //  KPI — Indicateurs clés
        // ══════════════════════════════════════════

        $total_membres = Membre::where('statut', 'actif')->count();

        $total_prets_actifs = Pret::whereIn('statut', ['decaisse', 'en_cours'])->count();

        $portefeuille_total = Pret::whereIn('statut', ['decaisse', 'en_cours', 'en_retard'])
            ->sum('montant_approuve');

        $prets_en_retard = Pret::where('statut', 'en_retard')->count();

        $prets_en_attente = Pret::where('statut', 'en_attente')->count();

        $remboursements_mois = Remboursement::whereYear('date_paiement', Carbon::now()->year)
            ->whereMonth('date_paiement', Carbon::now()->month)
            ->sum('montant_paye');

        // ══════════════════════════════════════════
        //  TABLEAUX — Données récentes
        // ══════════════════════════════════════════

        $prets_recents = Pret::with(['membre', 'produit'])
            ->latest()
            ->take(5)
            ->get();

        $echeances_a_venir = Echeance::with(['pret.membre'])
            ->whereNotIn('statut', ['paye'])
            ->where('date_prevue', '>=', Carbon::today())
            ->orderBy('date_prevue')
            ->take(5)
            ->get();

        // ══════════════════════════════════════════
        //  CHART 1 — Décaissements par mois (6 mois)
        // ══════════════════════════════════════════

        $moisLabels = [];
        $moisData   = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $moisLabels[] = $date->translatedFormat('M Y');

            $moisData[] = (float) Pret::whereIn('statut', [
                'decaisse', 'en_cours', 'en_retard', 'solde',
            ])
            ->whereYear('date_decaissement', $date->year)
            ->whereMonth('date_decaissement', $date->month)
            ->sum('montant_approuve');
        }

        $chart_mois = [
            'labels' => $moisLabels,
            'data'   => $moisData,
        ];

        // ══════════════════════════════════════════
        //  CHART 2 — Répartition des statuts de prêts
        // ══════════════════════════════════════════

        $statutsRaw = Pret::select('statut', DB::raw('count(*) as total'))
            ->groupBy('statut')
            ->pluck('total', 'statut')
            ->toArray();

        $statutsLabels = array_map(
            fn($s) => Pret::STATUTS[$s] ?? $s,
            array_keys($statutsRaw)
        );

        $chart_statuts = [
            'labels' => array_values($statutsLabels),
            'data'   => array_values($statutsRaw),
        ];

        // ══════════════════════════════════════════
        //  RENDU DE LA VUE
        // ══════════════════════════════════════════

        return view('dashboard.index', compact(
            'total_membres',
            'total_prets_actifs',
            'portefeuille_total',
            'prets_en_retard',
            'prets_en_attente',
            'remboursements_mois',
            'prets_recents',
            'echeances_a_venir',
            'chart_mois',
            'chart_statuts',
        ));
    }
}
