<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetLigne extends Model
{
    protected $table = 'budget_lignes';

    protected $fillable = [
        'mission_id',
        'poste',
        'categorie',
        'quantite',
        'nbr_jour',
        'cout_unitaire',
        'montant_previsionnel',
        'montant_reel',
        'devise',
        'commentaire_dg',
    ];

    protected function casts(): array
    {
        return [
            'quantite'             => 'decimal:2',
            'cout_unitaire'        => 'decimal:2',
            'montant_previsionnel' => 'decimal:2',
            'montant_reel'         => 'decimal:2',
        ];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    // Calcule le montant prévisionnel si non saisi (quantité × coût unitaire)
    public function getMontantCalculeAttribute(): float
    {
        if ($this->cout_unitaire && $this->quantite) {
            return (float) $this->quantite * (float) $this->cout_unitaire;
        }
        return (float) ($this->montant_previsionnel ?? 0);
    }

    public function getEcartAttribute(): ?float
    {
        if ($this->montant_reel !== null) {
            return (float) $this->montant_reel - (float) $this->montant_previsionnel;
        }
        return null;
    }
}
