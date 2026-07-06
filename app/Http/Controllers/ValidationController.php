<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\MissionNotification;
use App\Models\WorkflowValidation;
use App\Services\MissionMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ValidationController extends Controller
{
    // ÉTAPE 2 DU WORKFLOW : le RAF ou l'Agent Comptable valide après approbation DG

    public function index(Request $request)
    {
        $priorite = $request->get('priorite');

        $missions = Mission::with(['demandeur', 'approbateurDG'])
            ->where('statut', 'approuvee_dg')
            ->when($priorite, fn ($q, $p) => $q->where('priorite', $p))
            ->orderByRaw("FIELD(priorite, 'tres_urgente', 'urgente', 'normale')")
            ->orderBy('approved_dg_at')
            ->paginate(15);

        $stats = [
            'en_attente' => Mission::where('statut', 'approuvee_dg')->count(),
            'validees'   => Mission::where('statut', 'validee_raf')->whereMonth('validated_comptable_at', now()->month)->count(),
            'rejetees'   => Mission::where('statut', 'rejetee_raf')->count(),
        ];

        return view('validations.index', compact('missions', 'stats', 'priorite'));
    }

    public function show(Mission $mission)
    {
        abort_if(! in_array($mission->statut, ['approuvee_dg', 'validee_raf', 'rejetee_raf']), 404);

        $mission->load([
            'demandeur', 'approbateurDG', 'objectifsSpecifiques', 'resultatsAttendus', 'activites',
            'livrables', 'membres.user', 'fichiers', 'budgetLignes',
            'workflowValidations.validateur', 'historique.modificateur',
        ]);

        return view('validations.show', compact('mission'));
    }

    public function valider(Mission $mission)
    {
        abort_if($mission->statut !== 'approuvee_dg', 422, 'La mission ne peut pas être validée dans son état actuel.');

        DB::transaction(function () use ($mission) {
            $mission->update([
                'statut'                  => 'validee_raf',
                'validateur_comptable_id' => auth()->id(),
                'validated_comptable_at'  => now(),
            ]);

            WorkflowValidation::create([
                'mission_id'    => $mission->id,
                'validateur_id' => auth()->id(),
                'etape'         => 'validation_raf',
                'decision'      => 'valide',
                'date_decision' => now(),
            ]);

            // Notifier l'agent demandeur
            MissionNotification::create([
                'user_id'    => $mission->demandeur_id,
                'mission_id' => $mission->id,
                'titre'      => 'Mission validée — Ordre de mission en cours',
                'message'    => "Votre mission « {$mission->titre} » a été validée. L'ordre de mission va être émis par l'Agent Comptable.",
                'type'       => 'approuve',
            ]);
        });

        MissionMailer::envoyer(
            $mission, [$mission->demandeur], 'Mission validée — Ordre de mission en cours',
            "Votre mission « {$mission->titre} » a été validée. L'ordre de mission va être émis par l'Agent Comptable.",
            route('missions.show', $mission), 'Voir ma mission'
        );

        return redirect()->route('validations.index')
            ->with('success', "Mission « {$mission->reference} » validée. L'Agent Comptable peut émettre l'ordre.");
    }

    public function rejeter(Request $request, Mission $mission)
    {
        $request->validate(['commentaire' => 'required|string|min:10'], [
            'commentaire.required' => 'Un motif de rejet est obligatoire.',
            'commentaire.min'      => 'Le motif doit comporter au moins 10 caractères.',
        ]);

        abort_if($mission->statut !== 'approuvee_dg', 422);

        DB::transaction(function () use ($request, $mission) {
            $mission->update(['statut' => 'rejetee_raf']);

            WorkflowValidation::create([
                'mission_id'    => $mission->id,
                'validateur_id' => auth()->id(),
                'etape'         => 'validation_raf',
                'decision'      => 'rejete',
                'commentaire'   => $request->commentaire,
                'date_decision' => now(),
            ]);

            MissionNotification::create([
                'user_id'    => $mission->demandeur_id,
                'mission_id' => $mission->id,
                'titre'      => 'Mission rejetée après approbation DG',
                'message'    => "Votre mission « {$mission->titre} » a été rejetée par le RAF / Agent Comptable. Motif : {$request->commentaire}",
                'type'       => 'rejete',
            ]);
        });

        MissionMailer::envoyer(
            $mission, [$mission->demandeur], 'Mission rejetée',
            "Votre mission « {$mission->titre} » a été rejetée par le RAF / Agent Comptable. Motif : {$request->commentaire}",
            route('missions.show', $mission), 'Voir ma mission'
        );

        return redirect()->route('validations.index')
            ->with('success', "Mission « {$mission->reference} » rejetée.");
    }
}
