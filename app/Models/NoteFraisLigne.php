<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NoteFraisLigne extends Model
{
    protected $table = 'notes_frais_lignes';

    protected $fillable = [
        'note_frais_id',
        'budget_ligne_id',
        'libelle',
        'montant',
        'type_piece_justificative',
        'observation',
        'ordre',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
        ];
    }

    public function noteFrais(): BelongsTo
    {
        return $this->belongsTo(NoteFrais::class);
    }

    public function budgetLigne(): BelongsTo
    {
        return $this->belongsTo(BudgetLigne::class);
    }
}
