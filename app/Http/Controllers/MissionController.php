<?php

namespace App\Http\Controllers;

use App\Models\ActiviteMission;
use App\Models\BudgetLigne;
use App\Models\FichierMission;
use App\Models\HistoriqueStatut;
use App\Models\Livrable;
use App\Models\MembreMission;
use App\Models\Mission;
use App\Models\MissionNotification;
use App\Models\ObjectifSpecifique;
use App\Models\Projet;
use App\Models\ResultatAttendu;
use App\Models\User;
use App\Models\WorkflowValidation;
use App\Services\MissionMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MissionController extends Controller
{
    public function index(Request $request)
    {
        $user   = auth()->user();
        $statut = $request->get('statut');

        $query = Mission::with('demandeur', 'projet')
            ->when($user->isAgent(), fn ($q) => $q->where('demandeur_id', $user->id))
            ->when($statut, fn ($q, $s) => $q->where('statut', $s))
            ->latest();

        $missions = $query->paginate(12)->withQueryString();

        return view('missions.index', compact('missions', 'statut'));
    }

    public function create()
    {
        $agents = $this->personnelDisponible();
        $projets = Projet::where('is_active', true)->orderBy('nom')->get();
        return view('missions.create', compact('agents', 'projets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre'               => 'required|string|max:255',
            'projet_id'           => 'nullable|exists:projets,id',
            'date_debut'          => 'required|date',
            'date_fin'            => 'required|date|after_or_equal:date_debut',
            'priorite'            => 'required|in:normale,urgente,tres_urgente',
            'lien_tdr'            => 'nullable|url|max:2048',
            'lien_budget'         => 'nullable|url|max:2048',
            'lien_fiche_securite' => 'nullable|url|max:2048',
            'membres'             => 'nullable|array',
            'membres.*.user_id'   => 'required|integer|exists:users,id|distinct',
            'membres.*.role_dans_mission' => 'nullable|string|max:150',
            'membres.*.est_chef_mission'  => 'nullable|boolean',
        ], [
            'membres.*.user_id.required' => 'Chaque membre de l\'équipe doit correspondre à un personnel.',
            'membres.*.user_id.exists'   => 'Un membre sélectionné n\'existe pas dans le personnel.',
            'membres.*.user_id.distinct' => 'Un même agent ne peut pas figurer deux fois dans l\'équipe.',
            'membres.*.role_dans_mission.max' => 'Le rôle dans la mission ne peut pas dépasser 150 caractères.',
        ]);

        $mission = DB::transaction(function () use ($request) {
            $mission = Mission::create([
                'titre'                => $request->titre,
                'projet_id'            => $request->projet_id ?: null,
                'contexte'             => $request->contexte,
                'objectif_general'     => $request->objectif_general,
                'description_detaillee'=> $request->description_detaillee,
                'zone_intervention'    => $request->zone_intervention,
                'lieu_precis'          => $request->lieu_precis,
                'date_debut'           => $request->date_debut,
                'date_fin'             => $request->date_fin,
                'priorite'             => $request->priorite,
                'statut'               => 'brouillon',
                'nb_revisions'         => 0,
                'demandeur_id'         => auth()->id(),
                'lien_tdr'             => $request->lien_tdr ?: null,
                'lien_budget'          => $request->lien_budget ?: null,
                'lien_fiche_securite'  => $request->lien_fiche_securite ?: null,
            ]);

            // Budget
            foreach ($request->budget ?? [] as $l) {
                if (! empty($l['poste'])) {
                    BudgetLigne::create([
                        'mission_id'           => $mission->id,
                        'poste'                => $l['poste'],
                        'categorie'            => $l['categorie'] ?: null,
                        'quantite'             => $l['quantite'] ?? 1,
                        'nbr_jour'             => $l['nbr_jour'] ?? null,
                        'cout_unitaire'        => $l['cout_unitaire'] ?: null,
                        'montant_previsionnel' => $l['montant'] ?? 0,
                        'devise'               => 'XOF',
                    ]);
                }
            }

            $this->enregistrerMembres($mission, $request);

            HistoriqueStatut::create([
                'mission_id'     => $mission->id,
                'modifie_par'    => auth()->id(),
                'ancien_statut'  => null,
                'nouveau_statut' => 'brouillon',
            ]);

            return $mission;
        });

        if ($request->has('soumettre')) {
            return $this->soumettre(new Request(), $mission);
        }

        return redirect()->route('missions.show', $mission)
            ->with('success', "Mission « {$mission->reference} » créée avec succès.");
    }

    public function show(Mission $mission)
    {
        $mission->load([
            'demandeur', 'projet', 'validateurComptable', 'approbateurDG', 'agentComptable',
            'objectifsSpecifiques', 'resultatsAttendus', 'activites', 'livrables',
            'membres.user', 'fichiers', 'budgetLignes', 'workflowValidations.validateur',
            'ordreMission', 'historique.modificateur', 'rapport',
        ]);

        return view('missions.show', compact('mission'));
    }

    public function edit(Mission $mission)
    {
        abort_if(! $mission->peutEtreModifiee(), 403, 'Cette mission ne peut plus être modifiée.');
        abort_if($mission->demandeur_id !== auth()->id() && ! auth()->user()->isAdmin(), 403);

        $mission->load(['objectifsSpecifiques', 'resultatsAttendus', 'activites', 'livrables', 'membres.user', 'fichiers', 'budgetLignes']);
        $agents = $this->personnelDisponible($mission);
        $projets = Projet::where('is_active', true)->orderBy('nom')->get();

        return view('missions.edit', compact('mission', 'agents', 'projets'));
    }

    public function update(Request $request, Mission $mission)
    {
        abort_if(! $mission->peutEtreModifiee(), 403);
        abort_if($mission->demandeur_id !== auth()->id() && ! auth()->user()->isAdmin(), 403);

        $request->validate([
            'titre'               => 'required|string|max:255',
            'projet_id'           => 'nullable|exists:projets,id',
            'date_debut'          => 'required|date',
            'date_fin'            => 'required|date|after_or_equal:date_debut',
            'priorite'            => 'required|in:normale,urgente,tres_urgente',
            'lien_tdr'            => 'nullable|url|max:2048',
            'lien_budget'         => 'nullable|url|max:2048',
            'lien_fiche_securite' => 'nullable|url|max:2048',
            'membres'             => 'nullable|array',
            'membres.*.user_id'   => 'required|integer|exists:users,id|distinct',
            'membres.*.role_dans_mission' => 'nullable|string|max:150',
            'membres.*.est_chef_mission'  => 'nullable|boolean',
        ], [
            'membres.*.user_id.required' => 'Chaque membre de l\'équipe doit correspondre à un personnel.',
            'membres.*.user_id.exists'   => 'Un membre sélectionné n\'existe pas dans le personnel.',
            'membres.*.user_id.distinct' => 'Un même agent ne peut pas figurer deux fois dans l\'équipe.',
            'membres.*.role_dans_mission.max' => 'Le rôle dans la mission ne peut pas dépasser 150 caractères.',
        ]);

        DB::transaction(function () use ($request, $mission) {
            $mission->update([
                'titre'                => $request->titre,
                'projet_id'            => $request->projet_id ?: null,
                'contexte'             => $request->contexte,
                'objectif_general'     => $request->objectif_general,
                'description_detaillee'=> $request->description_detaillee,
                'zone_intervention'    => $request->zone_intervention,
                'lieu_precis'          => $request->lieu_precis,
                'date_debut'           => $request->date_debut,
                'date_fin'             => $request->date_fin,
                'priorite'             => $request->priorite,
                'lien_tdr'             => $request->lien_tdr ?: null,
                'lien_budget'          => $request->lien_budget ?: null,
                'lien_fiche_securite'  => $request->lien_fiche_securite ?: null,
            ]);

            $mission->budgetLignes()->delete();
            foreach ($request->budget ?? [] as $l) {
                if (! empty($l['poste'])) {
                    BudgetLigne::create([
                        'mission_id'           => $mission->id,
                        'poste'                => $l['poste'],
                        'categorie'            => $l['categorie'] ?: null,
                        'quantite'             => $l['quantite'] ?? 1,
                        'nbr_jour'             => $l['nbr_jour'] ?? null,
                        'cout_unitaire'        => $l['cout_unitaire'] ?: null,
                        'montant_previsionnel' => $l['montant'] ?? 0,
                        'devise'               => 'XOF',
                    ]);
                }
            }

            $this->enregistrerMembres($mission, $request);
        });

        return redirect()->route('missions.show', $mission)
            ->with('success', 'Mission mise à jour avec succès.');
    }

    public function destroy(Mission $mission)
    {
        abort_if($mission->demandeur_id !== auth()->id() && ! auth()->user()->isAdmin(), 403);
        abort_if(! $mission->estBrouillon(), 403, 'Seules les missions en brouillon peuvent être supprimées.');

        $mission->delete();
        return redirect()->route('missions.index')->with('success', 'Mission supprimée.');
    }

    public function soumettre(Request $request, Mission $mission)
    {
        abort_if(! $mission->peutEtreSoumise(), 422, 'La mission ne peut pas être soumise dans son état actuel.');
        abort_if($mission->demandeur_id !== auth()->id() && ! auth()->user()->isAdmin(), 403);

        $destinataires = DB::transaction(function () use ($mission) {
            $ancien = $mission->statut;
            $mission->update([
                'statut'       => 'soumise',
                'submitted_at' => now(),
                'nb_revisions' => $ancien === 'en_revision' ? ($mission->nb_revisions ?? 0) + 1 : ($mission->nb_revisions ?? 0),
            ]);

            // Effacer les annotations DG sur le budget lors d'une resoumission
            if ($ancien === 'en_revision') {
                $mission->budgetLignes()->update(['commentaire_dg' => null]);
            }

            WorkflowValidation::create([
                'mission_id'   => $mission->id,
                'validateur_id'=> auth()->id(),
                'etape'        => $ancien === 'en_revision' ? 'resoumission' : 'soumission',
                'decision'     => 'soumis',
                'date_decision'=> now(),
            ]);

            // Notifier DG, RAF et agents comptables (tous reçoivent, seul le DG approuve en 1er)
            $destinataires = User::whereIn('role', ['dg', 'raf', 'agent_comptable'])
                ->where('is_active', true)->get();

            foreach ($destinataires as $dest) {
                MissionNotification::create([
                    'user_id'    => $dest->id,
                    'mission_id' => $mission->id,
                    'titre'      => 'Nouvelle demande de mission soumise',
                    'message'    => "La mission « {$mission->titre} » ({$mission->reference}) a été soumise. Le DG doit approuver en premier.",
                    'type'       => 'validation_requise',
                ]);
            }

            // Confirmation au demandeur
            MissionNotification::create([
                'user_id'    => $mission->demandeur_id,
                'mission_id' => $mission->id,
                'titre'      => 'Mission soumise avec succès',
                'message'    => "Votre mission « {$mission->titre} » ({$mission->reference}) a été soumise. Elle est en attente d'approbation du Directeur Général.",
                'type'       => 'info',
            ]);

            return $destinataires;
        });

        // Email au DG : il doit approuver
        $dgs = $destinataires->where('role', 'dg');
        MissionMailer::envoyer(
            $mission, $dgs, 'Demande de mission à approuver',
            "La mission « {$mission->titre} » ({$mission->reference}) attend votre approbation.",
            route('approbations.show', $mission), 'Approuver la mission'
        );

        // Email aux RAF et AC : pour information
        $rafsEtAC = $destinataires->whereIn('role', ['raf', 'agent_comptable']);
        MissionMailer::envoyer(
            $mission, $rafsEtAC, 'Nouvelle demande de mission soumise',
            "La mission « {$mission->titre} » ({$mission->reference}) a été soumise. Elle sera transmise après approbation du DG.",
            route('missions.show', $mission), 'Voir la mission'
        );

        MissionMailer::envoyer(
            $mission, [$mission->demandeur], 'Mission soumise avec succès',
            "Votre mission « {$mission->titre} » ({$mission->reference}) a été soumise. Elle est en attente d'approbation du Directeur Général.",
            route('missions.show', $mission), 'Voir ma mission'
        );

        return redirect()->route('missions.show', $mission)
            ->with('success', 'Mission soumise pour validation.');
    }

    // -------------------------------------------------------------------------
    // Helpers privés
    // -------------------------------------------------------------------------

    private function personnelDisponible(?Mission $mission = null)
    {
        $ids = $mission?->membres->pluck('user_id')->filter()->all() ?? [];

        return User::query()
            ->where(function ($q) use ($ids) {
                $q->where('is_active', true);
                if ($ids) {
                    $q->orWhereIn('id', $ids);
                }
            })
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();
    }

    private function enregistrerMembres(Mission $mission, Request $request): void
    {
        $mission->membres()->delete();

        $lignes = collect($request->input('membres', []))
            ->filter(fn ($l) => ! empty($l['user_id']))
            ->unique('user_id')
            ->values();

        $chefAssigne = false;
        foreach ($lignes as $l) {
            $estChef = ! $chefAssigne && filter_var($l['est_chef_mission'] ?? false, FILTER_VALIDATE_BOOLEAN);
            if ($estChef) {
                $chefAssigne = true;
            }

            MembreMission::create([
                'mission_id'         => $mission->id,
                'user_id'            => $l['user_id'],
                'role_dans_mission'  => $l['role_dans_mission'] ?: null,
                'est_chef_mission'   => $estChef,
            ]);
        }
    }

    private function uploadFichier(Request $request, string $field, int $missionId, string $type): void
    {
        $file     = $request->file($field);
        $storage  = "missions/{$missionId}";
        $filename = uniqid() . '_' . $file->getClientOriginalName();
        $path     = $file->storeAs($storage, $filename, 'public');

        FichierMission::create([
            'mission_id'   => $missionId,
            'type_fichier' => $type,
            'nom_original' => $file->getClientOriginalName(),
            'nom_stockage' => $filename,
            'chemin'       => $path,
            'taille_octets'=> $file->getSize(),
            'mime_type'    => $file->getMimeType(),
            'uploaded_by'  => auth()->id(),
        ]);
    }
}
