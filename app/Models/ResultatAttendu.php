<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResultatAttendu extends Model
{
    protected $table    = 'resultats_attendus';
    protected $fillable = ['mission_id', 'description', 'ordre'];

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }
}
