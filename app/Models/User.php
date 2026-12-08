<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'email',
        'password',
        'telephone',
        'poste',
        'direction',
        'role',
        'is_active',
        'avatar',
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

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    public function getNomCompletAttribute(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    // Compatibilité avec les composants Laravel qui attendent `name`
    public function getNameAttribute(): string
    {
        return $this->nom_complet;
    }

    // -------------------------------------------------------------------------
    // Role helpers
    // -------------------------------------------------------------------------

    public function isAgent(): bool         { return $this->role === 'agent'; }
    public function isChefComptable(): bool { return $this->role === 'chef_comptable'; }
    public function isRaf(): bool           { return $this->role === 'raf'; }
    public function isDG(): bool            { return $this->role === 'dg'; }
    public function isAgentComptable(): bool{ return $this->role === 'agent_comptable'; }
    public function isAdmin(): bool         { return $this->role === 'admin'; }
    public function isRh(): bool            { return $this->role === 'rh'; }

    public function getLibelleRoleAttribute(): string
    {
        return match ($this->role) {
            'admin'           => 'Administrateur',
            'dg'              => 'Directeur Général',
            'chef_comptable'  => 'Chef Comptable',
            'agent_comptable' => 'Agent Comptable',
            'raf'             => 'RAF',
            'rh'              => 'RH',
            default           => 'Agent',
        };
    }

    public function peutValider(): bool
    {
        return in_array($this->role, ['raf', 'agent_comptable', 'dg', 'admin']);
    }

    // -------------------------------------------------------------------------
    // Relations — missions
    // -------------------------------------------------------------------------

    public function missionsDeposees(): HasMany
    {
        return $this->hasMany(Mission::class, 'demandeur_id');
    }

    public function demandesPersonnel(): HasMany
    {
        return $this->hasMany(DemandePersonnel::class, 'demandeur_id');
    }

    public function missionsValideesComptable(): HasMany
    {
        return $this->hasMany(Mission::class, 'validateur_comptable_id');
    }

    public function missionsApprouvesDG(): HasMany
    {
        return $this->hasMany(Mission::class, 'approbateur_dg_id');
    }

    public function ordresEmis(): HasMany
    {
        return $this->hasMany(OrdreMission::class, 'genere_par');
    }

    // -------------------------------------------------------------------------
    // Relations — autres
    // -------------------------------------------------------------------------

    public function participations(): HasMany
    {
        return $this->hasMany(MembreMission::class);
    }

    public function validations(): HasMany
    {
        return $this->hasMany(WorkflowValidation::class, 'validateur_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(MissionNotification::class);
    }

    public function notificationsNonLues(): HasMany
    {
        return $this->hasMany(MissionNotification::class)->where('lu', false);
    }
}
