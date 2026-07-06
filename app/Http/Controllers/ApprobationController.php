<?php

namespace App\Http\Controllers;

use App\Models\BudgetLigne;
use App\Models\Mission;
use App\Models\MissionNotification;
use App\Models\User;
use App\Models\WorkflowValidation;
use App\Services\MissionMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprobationController extends Controller
{
    // ÉTAPE 1 DU WORKFLOW : le DG approuve les missions soumises

    public function index()
    {
        $missions = Mission::with('demandeur')
            ->where('statut', 'soumise')
            ->orderByRaw("FIELD(priorite, 'tres_urgente', 'urgente', 'normale')")
            ->orderBy('submitted_at')
            ->paginate(15);

        $stats = [
            'en_attente' => Mission::where('statut', 'soumise')->count(),
            'approuvees' => Mission::where('statut', 'approuvee_dg')->whereMonth('approved_dg_at', now()->month)->count(),
            'rejetees'   => Mission::where('statut', 'rejetee_dg')->count(),
        ];

        return view('approbations.index', compact('missions', 'stats'));
    }

    public function show(Mission $mission)
    {
        abort_if(! in_array($mission->statut, ['soumise', 'en_revision', 'approuvee_dg', 'rejetee_dg']), 404);

        $mission->load([
            'demandeur', 'objectifsSpecifiques', 'resultatsAttendus', 'activites',
            'livrables', 'membres.user', 'fichiers', 'budgetLignes',
            'workflowValidations.validateur', 'historique.modificateur',
        ]);

        return view('approbations.show', compact('mission'));
    }

    public function approuver(Mission $mission)
    {
        abort_if($mission->statut !== 'soumise', 422, 'La mission ne peut pas être approuvée dans son état actuel.');

        $destinataires = DB::transaction(function () use ($mission) {
            $mission->update([
                'statut'            => 'approuvee_dg',
                'approbateur_dg_id' => auth()->id(),
                'approved_dg_at'    => now(),
            ]);

            WorkflowValidation::create([
                'mission_id'    => $mission->id,
                'validateur_id' => auth()->id(),
                'etape'         => 'approbation_dg',
                'decision'      => 'valide',
                'date_decision' => now(),
            ]);

            // Notifier l'agent demandeur
            MissionNotification::create([
                'user_id'    => $mission->demandeur_id,
                'mission_id' => $mission->id,
                'titre'      => 'Mission approuvée par le DG',
                'message'    => "Votre mission « {$mission->titre} » a été approuvée par le Directeur Général. Elle est transmise au RAF / Agent Comptable pour validation.",
                'type'       => 'approuve',
            ]);

            // Notifier RAF et agents comptables pour qu'ils valident
            $rafsEtAC = User::whereIn('role', ['raf', 'agent_comptable'])->where('is_active', true)->get();
            foreach ($rafsEtAC as $dest) {
                MissionNotification::create([
                    'user_id'    => $dest->id,
                    'mission_id' => $mission->id,
                    'titre'      => 'Mission approuvée — Validation requise',
                    'message'    => "La mission « {$mission->titre} » a été approuvée par le DG. Vous devez maintenant la valider.",
                    'type'       => 'validation_requise',
                ]);
            }

            return $rafsEtAC;
        });

        MissionMailer::envoyer(
            $mission, [$mission->demandeur], 'Mission approuvée par le DG',
            "Votre mission « {$mission->titre} » a été approuvée par le Directeur Général. Elle est transmise au RAF / Agent Comptable pour validation.",
            route('missions.show', $mission), 'Voir ma mission'
        );

        MissionMailer::envoyer(
            $mission, $destinataires, 'Mission approuvée — Validation requise',
            "La mission « {$mission->titre} » a été approuvée par le DG. Vous devez maintenant la valider pour permettre l'émission de l'ordre de mission.",
            route('validations.show', $mission), 'Valider la mission'
        );

        return redirect()->route('approbations.index')
            ->with('success', "Mission « {$mission->reference} » approuvée et transmise au RAF / Agent Comptable.");
    }

    public function rejeter(Request $request, Mission $mission)
    {
        $request->validate(['commentaire' => 'required|string|min:10'], [
            'commentaire.required' => 'Un motif de rejet est obligatoire.',
            'commentaire.min'      => 'Le motif doit comporter au moins 10 caractères.',
        ]);

        abort_if($mission->statut !== 'soumise', 422);

        DB::transaction(function () use ($request, $mission) {
            $mission->update([
                'statut'            => 'rejetee_dg',
                'approbateur_dg_id' => auth()->id(),
            ]);

            WorkflowValidation::create([
                'mission_id'    => $mission->id,
                'validateur_id' => auth()->id(),
                'etape'         => 'approbation_dg',
                'decision'      => 'rejete',
                'commentaire'   => $request->commentaire,
                'date_decision' => now(),
            ]);

            MissionNotification::create([
                'user_id'    => $mission->demandeur_id,
                'mission_id' => $mission->id,
                'titre'      => 'Mission rejetée par le DG',
                'message'    => "Votre mission « {$mission->titre} » a été rejetée par le DG. Motif : {$request->commentaire}",
                'type'       => 'rejete',
            ]);
        });

        MissionMailer::envoyer(
            $mission, [$mission->demandeur], 'Mission rejetée par le DG',
            "Votre mission « {$mission->titre} » a été rejetée par le Directeur Général. Motif : {$request->commentaire}",
            route('missions.show', $mission), 'Voir ma mission'
        );

        return redirect()->route('approbations.index')
            ->with('success', "Mission « {$mission->reference} » rejetée.");
    }

    public function revision(Request $request, Mission $mission)
    {
        abort_if($mission->statut !== 'soumise', 422);

        $lignesCommentaires = collect($request->input('lignes_commentaires', []))->filter()->toArray();
        $commentaireGeneral = trim($request->input('commentaire', ''));

        if (empty($lignesCommentaires) && empty($commentaireGeneral)) {
            return back()->withErrors(['commentaire' => 'Ajoutez au moins un commentaire sur une ligne de budget ou un commentaire général.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $mission, $lignesCommentaires, $commentaireGeneral) {
            // Sauvegarder les commentaires DG sur chaque ligne de budget
            foreach ($lignesCommentaires as $ligneId => $commentaire) {
                BudgetLigne::where('id', $ligneId)
                    ->where('mission_id', $mission->id)
                    ->update(['commentaire_dg' => $commentaire]);
            }

            // Effacer les commentaires des lignes non commentées cette fois-ci
            $mission->budgetLignes()
                ->whereNotIn('id', array_keys($lignesCommentaires))
                ->update(['commentaire_dg' => null]);

            $mission->update(['statut' => 'en_revision']);

            $resumeCommentaires = $this->buildResumeCommentaires($mission, $lignesCommentaires, $commentaireGeneral);

            WorkflowValidation::create([
                'mission_id'    => $mission->id,
                'validateur_id' => auth()->id(),
                'etape'         => 'approbation_dg',
                'decision'      => 'renvoye_revision',
                'commentaire'   => $resumeCommentaires,
                'date_decision' => now(),
            ]);

            MissionNotification::create([
                'user_id'    => $mission->demandeur_id,
                'mission_id' => $mission->id,
                'titre'      => 'Mission renvoyée en révision par le DG',
                'message'    => "Le DG a annoté votre budget. Veuillez corriger votre mission « {$mission->titre} » et la resoumettre.",
                'type'       => 'revision_requise',
            ]);
        });

        $resumeEmail = $this->buildResumeCommentaires($mission->load('budgetLignes'), $lignesCommentaires, $commentaireGeneral);

        MissionMailer::envoyer(
            $mission, [$mission->demandeur], 'Révision budgétaire demandée par le DG',
            "Le DG a annoté le budget de votre mission « {$mission->titre} ». Corrections demandées :\n\n{$resumeEmail}",
            route('missions.edit', $mission), 'Corriger ma mission'
        );

        return redirect()->route('approbations.index')
            ->with('success', "Mission renvoyée en révision avec les annotations budgétaires.");
    }

    private function buildResumeCommentaires(Mission $mission, array $lignesCommentaires, string $commentaireGeneral): string
    {
        $lignes = [];

        foreach ($lignesCommentaires as $ligneId => $commentaire) {
            $ligne = $mission->budgetLignes->firstWhere('id', $ligneId);
            if ($ligne) {
                $lignes[] = "• {$ligne->poste} ({$ligne->montant_previsionnel} XOF) : {$commentaire}";
            }
        }

        $texte = implode("\n", $lignes);

        if ($commentaireGeneral) {
            $texte .= ($texte ? "\n\nNote générale : " : 'Note générale : ') . $commentaireGeneral;
        }

        return $texte ?: 'Voir les annotations sur les lignes du budget.';
    }
}
