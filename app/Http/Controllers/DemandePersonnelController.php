<?php

namespace App\Http\Controllers;

use App\Models\DemandePersonnel;
use App\Models\MissionNotification;
use App\Models\User;
use App\Services\DemandeMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DemandePersonnelController extends Controller
{
    public function index(Request $request)
    {
        $user   = auth()->user();
        $type   = $this->type();
        $statut = $request->get('statut');
        $meta   = $this->meta();

        $demandes = DemandePersonnel::with('demandeur')
            ->where('type', $type)
            ->visiblesPar($user)
            ->when($statut, fn ($q, $s) => $q->where('statut', $s))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('demandes.index', compact('demandes', 'statut', 'meta'));
    }

    public function create()
    {
        $meta = $this->meta();

        return view('demandes.form', compact('meta'));
    }

    public function store(Request $request)
    {
        $data = $this->valider($request);

        $demande = DemandePersonnel::create([
            ...$data,
            'type'         => $this->type(),
            'statut'       => 'brouillon',
            'demandeur_id' => auth()->id(),
        ]);

        if ($request->has('soumettre')) {
            return $this->soumettre($demande);
        }

        return redirect()->route($this->routePrefix().'.show', $demande)
            ->with('success', $this->meta()['singulier'].' enregistrée en brouillon.');
    }

    public function show(DemandePersonnel $demande)
    {
        $this->autoriser($demande);
        $demande->load('demandeur', 'decideur');
        $meta = $this->meta();

        return view('demandes.show', compact('demande', 'meta'));
    }

    public function telecharger(DemandePersonnel $demande)
    {
        $this->autoriser($demande);
        $demande->load('demandeur', 'decideur');

        return view('demandes.imprimer', compact('demande'));
    }

    public function edit(DemandePersonnel $demande)
    {
        $this->autoriser($demande);
        abort_unless($demande->peutEtreModifieePar(auth()->user()), 403, 'Cette demande ne peut plus être modifiée.');
        $meta = $this->meta();

        return view('demandes.form', compact('demande', 'meta'));
    }

    public function update(Request $request, DemandePersonnel $demande)
    {
        $this->autoriser($demande);
        abort_unless($demande->peutEtreModifieePar(auth()->user()), 403);

        $demande->update($this->valider($request));

        if ($request->has('soumettre')) {
            return $this->soumettre($demande);
        }

        return redirect()->route($this->routePrefix().'.show', $demande)
            ->with('success', 'Demande mise à jour.');
    }

    public function destroy(DemandePersonnel $demande)
    {
        $this->autoriser($demande);
        abort_unless($demande->peutEtreModifieePar(auth()->user()), 403, 'Seuls les brouillons peuvent être supprimés.');

        $demande->delete();

        return redirect()->route($this->routePrefix().'.index')
            ->with('success', 'Demande supprimée.');
    }

    public function soumettre(DemandePersonnel $demande)
    {
        $this->autoriser($demande);
        abort_unless($demande->peutEtreModifieePar(auth()->user()), 422, 'Cette demande ne peut pas être soumise.');

        $destinataires = DB::transaction(function () use ($demande) {
            $demande->update([
                'statut'       => 'soumise',
                'submitted_at' => now(),
            ]);

            $destinataires = $this->decideurs($demande);

            $this->notifier(
                $destinataires,
                $demande,
                $this->meta()['singulier'].' à traiter',
                "{$demande->demandeur->nom_complet} a soumis « {$demande->reference} ». Elle attend votre décision.",
                'validation_requise'
            );

            $this->notifier(
                [$demande->demandeur],
                $demande,
                $this->meta()['singulier'].' soumise',
                "Votre demande {$demande->reference} a été soumise. Elle est en attente de validation par le RH.",
                'info'
            );

            return $destinataires;
        });

        DemandeMailer::envoyer(
            $demande->fresh('demandeur'),
            $destinataires,
            $this->meta()['singulier'].' à traiter',
            "{$demande->demandeur->nom_complet} a soumis une {$this->meta()['singulier']} qui attend votre validation.",
            route($this->routePrefix().'.show', $demande),
            'Traiter la demande'
        );

        return redirect()->route($this->routePrefix().'.show', $demande)
            ->with('success', 'Demande soumise. Le RH a été informé par e-mail.');
    }

    public function annuler(DemandePersonnel $demande)
    {
        $this->autoriser($demande);
        abort_unless(
            $demande->statut === 'soumise' && $demande->demandeur_id === auth()->id(),
            403,
            'Seule une demande soumise peut être retirée.'
        );

        DB::transaction(function () use ($demande) {
            $destinataires = $this->decideurs($demande);
            $demande->update([
                'statut'       => 'brouillon',
                'submitted_at' => null,
            ]);

            $this->notifier(
                $destinataires,
                $demande,
                'Demande retirée',
                "{$demande->demandeur->nom_complet} a retiré la demande {$demande->reference}.",
                'info',
                false
            );
        });

        return redirect()->route($this->routePrefix().'.show', $demande)
            ->with('success', 'La demande est revenue en brouillon.');
    }

    public function approuver(Request $request, DemandePersonnel $demande)
    {
        return $this->decider($request, $demande, 'approuvee');
    }

    public function rejeter(Request $request, DemandePersonnel $demande)
    {
        return $this->decider($request, $demande, 'rejetee');
    }

    private function decider(Request $request, DemandePersonnel $demande, string $decision)
    {
        $this->autoriser($demande);
        abort_unless($demande->peutEtreDecideePar(auth()->user()), 403, 'Seul un utilisateur RH peut valider ou refuser cette demande.');

        $request->validate([
            'commentaire_decision' => $decision === 'rejetee' ? 'required|string|max:2000' : 'nullable|string|max:2000',
        ], [
            'commentaire_decision.required' => 'Le motif du rejet est obligatoire.',
        ]);

        DB::transaction(function () use ($request, $demande, $decision) {
            $demande->update([
                'statut'                => $decision,
                'decideur_id'           => auth()->id(),
                'commentaire_decision'  => $request->commentaire_decision ?: null,
                'decided_at'            => now(),
            ]);

            $approuvee = $decision === 'approuvee';
            $this->notifier(
                [$demande->demandeur],
                $demande,
                $approuvee ? 'Demande approuvée' : 'Demande refusée',
                $approuvee
                    ? "Votre demande {$demande->reference} a été approuvée."
                    : "Votre demande {$demande->reference} a été refusée.".($request->commentaire_decision ? ' Motif : '.$request->commentaire_decision : ''),
                $approuvee ? 'approuve' : 'rejete'
            );
        });

        $demande->refresh()->load('demandeur');
        $approuvee = $decision === 'approuvee';
        $motif = $demande->commentaire_decision;

        DemandeMailer::envoyer(
            $demande,
            [$demande->demandeur],
            $approuvee ? 'Demande approuvée' : 'Demande refusée',
            $approuvee
                ? "Votre {$this->meta()['singulier']} {$demande->reference} a été approuvée par le RH."
                : "Votre {$this->meta()['singulier']} {$demande->reference} a été refusée par le RH.".($motif ? " Motif : {$motif}" : ''),
            route($this->routePrefix().'.show', $demande),
            'Voir ma demande'
        );

        return redirect()->route($this->routePrefix().'.show', $demande)
            ->with('success', $approuvee
                ? 'Demande approuvée. Le demandeur a été informé par e-mail.'
                : 'Demande refusée. Le demandeur a été informé par e-mail.');
    }

    private function valider(Request $request): array
    {
        $type = $this->type();

        $rules = [
            'date_debut' => 'required|date',
            'date_fin'   => 'required|date|after_or_equal:date_debut',
            'motif'      => 'required|string|max:2000',
        ];

        if ($type === 'conge') {
            $rules['type_conge'] = ['required', Rule::in(array_keys(DemandePersonnel::TYPES_CONGE))];
        } else {
            $rules['heure_debut'] = ['nullable', 'date_format:H:i', 'required_with:heure_fin'];
            $rules['heure_fin']   = ['nullable', 'date_format:H:i', 'required_with:heure_debut'];
        }

        $data = $request->validate($rules, [
            'date_debut.required'       => 'La date de début est obligatoire.',
            'date_fin.required'         => 'La date de fin est obligatoire.',
            'date_fin.after_or_equal'   => 'La date de fin doit être postérieure ou égale à la date de début.',
            'motif.required'            => 'Le motif est obligatoire.',
            'type_conge.required'       => 'Le type de congé est obligatoire.',
            'heure_debut.required_with' => 'Indiquez l\'heure de début.',
            'heure_fin.required_with'   => 'Indiquez l\'heure de fin.',
            'heure_fin.after'           => 'L\'heure de fin doit être après l\'heure de début.',
        ]);

        $heureDebut = $type === 'absence' ? ($data['heure_debut'] ?? null) : null;
        $heureFin   = $type === 'absence' ? ($data['heure_fin'] ?? null) : null;

        if ($heureDebut && $heureFin && $heureFin <= $heureDebut) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'heure_fin' => 'L\'heure de fin doit être après l\'heure de début.',
            ]);
        }

        if ($heureDebut && $request->date_debut !== $request->date_fin) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'heure_debut' => 'Les heures ne concernent qu\'une absence sur une seule journée.',
            ]);
        }

        return [
            'type_conge'  => $type === 'conge' ? $data['type_conge'] : null,
            'date_debut'  => $data['date_debut'],
            'date_fin'    => $data['date_fin'],
            'heure_debut' => $heureDebut,
            'heure_fin'   => $heureFin,
            'motif'       => $data['motif'],
        ];
    }

    private function autoriser(DemandePersonnel $demande): void
    {
        abort_unless($demande->type === $this->type(), 404);
        abort_unless($demande->concerne(auth()->user()), 403, 'Cette demande ne vous concerne pas.');
    }

    private function decideurs(DemandePersonnel $demande)
    {
        return User::where('role', 'rh')
            ->where('is_active', true)
            ->where('id', '!=', $demande->demandeur_id)
            ->get();
    }

    private function notifier(iterable $users, DemandePersonnel $demande, string $titre, string $message, string $type, bool $avecLien = true): void
    {
        foreach ($users as $user) {
            MissionNotification::create([
                'user_id'    => $user->id,
                'mission_id' => null,
                'titre'      => $titre,
                'message'    => $message,
                'lien'       => $avecLien ? route($this->routePrefix().'.show', $demande) : null,
                'type'       => $type,
            ]);
        }
    }

    private function type(): string
    {
        $name = request()->route()?->getName() ?? '';

        if (str_starts_with($name, 'conges.')) {
            return 'conge';
        }

        if (str_starts_with($name, 'absences.')) {
            return 'absence';
        }

        abort(404);
    }

    private function routePrefix(): string
    {
        return $this->type() === 'conge' ? 'conges' : 'absences';
    }

    private function meta(): array
    {
        $conge = $this->type() === 'conge';

        return [
            'type'      => $conge ? 'conge' : 'absence',
            'prefix'    => $conge ? 'conges' : 'absences',
            'titre'     => $conge ? 'Demandes de congé' : 'Autorisations d\'absence',
            'singulier' => $conge ? 'Demande de congé' : 'Autorisation d\'absence',
            'nouveau'   => $conge ? 'Nouvelle demande de congé' : 'Nouvelle autorisation d\'absence',
        ];
    }
}
