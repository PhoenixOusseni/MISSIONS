<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\NoteFrais;
use App\Models\NoteFraisLigne;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NoteFraisController extends Controller
{
    public function create(Mission $mission)
    {
        abort_if(! in_array($mission->statut, ['ordre_emis', 'en_cours', 'terminee']), 403, 'La mission doit avoir un ordre émis.');
        abort_if(auth()->id() !== $mission->demandeur_id && ! auth()->user()->isAdmin(), 403);

        $mission->load(['demandeur', 'budgetLignes', 'ordreMission']);

        $noteFrais = $mission->noteFrais;

        return view('notes_frais.create', compact('mission', 'noteFrais'));
    }

    public function store(Request $request, Mission $mission)
    {
        abort_if(! in_array($mission->statut, ['ordre_emis', 'en_cours', 'terminee']), 403);
        abort_if(auth()->id() !== $mission->demandeur_id && ! auth()->user()->isAdmin(), 403);

        $request->validate([
            'date_note'                        => 'required|date',
            'justifie_le'                      => 'nullable|date',
            'reversement_fait_le'              => 'nullable|date',
            'lignes'                           => 'required|array',
            'lignes.*.libelle'                 => 'required|string|max:255',
            'lignes.*.montant'                 => 'nullable|numeric|min:0',
            'lignes.*.type_piece_justificative'=> 'nullable|string|max:255',
            'lignes.*.observation'             => 'nullable|string|max:500',
        ]);

        $avanceRecue = $mission->budgetLignes->sum('montant_previsionnel');

        DB::transaction(function () use ($request, $mission, $avanceRecue) {
            $note = NoteFrais::updateOrCreate(
                ['mission_id' => $mission->id],
                [
                    'creee_par'            => auth()->id(),
                    'date_note'            => $request->date_note,
                    'avance_recue'         => $avanceRecue,
                    'justifie_le'          => $request->justifie_le ?: null,
                    'reversement_fait_le'  => $request->reversement_fait_le ?: null,
                ]
            );

            // Recréer toutes les lignes
            $note->lignes()->delete();

            foreach ($request->lignes as $i => $data) {
                NoteFraisLigne::create([
                    'note_frais_id'            => $note->id,
                    'budget_ligne_id'           => $data['budget_ligne_id'] ?? null,
                    'libelle'                   => $data['libelle'],
                    'montant'                   => $data['montant'] ?: null,
                    'type_piece_justificative'  => $data['type_piece_justificative'] ?: null,
                    'observation'               => $data['observation'] ?: null,
                    'ordre'                     => $i,
                ]);
            }
        });

        return redirect()->route('notes_frais.show', $mission)
            ->with('success', 'Note de frais enregistrée avec succès.');
    }

    public function show(Mission $mission)
    {
        $this->autoriserLecture($mission);

        $mission->load(['demandeur', 'budgetLignes', 'ordreMission', 'approbateurDG']);
        $noteFrais = $mission->noteFrais?->load('lignes');

        if (! $noteFrais) {
            if (auth()->id() === $mission->demandeur_id || auth()->user()->isAdmin()) {
                return redirect()->route('notes_frais.create', $mission);
            }
            abort(404, 'Aucune note de frais disponible pour cette mission.');
        }

        return view('notes_frais.show', compact('mission', 'noteFrais'));
    }

    public function imprimer(Mission $mission)
    {
        $this->autoriserLecture($mission);

        $mission->load(['demandeur', 'budgetLignes', 'ordreMission', 'approbateurDG']);
        $noteFrais = $mission->noteFrais?->load('lignes');

        abort_if(! $noteFrais, 404, 'Note de frais non trouvée.');

        return view('notes_frais.imprimer', compact('mission', 'noteFrais'));
    }

    private function autoriserLecture(Mission $mission): void
    {
        $u = auth()->user();
        abort_if(
            $u->id !== $mission->demandeur_id
            && ! $u->isAdmin()
            && ! $u->isDG()
            && ! $u->isRaf()
            && ! $u->isAgentComptable(),
            403
        );
    }
}
