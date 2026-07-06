<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdreMission extends Model
{
    protected $table = 'ordres_mission';

    protected $fillable = [
        'mission_id',
        'numero_ordre',
        'genere_par',
        'date_emission',
        'numero_vehicule',
        'chauffeur',
        'equipe',
        'date_impression',
        'nb_impressions',
        'contenu_html',
    ];

    protected function casts(): array
    {
        return [
            'date_emission'   => 'date',
            'date_impression' => 'datetime',
            'equipe'          => 'array',
        ];
    }

    // -------------------------------------------------------------------------
    // Boot — numérotation automatique
    // -------------------------------------------------------------------------

    protected static function booted(): void
    {
        static::creating(function (OrdreMission $ordre) {
            if (empty($ordre->numero_ordre)) {
                $annee   = now()->year;
                $dernier = static::whereYear('created_at', $annee)->count() + 1;
                $ordre->numero_ordre = sprintf('OM-%d-%05d', $annee, $dernier);
            }
        });
    }

    // -------------------------------------------------------------------------
    // Relations
    // -------------------------------------------------------------------------

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function generePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'genere_par');
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function enregistrerImpression(): void
    {
        $this->increment('nb_impressions');
        $this->update(['date_impression' => now()]);
    }
}
