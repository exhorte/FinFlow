<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProduitFinancier extends Model
{
    use HasFactory;

    protected $table = 'produits_financiers';

    // ══════════════════════════════════════════
    //  PROPRIÉTÉS
    // ══════════════════════════════════════════

    protected $fillable = [
        'nom',
        'description',
        'taux_interet',
        'montant_min',
        'montant_max',
        'duree_min',
        'duree_max',
        'methode_calcul',
        'penalite_retard',
        'is_actif',
    ];

    protected function casts(): array
    {
        return [
            'taux_interet'    => 'decimal:2',
            'montant_min'     => 'decimal:2',
            'montant_max'     => 'decimal:2',
            'penalite_retard' => 'decimal:2',
            'is_actif'        => 'boolean',
        ];
    }

    // ══════════════════════════════════════════
    //  RELATIONS
    // ══════════════════════════════════════════

    /**
     * Prêts accordés sur ce produit.
     */
    public function prets()
    {
        return $this->hasMany(Pret::class, 'produit_id');
    }

    // ══════════════════════════════════════════
    //  SCOPES
    // ══════════════════════════════════════════

    /**
     * Produits disponibles (actifs uniquement).
     */
    public function scopeActif($query)
    {
        return $query->where('is_actif', true);
    }

    // ══════════════════════════════════════════
    //  HELPERS MÉTIER
    // ══════════════════════════════════════════

    /**
     * Taux mensuel calculé à partir du taux annuel en %.
     */
    public function tauxMensuel(): float
    {
        return (float) $this->taux_interet / 12 / 100;
    }

    /**
     * Calcule la mensualité pour un montant et une durée.
     *
     * @param float $montant      Capital emprunté en FCFA
     * @param int   $dureeEnMois  Nombre de mois de remboursement
     * @return float              Mensualité en FCFA
     */
    public function calculerMensualite(float $montant, int $dureeEnMois): float
    {
        $tauxMensuel = $this->tauxMensuel();

        if ($this->methode_calcul === 'degressif' && $tauxMensuel > 0) {
            // Annuités constantes (méthode dégressive)
            return $montant * $tauxMensuel / (1 - pow(1 + $tauxMensuel, -$dureeEnMois));
        }

        // Méthode linéaire : intérêts calculés sur le capital initial
        $interetsTotal = $montant * ((float) $this->taux_interet / 100) * ($dureeEnMois / 12);
        return ($montant + $interetsTotal) / $dureeEnMois;
    }
}
