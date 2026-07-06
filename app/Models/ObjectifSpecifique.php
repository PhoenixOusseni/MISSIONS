<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ObjectifSpecifique extends Model
{
    protected $table    = 'objectifs_specifiques';
    protected $fillable = ['mission_id', 'description', 'ordre'];

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }
}
