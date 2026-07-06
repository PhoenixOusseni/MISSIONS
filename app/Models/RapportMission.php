<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RapportMission extends Model
{
    protected $table = 'rapports_mission';

    protected $fillable = [
        'mission_id',
        'redige_par',
        'date_soumission',
        'observations',
        'recommandations',
        'difficultes_rencontrees',
        'perspectives',
        'objectifs_atteints',
        'statut',
        'budget_total_reel',
    ];

    protected function casts(): array
    {
        return [
            'date_soumission'    => 'date',
            'budget_total_reel'  => 'decimal:2',
        ];
    }

    // -------------------------------------------------------------------------
    // Relations
    // -------------------------------------------------------------------------

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function redacteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'redige_par');
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function estValide(): bool { return $this->statut === 'valide'; }

    public function getObjectifsAtteintLabelAttribute(): string
    {
        return match ($this->objectifs_atteints) {
            'totalement'     => 'Totalement atteints',
            'partiellement'  => 'Partiellement atteints',
            'non_atteints'   => 'Non atteints',
            default          => '—',
        };
    }

    // Calcule l'écart global entre budget prévu et réel
    public function getEcartBudgetAttribute(): ?float
    {
        if ($this->budget_total_reel !== null && $this->mission) {
            return (float) $this->budget_total_reel
                 - (float) $this->mission->budget_total_previsionnel;
        }
        return null;
    }
}
