<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mission extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference',
        'projet_id',
        'titre',
        'contexte',
        'objectif_general',
        'description_detaillee',
        'zone_intervention',
        'lieu_precis',
        'date_debut',
        'date_fin',
        'statut',
        'priorite',
        'demandeur_id',
        'validateur_comptable_id',
        'approbateur_dg_id',
        'agent_comptable_id',
        'nb_revisions',
        'notes_internes',
        'submitted_at',
        'validated_comptable_at',
        'approved_dg_at',
        'ordre_emis_at',
        'lien_tdr',
        'lien_budget',
        'lien_fiche_securite',
    ];

    protected function casts(): array
    {
        return [
            'date_debut'               => 'date',
            'date_fin'                 => 'date',
            'submitted_at'             => 'datetime',
            'validated_comptable_at'   => 'datetime',
            'approved_dg_at'           => 'datetime',
            'ordre_emis_at'            => 'datetime',
        ];
    }

    protected $appends = ['duree_jours', 'budget_total_previsionnel'];

    // -------------------------------------------------------------------------
    // Boot — génération automatique de la référence
    // -------------------------------------------------------------------------

    protected static function booted(): void
    {
        static::creating(function (Mission $mission) {
            if (empty($mission->reference)) {
                $annee   = now()->year;
                $dernier = static::whereYear('created_at', $annee)->count() + 1;
                $mission->reference = sprintf('MISS-%d-%05d', $annee, $dernier);
            }
        });

        // Enregistre automatiquement l'historique à chaque changement de statut
        static::updated(function (Mission $mission) {
            if ($mission->wasChanged('statut')) {
                HistoriqueStatut::create([
                    'mission_id'    => $mission->id,
                    'modifie_par'   => auth()->id() ?? $mission->demandeur_id,
                    'ancien_statut' => $mission->getOriginal('statut'),
                    'nouveau_statut'=> $mission->statut,
                ]);
            }
        });
    }

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    protected function dureeJours(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->date_debut && $this->date_fin) {
                    return $this->date_debut->diffInDays($this->date_fin) + 1;
                }
                return null;
            }
        );
    }

    protected function budgetTotalPrevisionnel(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->budgetLignes->sum('montant_previsionnel')
        );
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopeParStatut($query, string $statut)
    {
        return $query->where('statut', $statut);
    }

    public function scopeEnAttente($query)
    {
        return $query->whereIn('statut', ['soumise', 'approuvee_dg']);
    }

    public function scopeDemandeurId($query, int $userId)
    {
        return $query->where('demandeur_id', $userId);
    }

    // -------------------------------------------------------------------------
    // Helpers d'état
    // -------------------------------------------------------------------------

    public function estBrouillon(): bool         { return $this->statut === 'brouillon'; }
    public function estSoumise(): bool           { return $this->statut === 'soumise'; }
    public function estEnRevision(): bool        { return $this->statut === 'en_revision'; }
    public function estValideeComptable(): bool  { return $this->statut === 'validee_comptable'; }
    public function estApprouvee(): bool         { return $this->statut === 'approuvee_dg'; }
    public function estValideeRaf(): bool        { return $this->statut === 'validee_raf'; }
    public function estRejetee(): bool           { return in_array($this->statut, ['rejetee_comptable', 'rejetee_dg', 'rejetee_raf']); }
    public function estOrdreEmis(): bool         { return $this->statut === 'ordre_emis'; }
    public function estTerminee(): bool          { return $this->statut === 'terminee'; }

    public function peutEtreModifiee(): bool
    {
        return in_array($this->statut, ['brouillon', 'en_revision']);
    }

    public function peutEtreSoumise(): bool
    {
        return $this->peutEtreModifiee();
    }

    // -------------------------------------------------------------------------
    // Relations — acteurs
    // -------------------------------------------------------------------------

    public function demandeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'demandeur_id');
    }

    public function projet(): BelongsTo
    {
        return $this->belongsTo(Projet::class);
    }

    public function validateurComptable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validateur_comptable_id');
    }

    public function approbateurDG(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approbateur_dg_id');
    }

    public function agentComptable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_comptable_id');
    }

    // -------------------------------------------------------------------------
    // Relations — contenu de la mission
    // -------------------------------------------------------------------------

    public function objectifsSpecifiques(): HasMany
    {
        return $this->hasMany(ObjectifSpecifique::class)->orderBy('ordre');
    }

    public function resultatsAttendus(): HasMany
    {
        return $this->hasMany(ResultatAttendu::class)->orderBy('ordre');
    }

    public function activites(): HasMany
    {
        return $this->hasMany(ActiviteMission::class)->orderBy('ordre');
    }

    public function livrables(): HasMany
    {
        return $this->hasMany(Livrable::class)->orderBy('ordre');
    }

    public function membres(): HasMany
    {
        return $this->hasMany(MembreMission::class);
    }

    public function fichiers(): HasMany
    {
        return $this->hasMany(FichierMission::class);
    }

    public function fichiersDe(string $type): HasMany
    {
        return $this->hasMany(FichierMission::class)->where('type_fichier', $type);
    }

    public function budgetLignes(): HasMany
    {
        return $this->hasMany(BudgetLigne::class);
    }

    // -------------------------------------------------------------------------
    // Relations — workflow
    // -------------------------------------------------------------------------

    public function workflowValidations(): HasMany
    {
        return $this->hasMany(WorkflowValidation::class)->latest('date_decision');
    }

    public function ordreMission(): HasOne
    {
        return $this->hasOne(OrdreMission::class);
    }

    public function noteFrais(): HasOne
    {
        return $this->hasOne(\App\Models\NoteFrais::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(MissionNotification::class);
    }

    public function historique(): HasMany
    {
        return $this->hasMany(HistoriqueStatut::class)->latest('created_at');
    }

    public function rapport(): HasOne
    {
        return $this->hasOne(RapportMission::class);
    }
}
