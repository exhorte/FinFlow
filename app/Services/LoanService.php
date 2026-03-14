<?php

namespace App\Services;

use App\Models\Echeance;
use App\Models\Pret;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * LoanService — Service métier pour les calculs financiers de prêts.
 *
 * Responsabilités :
 *   - Calcul des tableaux d'amortissement (linéaire & dégressif)
 *   - Génération des échéances en base de données
 *   - Calcul du solde restant dû
 *   - Détection des retards et mise à jour des statuts
 *   - Calcul du PAR (Portfolio At Risk)
 */
class LoanService
{
    // ══════════════════════════════════════════════════════════════════
    //  CALCUL DU TABLEAU D'AMORTISSEMENT
    // ══════════════════════════════════════════════════════════════════

    /**
     * Génère le tableau d'amortissement complet d'un prêt.
     *
     * @param  float   $montant      Capital emprunté (FCFA)
     * @param  float   $taux_annuel  Taux d'intérêt annuel en % (ex: 15)
     * @param  int     $duree_mois   Nombre de mensualités
     * @param  string  $methode      'lineaire' ou 'degressif'
     * @param  Carbon  $date_debut   Date de la 1re échéance
     *
     * @return array  Tableau d'échéances, chaque ligne :
     *                [numero, date_prevue, capital_du, interet_du,
     *                 montant_total, capital_restant]
     */
    public function calculerAmortissement(
        float  $montant,
        float  $taux_annuel,
        int    $duree_mois,
        string $methode,
        Carbon $date_debut
    ): array {
        $echeances       = [];
        $capital_restant = $montant;

        // ── Taux périodique mensuel ──────────────────────────────────
        // r = taux_annuel% / 12 mois / 100 (passage en décimal)
        $r = $taux_annuel / 12 / 100;

        // ── Mensualité constante pour la méthode dégressive ──────────
        // Formule : M = C × r / (1 − (1+r)^−n)
        // Où C = capital, r = taux mensuel, n = durée en mois
        $mensualite_constante = 0.0;
        if ($methode === 'degressif' && $r > 0) {
            $mensualite_constante = $montant * $r / (1 - pow(1 + $r, -$duree_mois));
        }

        for ($i = 1; $i <= $duree_mois; $i++) {

            // Date de cette échéance : date_debut + (i-1) mois
            $date_echeance = $date_debut->copy()->addMonths($i - 1);

            if ($methode === 'lineaire') {
                // ── Méthode LINÉAIRE ────────────────────────────────
                //
                // Principal identique chaque mois :
                //   Cp = C / n
                //
                // Intérêt calculé sur le capital RESTANT :
                //   Ii = capital_restant × r
                //
                // Mensualité variable (décroissante) :
                //   Mi = Cp + Ii
                //
                $capital_du = round($montant / $duree_mois, 2);

                // Correction sur la dernière échéance pour absorber
                // les arrondis accumulés.
                if ($i === $duree_mois) {
                    $capital_du = round($capital_restant, 2);
                }

                $interet_du   = round($capital_restant * $r, 2);
                $montant_total = round($capital_du + $interet_du, 2);

            } else {
                // ── Méthode DÉGRESSIVE (annuités constantes) ────────
                //
                // Mensualité constante calculée avant la boucle :
                //   M = C × r / (1 − (1+r)^−n)
                //
                // Intérêt de la période i :
                //   Ii = capital_restant × r
                //
                // Part de capital remboursé à la période i :
                //   Ci = M − Ii
                //
                // La part de capital AUGMENTE chaque mois car le
                // capital restant (et donc les intérêts) diminue.
                //
                $interet_du = round($capital_restant * $r, 2);
                $capital_du = round($mensualite_constante - $interet_du, 2);

                // Correction dernière échéance
                if ($i === $duree_mois) {
                    $capital_du = round($capital_restant, 2);
                }

                $montant_total = round($capital_du + $interet_du, 2);
            }

            // Mise à jour du capital restant après remboursement
            $capital_restant = round($capital_restant - $capital_du, 2);

            $echeances[] = [
                'numero'          => $i,
                'date_prevue'     => $date_echeance->toDateString(),
                'capital_du'      => $capital_du,
                'interet_du'      => $interet_du,
                'montant_total'   => $montant_total,
                'capital_restant' => max(0, $capital_restant), // jamais négatif
            ];
        }

        return $echeances;
    }

    // ══════════════════════════════════════════════════════════════════
    //  GÉNÉRATION DES ÉCHÉANCES EN BASE DE DONNÉES
    // ══════════════════════════════════════════════════════════════════

    /**
     * Génère et persiste le tableau d'amortissement d'un prêt décaissé.
     *
     * Appelle calculerAmortissement() puis insère toutes les lignes
     * en une seule requête SQL via Echeance::insert().
     *
     * @param  Pret $pret  Le prêt doit avoir montant_approuve,
     *                     taux_interet, duree_mois, date_decaissement,
     *                     et un produit chargé (methode_calcul).
     *
     * @throws \InvalidArgumentException si date_decaissement est null.
     */
    public function genererEcheances(Pret $pret): void
    {
        if (! $pret->date_decaissement) {
            throw new \InvalidArgumentException(
                "Le prêt {$pret->reference} n'a pas de date de décaissement."
            );
        }

        // 1re échéance = 1 mois après le décaissement
        $date_debut = Carbon::parse($pret->date_decaissement)->copy()->addMonth();

        // Récupérer la méthode de calcul depuis le produit financier
        $methode = $pret->produit?->methode_calcul ?? 'degressif';

        // Calcul du tableau d'amortissement
        $tableau = $this->calculerAmortissement(
            montant:      (float) $pret->montant_approuve,
            taux_annuel:  (float) $pret->taux_interet,
            duree_mois:   $pret->duree_mois,
            methode:      $methode,
            date_debut:   $date_debut,
        );

        $now = now();

        // Préparer les lignes à insérer
        $rows = array_map(function (array $ech) use ($pret, $now) {
            return [
                'pret_id'          => $pret->id,
                'numero_echeance'  => $ech['numero'],
                'date_prevue'      => $ech['date_prevue'],
                'capital_du'       => $ech['capital_du'],
                'interet_du'       => $ech['interet_du'],
                'penalite'         => 0.00,
                'montant_total'    => $ech['montant_total'],
                'montant_paye'     => 0.00,
                'statut'           => 'en_attente',
                'date_paiement'    => null,
                'created_at'       => $now,
                'updated_at'       => $now,
            ];
        }, $tableau);

        // Suppression des éventuelles échéances existantes (re-génération)
        Echeance::where('pret_id', $pret->id)->delete();

        // Insertion en masse (une seule requête SQL)
        Echeance::insert($rows);

        // Mise à jour de la date d'échéance finale sur le prêt
        $derniere     = end($tableau);
        $dateFinale   = Carbon::parse($derniere['date_prevue']);

        $pret->update(['date_echeance_finale' => $dateFinale->toDateString()]);
    }

    // ══════════════════════════════════════════════════════════════════
    //  CALCUL DU SOLDE RESTANT DÛ
    // ══════════════════════════════════════════════════════════════════

    /**
     * Calcule le capital restant dû pour un prêt.
     *
     * Solde = montant_approuvé − Σ(remboursements.montant_paye)
     *
     * @param  Pret  $pret  Les remboursements doivent être chargés.
     * @return float        Solde en FCFA, jamais négatif.
     */
    public function calculerSoldeRestant(Pret $pret): float
    {
        $totalPaye = $pret->remboursements->sum('montant_paye');
        return max(0.0, (float) $pret->montant_approuve - (float) $totalPaye);
    }

    // ══════════════════════════════════════════════════════════════════
    //  CALCUL DU PAR (Portfolio At Risk)
    // ══════════════════════════════════════════════════════════════════

    /**
     * Calcule le taux du Portfolio At Risk (PAR) pour un seuil de retard donné.
     *
     * Le PAR-n% représente la proportion du portefeuille dont au moins
     * une échéance est impayée depuis plus de $jours jours.
     *
     * Formule : PAR = (Encours prêts à risque / Encours total) × 100
     *
     * @param  int   $jours  Seuil en jours (ex: 30 pour PAR-30)
     * @return float         Pourcentage (0 à 100), arrondi à 2 décimales.
     */
    public function calculerPAR(int $jours = 30): float
    {
        // Portefeuille total des prêts actifs
        $portefeuille_total = (float) Pret::whereIn('statut', [
            'decaisse', 'en_cours', 'en_retard',
        ])->sum('montant_approuve');

        if ($portefeuille_total <= 0) {
            return 0.0;
        }

        // Date seuil : une échéance est "en retard significatif"
        // si elle est impayée depuis plus de $jours jours
        $date_seuil = Carbon::today()->subDays($jours);

        // IDs des prêts ayant au moins une échéance en retard > $jours
        $pret_ids_a_risque = Echeance::whereNotIn('statut', ['paye'])
            ->where('date_prevue', '<=', $date_seuil)
            ->distinct()
            ->pluck('pret_id');

        // Encours de ces prêts à risque
        $portefeuille_PAR = (float) Pret::whereIn('id', $pret_ids_a_risque)
            ->whereIn('statut', ['decaisse', 'en_cours', 'en_retard'])
            ->sum('montant_approuve');

        return round(($portefeuille_PAR / $portefeuille_total) * 100, 2);
    }

    // ══════════════════════════════════════════════════════════════════
    //  DÉTECTION ET MISE À JOUR DES RETARDS
    // ══════════════════════════════════════════════════════════════════

    /**
     * Détecte les échéances échues non payées et met à jour leurs statuts.
     *
     * Algorithme :
     *   1. Récupère toutes les échéances dont date_prevue < aujourd'hui
     *      et statut ≠ 'paye'
     *   2. Passe leur statut à 'en_retard'
     *   3. Met à jour le statut du prêt parent à 'en_retard'
     *      (uniquement si le prêt est en cours / décaissé)
     *   4. Retourne le nombre d'échéances mises à jour
     *
     * @return int  Nombre d'échéances passées en retard.
     */
    public function detecterRetards(): int
    {
        $aujourd_hui = Carbon::today();

        // ── Étape 1 : Identifier les échéances en retard ─────────────
        $echeancesEnRetard = Echeance::whereNotIn('statut', ['paye'])
            ->where('date_prevue', '<', $aujourd_hui)
            ->get();

        if ($echeancesEnRetard->isEmpty()) {
            return 0;
        }

        $pretIds = $echeancesEnRetard->pluck('pret_id')->unique()->values();

        // ── Étape 2 : Mettre à jour les échéances en retard ──────────
        DB::transaction(function () use ($echeancesEnRetard, $pretIds, $aujourd_hui) {

            // Mise à jour en masse des échéances
            Echeance::whereIn('id', $echeancesEnRetard->pluck('id'))
                ->whereNotIn('statut', ['paye'])
                ->update([
                    'statut'     => 'en_retard',
                    'updated_at' => now(),
                ]);

            // ── Étape 3 : Mettre à jour les prêts concernés ──────────
            // On ne passe en 'en_retard' que les prêts actifs
            // (décaissés ou en cours) — pas les prêts déjà soldés,
            // annulés ou rejetés.
            Pret::whereIn('id', $pretIds)
                ->whereIn('statut', ['decaisse', 'en_cours'])
                ->update([
                    'statut'     => 'en_retard',
                    'updated_at' => now(),
                ]);
        });

        return $echeancesEnRetard->count();
    }
}
