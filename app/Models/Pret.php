<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pret extends Model
{
    use HasFactory;

    protected $table = 'prets';

    // ══════════════════════════════════════════
    //  PROPRIÉTÉS
    // ══════════════════════════════════════════

    protected $fillable = [
        'reference',
        'membre_id',
        'produit_id',
        'agent_id',
        'montant_demande',
        'montant_approuve',
        'duree_mois',
        'taux_interet',
        'date_demande',
        'date_approbation',
        'date_decaissement',
        'date_echeance_finale',
        'motif',
        'motif_rejet',
        'statut',
        'approuve_par',
    ];

    protected function casts(): array
    {
        return [
            // Dates
            'date_demande'          => 'date',
            'date_approbation'      => 'date',
            'date_decaissement'     => 'date',
            'date_echeance_finale'  => 'date',
            // Décimaux
            'montant_demande'       => 'decimal:2',
            'montant_approuve'      => 'decimal:2',
            'taux_interet'          => 'decimal:2',
        ];
    }

    /** Libellés lisibles pour chaque statut */
    const STATUTS = [
        'en_attente'    => 'En attente',
        'en_instruction'=> 'En instruction',
        'approuve'      => 'Approuvé',
        'rejete'        => 'Rejeté',
        'decaisse'      => 'Décaissé',
        'en_cours'      => 'En cours',
        'en_retard'     => 'En retard',
        'solde'         => 'Soldé',
        'annule'        => 'Annulé',
    ];

    /** Classes Bootstrap associées à chaque statut */
    const STATUTS_BADGES = [
        'en_attente'    => 'secondary',
        'en_instruction'=> 'info',
        'approuve'      => 'primary',
        'rejete'        => 'danger',
        'decaisse'      => 'warning',
        'en_cours'      => 'success',
        'en_retard'     => 'danger',
        'solde'         => 'dark',
        'annule'        => 'secondary',
    ];

    // ══════════════════════════════════════════
    //  BOOT — Génération automatique de la référence
    // ══════════════════════════════════════════

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Pret $pret) {
            if (empty($pret->reference)) {
                $annee   = now()->year;
                $dernier = static::whereYear('created_at', $annee)->count() + 1;
                $pret->reference = 'PRE-' . $annee . '-' . str_pad($dernier, 4, '0', STR_PAD_LEFT);
            }

            // Date de demande = aujourd'hui si non précisée
            if (empty($pret->date_demande)) {
                $pret->date_demande = \Illuminate\Support\Carbon::today()->toDateString();
            }
        });
    }

    // ══════════════════════════════════════════
    //  ACCESSEURS
    // ══════════════════════════════════════════

    /**
     * Montant restant à rembourser (montant approuvé – total déjà payé).
     */
    public function getMontantRestantAttribute(): float
    {
        $totalPaye = $this->remboursements()->sum('montant_paye');
        return max(0, (float) $this->montant_approuve - (float) $totalPaye);
    }

    /**
     * Pourcentage de remboursement arrondi à 1 décimale.
     */
    public function getProgressionAttribute(): float
    {
        if (! $this->montant_approuve || (float) $this->montant_approuve == 0) {
            return 0.0;
        }
        $totalPaye = (float) $this->remboursements()->sum('montant_paye');
        return round(($totalPaye / (float) $this->montant_approuve) * 100, 1);
    }

    /**
     * Libellé lisible du statut courant.
     */
    public function getStatutLabelAttribute(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    /**
     * Classe Bootstrap badge du statut courant.
     */
    public function getStatutBadgeAttribute(): string
    {
        return self::STATUTS_BADGES[$this->statut] ?? 'secondary';
    }

    // ══════════════════════════════════════════
    //  RELATIONS
    // ══════════════════════════════════════════

    public function membre()
    {
        return $this->belongsTo(Membre::class, 'membre_id');
    }

    public function produit()
    {
        return $this->belongsTo(ProduitFinancier::class, 'produit_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function approbateur()
    {
        return $this->belongsTo(User::class, 'approuve_par');
    }

    public function echeances()
    {
        return $this->hasMany(Echeance::class, 'pret_id')->orderBy('numero_echeance');
    }

    public function remboursements()
    {
        return $this->hasMany(Remboursement::class, 'pret_id')->orderByDesc('date_paiement');
    }

    // ══════════════════════════════════════════
    //  SCOPES
    // ══════════════════════════════════════════

    public function scopeActifs($query)
    {
        return $query->whereIn('statut', ['decaisse', 'en_cours', 'en_retard']);
    }

    public function scopeEnRetard($query)
    {
        return $query->where('statut', 'en_retard');
    }

    public function scopeParAgent($query, int $agentId)
    {
        return $query->where('agent_id', $agentId);
    }
}
