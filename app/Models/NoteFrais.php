<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NoteFrais extends Model
{
    protected $table = 'notes_frais';

    protected $fillable = [
        'mission_id',
        'creee_par',
        'date_note',
        'avance_recue',
        'justifie_le',
        'reversement_fait_le',
    ];

    protected function casts(): array
    {
        return [
            'date_note'             => 'date',
            'justifie_le'           => 'date',
            'reversement_fait_le'   => 'date',
            'avance_recue'          => 'decimal:2',
        ];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creee_par');
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(NoteFraisLigne::class)->orderBy('ordre');
    }

    public function getTotalJustifieAttribute(): float
    {
        return (float) $this->lignes->sum('montant');
    }

    public function getResteAttribute(): float
    {
        return (float) $this->avance_recue - $this->total_justifie;
    }
}
