<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembreMission extends Model
{
    protected $table = 'membres_mission';

    protected $fillable = [
        'mission_id',
        'user_id',
        'nom_externe',
        'structure_externe',
        'role_dans_mission',
        'est_chef_mission',
    ];

    protected function casts(): array
    {
        return ['est_chef_mission' => 'boolean'];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Retourne le nom affiché qu'il soit interne ou externe
    public function getNomAffichageAttribute(): string
    {
        if ($this->user) {
            return $this->user->nom_complet;
        }
        $label = $this->nom_externe ?? 'Inconnu';
        if ($this->structure_externe) {
            $label .= " ({$this->structure_externe})";
        }
        return $label;
    }
}
