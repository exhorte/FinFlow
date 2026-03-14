<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

class Echeance extends Model
{
    use HasFactory;

    protected $table = 'echeances';

    // ══════════════════════════════════════════
    //  PROPRIÉTÉS
    // ══════════════════════════════════════════

    protected $fillable = [
        'pret_id',
        'numero_echeance',
        'date_prevue',
        'capital_du',
        'interet_du',
        'penalite',
        'montant_total',
        'montant_paye',
        'statut',
        'date_paiement',
    ];

    protected function casts(): array
    {
        return [
            'date_prevue'    => 'date',
            'date_paiement'  => 'date',
            'capital_du'     => 'decimal:2',
            'interet_du'     => 'decimal:2',
            'penalite'       => 'decimal:2',
            'montant_total'  => 'decimal:2',
            'montant_paye'   => 'decimal:2',
        ];
    }

    // ══════════════════════════════════════════
    //  MÉTHODES MÉTIER
    // ══════════════════════════════════════════

    /**
     * Retourne true si l'échéance est dépassée et non entièrement payée.
     */
    public function estEnRetard(): bool
    {
        $datePrevue = $this->date_prevue instanceof Carbon
            ? $this->date_prevue
            : Carbon::parse($this->date_prevue);

        return $datePrevue->lt(Carbon::today())
            && $this->statut !== 'paye';
    }

    /**
     * Montant restant à payer sur cette échéance.
     */
    public function resteAPayer(): float
    {
        return max(0, (float) $this->montant_total - (float) $this->montant_paye);
    }

    // ══════════════════════════════════════════
    //  ACCESSEURS
    // ══════════════════════════════════════════

    /**
     * Libellé lisible du statut.
     */
    public function getStatutLabelAttribute(): string
    {
        return match ($this->statut) {
            'en_attente' => 'En attente',
            'paye'       => 'Payé',
            'partiel'    => 'Partiel',
            'en_retard'  => 'En retard',
            default      => $this->statut,
        };
    }

    /**
     * Classe Bootstrap badge du statut.
     */
    public function getStatutBadgeAttribute(): string
    {
        return match ($this->statut) {
            'paye'       => 'success',
            'partiel'    => 'warning',
            'en_retard'  => 'danger',
            default      => 'secondary',
        };
    }

    // ══════════════════════════════════════════
    //  RELATIONS
    // ══════════════════════════════════════════

    public function pret()
    {
        return $this->belongsTo(Pret::class, 'pret_id');
    }

    public function remboursements()
    {
        return $this->hasMany(Remboursement::class, 'echeance_id')->orderByDesc('date_paiement');
    }

    // ══════════════════════════════════════════
    //  SCOPES
    // ══════════════════════════════════════════

    public function scopeEnRetard($query)
    {
        return $query->where('statut', 'en_retard');
    }

    public function scopeNonPayees($query)
    {
        return $query->whereIn('statut', ['en_attente', 'partiel', 'en_retard']);
    }
}
