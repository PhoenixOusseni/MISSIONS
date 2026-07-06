<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActiviteMission extends Model
{
    protected $table    = 'activites_mission';
    protected $fillable = ['mission_id', 'description', 'ordre'];

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }
}
