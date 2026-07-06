<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkflowValidation extends Model
{
    protected $table = 'workflow_validations';

    protected $fillable = [
        'mission_id',
        'validateur_id',
        'etape',
        'decision',
        'commentaire',
        'date_decision',
    ];

    protected function casts(): array
    {
        return ['date_decision' => 'datetime'];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validateur_id');
    }

    public function estValide(): bool          { return $this->decision === 'valide'; }
    public function estRejete(): bool          { return $this->decision === 'rejete'; }
    public function estEnRevision(): bool      { return $this->decision === 'renvoye_revision'; }

    // Labels lisibles
    public function getDecisionLabelAttribute(): string
    {
        return match ($this->decision) {
            'soumis'           => 'Soumis',
            'valide'           => 'Validé',
            'rejete'           => 'Rejeté',
            'renvoye_revision' => 'Renvoyé pour révision',
            default            => $this->decision,
        };
    }

    public function getEtapeLabelAttribute(): string
    {
        return match ($this->etape) {
            'soumission'           => 'Soumission initiale',
            'resoumission'         => 'Resoumission',
            'validation_comptable' => 'Validation Chef Comptable',
            'approbation_dg'       => 'Approbation DG',
            'emission_ordre'       => 'Émission ordre de mission',
            default                => $this->etape,
        };
    }
}
