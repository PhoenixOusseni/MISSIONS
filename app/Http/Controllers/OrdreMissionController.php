<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\MissionNotification;
use App\Models\OrdreMission;
use App\Models\WorkflowValidation;
use App\Services\MissionMailer;
use Illuminate\Support\Facades\DB;

class OrdreMissionController extends Controller
{
    public function index()
    {
        $aEmettre = Mission::with('demandeur')
            ->where('statut', 'validee_raf')
            ->orderByRaw("FIELD(priorite, 'tres_urgente', 'urgente', 'normale')")
            ->orderBy('validated_comptable_at')
            ->get();

        $emis = Mission::with(['demandeur', 'ordreMission'])
            ->whereIn('statut', ['ordre_emis', 'en_cours', 'terminee'])
            ->latest('ordre_emis_at')
            ->paginate(15);

        return view('ordres.index', compact('aEmettre', 'emis'));
    }

    public function show(Mission $mission)
    {
        $mission->load([
            'demandeur', 'approbateurDG', 'validateurComptable',
            'objectifsSpecifiques', 'resultatsAttendus', 'activites', 'livrables',
            'membres.user', 'budgetLignes', 'fichiers', 'ordreMission.generePar',
        ]);

        return view('ordres.show', compact('mission'));
    }

    public function emettre(\Illuminate\Http\Request $request, Mission $mission)
    {
        abort_if($mission->statut !== 'validee_raf', 422, 'La mission doit être validée par le RAF / Agent Comptable avant l\'émission de l\'ordre.');

        $request->validate([
            'numero_vehicule'     => 'nullable|string|max:50',
            'chauffeur'           => 'nullable|string|max:150',
            'equipe'              => 'nullable|array|max:4',
            'equipe.*.nom'        => 'required_with:equipe|string|max:100',
            'equipe.*.prenom'     => 'nullable|string|max:100',
            'equipe.*.poste'      => 'nullable|string|max:150',
        ], [
            'equipe.*.nom.required_with' => 'Le nom est obligatoire pour chaque membre de l\'équipe.',
        ]);

        // Filtrer les lignes équipe vides
        $equipe = collect($request->input('equipe', []))
            ->filter(fn($m) => ! empty($m['nom']))
            ->values()
            ->toArray();

        $messageOrdre = DB::transaction(function () use ($request, $mission, $equipe) {
            $mission->update([
                'statut'            => 'ordre_emis',
                'agent_comptable_id'=> auth()->id(),
                'ordre_emis_at'     => now(),
            ]);

            $ordre = OrdreMission::create([
                'mission_id'      => $mission->id,
                'genere_par'      => auth()->id(),
                'date_emission'   => today(),
                'numero_vehicule' => $request->input('numero_vehicule'),
                'chauffeur'       => $request->input('chauffeur'),
                'equipe'          => $equipe ?: null,
            ]);

            WorkflowValidation::create([
                'mission_id'    => $mission->id,
                'validateur_id' => auth()->id(),
                'etape'         => 'emission_ordre',
                'decision'      => 'valide',
                'date_decision' => now(),
            ]);

            $messageOrdre = "L'ordre de mission N° {$ordre->numero_ordre} pour « {$mission->titre} » est disponible. Présentez-vous au service comptable pour le récupérer.";

            // Notifier l'agent demandeur
            MissionNotification::create([
                'user_id'    => $mission->demandeur_id,
                'mission_id' => $mission->id,
                'titre'      => 'Ordre de mission disponible',
                'message'    => $messageOrdre,
                'type'       => 'ordre_disponible',
            ]);

            return $messageOrdre;
        });

        MissionMailer::envoyer(
            $mission, [$mission->demandeur], 'Ordre de mission disponible',
            $messageOrdre,
            route('missions.show', $mission), 'Voir ma mission'
        );

        return redirect()->route('ordres.show', $mission)
            ->with('success', 'Ordre de mission émis avec succès.');
    }

    public function imprimer(Mission $mission)
    {
        $ordre = $mission->ordreMission;
        abort_if(! $ordre, 404, 'Ordre de mission non trouvé.');
        $u = auth()->user();
        abort_if(
            ! $u->isAgentComptable() && ! $u->isAdmin() && ! $u->isDG() && ! $u->isRaf() && $u->id !== $mission->demandeur_id,
            403
        );

        $mission->load([
            'demandeur', 'approbateurDG', 'validateurComptable',
            'membres.user', 'budgetLignes', 'ordreMission.generePar',
        ]);

        $ordre->enregistrerImpression();

        return view('ordres.imprimer', compact('mission', 'ordre'));
    }
}
