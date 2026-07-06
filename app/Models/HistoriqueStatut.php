<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriqueStatut extends Model
{
    protected $table = 'historique_statuts';

    public $timestamps = false; // utilise uniquement created_at

    protected $fillable = [
        'mission_id',
        'modifie_par',
        'ancien_statut',
        'nouveau_statut',
        'commentaire',
    ];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function modificateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'modifie_par');
    }

    // Labels lisibles pour affichage timeline
    public static function labelStatut(string $statut): string
    {
        return match ($statut) {
            'brouillon'          => 'Brouillon',
            'soumise'            => 'Soumise — En attente DG',
            'en_revision'        => 'Renvoyée en révision',
            'validee_comptable'  => 'Validée (Comptable)',
            'rejetee_comptable'  => 'Rejetée (Comptable)',
            'approuvee_dg'       => 'Approuvée par le DG',
            'rejetee_dg'         => 'Rejetée par le DG',
            'validee_raf'        => 'Validée par le RAF / Agent Comptable',
            'rejetee_raf'        => 'Rejetée par le RAF / Agent Comptable',
            'ordre_emis'         => 'Ordre de mission émis',
            'en_cours'           => 'En cours',
            'terminee'           => 'Terminée',
            'annulee'            => 'Annulée',
            default              => $statut,
        };
    }
}
