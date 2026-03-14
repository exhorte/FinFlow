<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Membre extends Model
{
    use HasFactory;

    protected $table = 'membres';

    // ══════════════════════════════════════════
    //  PROPRIÉTÉS
    // ══════════════════════════════════════════

    protected $fillable = [
        'numero_membre',
        'user_id',
        'nom',
        'prenom',
        'telephone',
        'adresse',
        'piece_identite',
        'date_naissance',
        'genre',
        'statut',
        'agent_id',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
        ];
    }

    // ══════════════════════════════════════════
    //  BOOT — Génération automatique du numéro membre
    // ══════════════════════════════════════════

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Membre $membre) {
            if (empty($membre->numero_membre)) {
                $annee   = now()->year;
                $dernier = static::whereYear('created_at', $annee)->count() + 1;
                $membre->numero_membre = 'MBR-' . $annee . '-' . str_pad($dernier, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    // ══════════════════════════════════════════
    //  ACCESSEURS
    // ══════════════════════════════════════════

    /**
     * Prénom + Nom en un seul attribut.
     */
    public function getNomCompletAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    // ══════════════════════════════════════════
    //  MÉTHODES MÉTIER
    // ══════════════════════════════════════════

    /**
     * Nombre de prêts actuellement actifs (décaissés ou en cours).
     */
    public function nombrePretsActifs(): int
    {
        return $this->prets()
                    ->whereIn('statut', ['decaisse', 'en_cours', 'en_retard'])
                    ->count();
    }

    // ══════════════════════════════════════════
    //  RELATIONS
    // ══════════════════════════════════════════

    /**
     * Compte utilisateur lié à ce membre.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Agent responsable du suivi de ce membre.
     */
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    /**
     * Tous les prêts de ce membre.
     */
    public function prets()
    {
        return $this->hasMany(Pret::class, 'membre_id');
    }

    // ══════════════════════════════════════════
    //  SCOPES
    // ══════════════════════════════════════════

    public function scopeActif($query)
    {
        return $query->where('statut', 'actif');
    }

    public function scopeParAgent($query, int $agentId)
    {
        return $query->where('agent_id', $agentId);
    }
}
