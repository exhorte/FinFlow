<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // ══════════════════════════════════════════
    //  PROPRIÉTÉS
    // ══════════════════════════════════════════

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // ══════════════════════════════════════════
    //  HELPERS DE RÔLE
    // ══════════════════════════════════════════

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAgent(): bool
    {
        return $this->role === 'agent';
    }

    public function isMembre(): bool
    {
        return $this->role === 'membre';
    }

    // ══════════════════════════════════════════
    //  RELATIONS
    // ══════════════════════════════════════════

    /**
     * Compte membre associé à cet utilisateur (espace personnel du membre).
     */
    public function membre()
    {
        return $this->hasOne(Membre::class, 'user_id');
    }

    /**
     * Membres dont cet utilisateur (agent) est responsable du suivi.
     */
    public function membresGeres()
    {
        return $this->hasMany(Membre::class, 'agent_id');
    }

    /**
     * Prêts traités / instruits par cet agent.
     */
    public function prets()
    {
        return $this->hasMany(Pret::class, 'agent_id');
    }
}
