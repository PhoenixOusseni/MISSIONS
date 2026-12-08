<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DemandePersonnel extends Model
{
    protected $table = 'demandes_personnel';

    public const TYPES_CONGE = [
        'annuel'       => 'Congé annuel',
        'permission'   => 'Permission exceptionnelle',
        'maladie'      => 'Maladie',
        'recuperation' => 'Récupération',
        'sans_solde'   => 'Congé sans solde',
    ];

    public const LIBELLES_CONGE = [
        'annuel'       => 'Congé annuel',
        'permission'   => 'Permission exceptionnelle',
        'maladie'      => 'Maladie',
        'recuperation' => 'Récupération',
        'sans_solde'   => 'Congé sans solde',
        'maternite'    => 'Congé maternité',
        'paternite'    => 'Congé paternité',
        'exceptionnel' => 'Permission exceptionnelle',
    ];

    protected $fillable = [
        'reference',
        'type',
        'type_conge',
        'date_debut',
        'date_fin',
        'heure_debut',
        'heure_fin',
        'motif',
        'statut',
        'demandeur_id',
        'decideur_id',
        'commentaire_decision',
        'submitted_at',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'date_debut'   => 'date',
            'date_fin'     => 'date',
            'submitted_at' => 'datetime',
            'decided_at'   => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (DemandePersonnel $demande) {
            if (empty($demande->reference)) {
                $prefix  = $demande->type === 'conge' ? 'CONG' : 'ABS';
                $annee   = now()->year;
                $dernier = static::where('type', $demande->type)->whereYear('created_at', $annee)->count() + 1;
                $demande->reference = sprintf('%s-%d-%05d', $prefix, $annee, $dernier);
            }
        });
    }

    public function demandeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'demandeur_id');
    }

    public function decideur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decideur_id');
    }

    public function scopeVisiblesPar($query, User $user)
    {
        return $query->where(function ($q) use ($user) {
            $q->where('demandeur_id', $user->id);

            if ($user->isRh()) {
                $q->orWhere('statut', '!=', 'brouillon');
            }
        });
    }

    public function concerne(User $user): bool
    {
        if ($this->demandeur_id === $user->id) {
            return true;
        }

        return $user->isRh() && $this->statut !== 'brouillon';
    }

    public function estBrouillon(): bool
    {
        return $this->statut === 'brouillon';
    }

    public function peutEtreModifieePar(User $user): bool
    {
        return $this->estBrouillon() && $this->demandeur_id === $user->id;
    }

    public function peutEtreDecideePar(User $user): bool
    {
        return $this->statut === 'soumise'
            && $this->demandeur_id !== $user->id
            && $user->isRh();
    }

    public function libelleTypeConge(): ?string
    {
        return self::LIBELLES_CONGE[$this->type_conge] ?? null;
    }

    public function caseFormulaire(): string
    {
        if ($this->type === 'absence') {
            return 'absence';
        }

        return match ($this->type_conge) {
            'annuel' => 'annuel',
            'maladie' => 'maladie',
            'sans_solde' => 'sans_solde',
            'recuperation' => 'recuperation',
            'permission', 'exceptionnel' => 'permission',
            default => '',
        };
    }

    public function getJoursCalendairesAttribute(): int
    {
        return (int) abs($this->date_debut->diffInDays($this->date_fin)) + 1;
    }

    public function getJoursOuvresAttribute(): int
    {
        $jours = 0;
        for ($date = $this->date_debut->copy(); $date->lte($this->date_fin); $date->addDay()) {
            if (! $date->isWeekend()) {
                $jours++;
            }
        }

        return $jours;
    }

    public function getDureeLibelleAttribute(): string
    {
        if ($this->heure_debut && $this->heure_fin && $this->date_debut->equalTo($this->date_fin)) {
            return substr((string) $this->heure_debut, 0, 5).' – '.substr((string) $this->heure_fin, 0, 5);
        }

        $jours = (int) abs($this->date_debut->diffInDays($this->date_fin)) + 1;

        return $jours.' jour'.($jours > 1 ? 's' : '');
    }
}
