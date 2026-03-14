<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Remboursement extends Model
{
    use HasFactory;

    protected $table = 'remboursements';

    // ══════════════════════════════════════════
    //  PROPRIÉTÉS
    // ══════════════════════════════════════════

    protected $fillable = [
        'reference',
        'pret_id',
        'echeance_id',
        'agent_id',
        'montant_paye',
        'date_paiement',
        'mode_paiement',
        'reference_externe',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'date_paiement' => 'datetime',
            'montant_paye'  => 'decimal:2',
        ];
    }

    /** Libellés lisibles des modes de paiement */
    const MODES_PAIEMENT = [
        'especes'      => 'Espèces',
        'virement'     => 'Virement bancaire',
        'mobile_money' => 'Mobile Money',
        'cheque'       => 'Chèque',
    ];

    // ══════════════════════════════════════════
    //  BOOT — Génération automatique de la référence
    // ══════════════════════════════════════════

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Remboursement $remboursement) {
            if (empty($remboursement->reference)) {
                $annee   = now()->year;
                $dernier = static::whereYear('created_at', $annee)->count() + 1;
                $remboursement->reference = 'RMB-' . $annee . '-' . str_pad($dernier, 4, '0', STR_PAD_LEFT);
            }

            // Horodatage précis si non fourni
            if (empty($remboursement->date_paiement)) {
                $remboursement->date_paiement = \Illuminate\Support\Carbon::now();
            }
        });
    }

    // ══════════════════════════════════════════
    //  ACCESSEURS
    // ══════════════════════════════════════════

    /**
     * Libellé lisible du mode de paiement.
     */
    public function getModePaiementLabelAttribute(): string
    {
        return self::MODES_PAIEMENT[$this->mode_paiement] ?? $this->mode_paiement;
    }

    // ══════════════════════════════════════════
    //  RELATIONS
    // ══════════════════════════════════════════

    public function pret()
    {
        return $this->belongsTo(Pret::class, 'pret_id');
    }

    public function echeance()
    {
        return $this->belongsTo(Echeance::class, 'echeance_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    // ══════════════════════════════════════════
    //  SCOPES
    // ══════════════════════════════════════════

    public function scopeParMode($query, string $mode)
    {
        return $query->where('mode_paiement', $mode);
    }

    public function scopeAujourdhui($query)
    {
        return $query->whereDate('date_paiement', today());
    }
}
