<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class FichierMission extends Model
{
    protected $table = 'fichiers_mission';

    protected $fillable = [
        'mission_id',
        'type_fichier',
        'nom_original',
        'nom_stockage',
        'chemin',
        'taille_octets',
        'mime_type',
        'version',
        'uploaded_by',
    ];

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function uploadeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getTailleFormateeAttribute(): string
    {
        $octets = $this->taille_octets ?? 0;
        foreach (['o', 'Ko', 'Mo', 'Go'] as $unite) {
            if ($octets < 1024) return round($octets, 2) . ' ' . $unite;
            $octets /= 1024;
        }
        return round($octets, 2) . ' To';
    }

    public function getUrlAttribute(): string
    {
        return Storage::url($this->chemin);
    }

    public function isTdr(): bool    { return $this->type_fichier === 'tdr'; }
    public function isBudget(): bool { return $this->type_fichier === 'budget'; }
}
