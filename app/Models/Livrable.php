<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Livrable extends Model
{
    protected $table    = 'livrables';
    protected $fillable = ['mission_id', 'description', 'ordre', 'statut'];

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function estValide(): bool { return $this->statut === 'valide'; }
    public function estSoumis(): bool { return $this->statut === 'soumis'; }
}
