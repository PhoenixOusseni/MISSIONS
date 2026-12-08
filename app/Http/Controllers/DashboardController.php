<?php

namespace App\Http\Controllers;

use App\Models\BudgetLigne;
use App\Models\DemandePersonnel;
use App\Models\Mission;
use App\Models\NoteFraisLigne;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // ── Dashboard analytique : DG / RAF / Agent Comptable ──────────────
        if ($user->isDG() || $user->isRaf() || $user->isAgentComptable()) {
            return $this->analytique($request, $user);
        }

        // ── Dashboard agent ─────────────────────────────────────────────────
        $stats = [];
        $recentMissions = collect();

        if ($user->isAgent()) {
            $base = Mission::where('demandeur_id', $user->id);
            $stats = [
                ['label' => 'Total missions',        'value' => (clone $base)->count(),                                                                              'color' => 'blue'],
                ['label' => 'En attente',            'value' => (clone $base)->whereIn('statut', ['soumise', 'approuvee_dg'])->count(),                              'color' => 'amber'],
                ['label' => 'Validées / En cours',   'value' => (clone $base)->whereIn('statut', ['validee_raf', 'ordre_emis', 'en_cours'])->count(),                'color' => 'green'],
                ['label' => 'Terminées',             'value' => (clone $base)->where('statut', 'terminee')->count(),                                                 'color' => 'emerald'],
            ];
            $recentMissions = Mission::where('demandeur_id', $user->id)->latest()->take(5)->get();
        }

        $absents = collect();

        if ($user->isAdmin() || $user->isRh()) {
            $stats = [
                ['label' => 'Total missions',    'value' => Mission::count(),                                                                                   'color' => 'blue'],
                ['label' => 'En cours workflow', 'value' => Mission::whereIn('statut', ['soumise', 'en_revision', 'approuvee_dg', 'validee_raf'])->count(),     'color' => 'amber'],
                ['label' => 'Terminées',         'value' => Mission::where('statut', 'terminee')->count(),                                                      'color' => 'emerald'],
                ['label' => 'Utilisateurs',      'value' => User::where('is_active', true)->count(),                                                            'color' => 'purple'],
            ];
            $recentMissions = Mission::with('demandeur')->latest()->take(5)->get();
        }

        if ($user->isRh()) {
            $absents = $this->personnelAbsent();
            $stats[] = [
                'label' => 'Absents aujourd\'hui',
                'value' => $absents->unique('user_id')->count(),
                'color' => 'red',
            ];
        }

        if ($user->isChefComptable()) {
            $stats = [['label' => 'Total missions', 'value' => Mission::count(), 'color' => 'blue']];
            $recentMissions = Mission::latest()->take(5)->get();
        }

        return view('dashboard.index', compact('stats', 'recentMissions', 'absents'));
    }

    private function personnelAbsent()
    {
        $aujourdhui = today();
        $lignes = collect();

        $missions = Mission::with(['demandeur', 'membres.user'])
            ->whereDate('date_debut', '<=', $aujourdhui)
            ->whereDate('date_fin', '>=', $aujourdhui)
            ->whereIn('statut', ['approuvee_dg', 'validee_raf', 'ordre_emis', 'en_cours'])
            ->get();

        foreach ($missions as $mission) {
            $personnes = collect([$mission->demandeur])
                ->merge($mission->membres->map->user)
                ->filter()
                ->unique('id');

            foreach ($personnes as $personne) {
                $lignes->push([
                    'user_id' => $personne->id,
                    'nom'     => $personne->nom_complet,
                    'poste'   => $personne->poste,
                    'cause'   => 'Mission',
                    'detail'  => $mission->titre,
                    'debut'   => $mission->date_debut,
                    'fin'     => $mission->date_fin,
                    'url'     => route('missions.show', $mission),
                    'couleur' => 'orange',
                ]);
            }
        }

        $demandes = DemandePersonnel::with('demandeur')
            ->where('statut', 'approuvee')
            ->whereDate('date_debut', '<=', $aujourdhui)
            ->whereDate('date_fin', '>=', $aujourdhui)
            ->get();

        foreach ($demandes as $demande) {
            if (! $this->absenceEnCours($demande)) {
                continue;
            }

            $estConge = $demande->type === 'conge';
            $lignes->push([
                'user_id' => $demande->demandeur_id,
                'nom'     => $demande->demandeur->nom_complet,
                'poste'   => $demande->demandeur->poste,
                'cause'   => $estConge ? 'Congé' : 'Autorisation d\'absence',
                'detail'  => $estConge ? ($demande->libelleTypeConge() ?? 'Congé') : 'Autorisation d\'absence',
                'debut'   => $demande->date_debut,
                'fin'     => $demande->date_fin,
                'url'     => route($estConge ? 'conges.show' : 'absences.show', $demande),
                'couleur' => $estConge ? 'blue' : 'amber',
            ]);
        }

        return $lignes->sortBy('nom')->values();
    }

    private function absenceEnCours(DemandePersonnel $demande): bool
    {
        if (! $demande->heure_debut || ! $demande->heure_fin || ! $demande->date_debut->isToday()) {
            return true;
        }

        $now = now()->format('H:i:s');

        return $now >= (string) $demande->heure_debut && $now <= (string) $demande->heure_fin;
    }

    // ──────────────────────────────────────────────────────────────────────────
    private function analytique(Request $request, User $user)
    {
        // Filtres
        $agentId   = $request->get('agent_id');
        $dateDebut = $request->get('date_debut');
        $dateFin   = $request->get('date_fin');
        $zone      = $request->get('zone');
        $statut    = $request->get('statut');

        $base = Mission::query()
            ->when($agentId,   fn($q) => $q->where('demandeur_id', $agentId))
            ->when($dateDebut, fn($q) => $q->where('date_debut', '>=', $dateDebut))
            ->when($dateFin,   fn($q) => $q->where('date_fin', '<=', $dateFin))
            ->when($zone,      fn($q) => $q->where('zone_intervention', 'like', "%$zone%"))
            ->when($statut,    fn($q) => $q->where('statut', $statut));

        $ids = (clone $base)->pluck('id');

        // ── KPIs ───────────────────────────────────────────────────────────
        $totalMissions   = $ids->count();
        $totalBudget     = BudgetLigne::whereIn('mission_id', $ids)->sum('montant_previsionnel');
        $totalJustifie   = NoteFraisLigne::whereHas(
                               'noteFrais', fn($q) => $q->whereIn('mission_id', $ids)
                           )->sum('montant');
        $enCoursCount    = (clone $base)->whereIn('statut', ['soumise', 'approuvee_dg', 'validee_raf', 'ordre_emis', 'en_cours'])->count();
        $termineesCount  = (clone $base)->where('statut', 'terminee')->count();
        $budgetMoyen     = $totalMissions > 0 ? round($totalBudget / $totalMissions) : 0;

        // ── Chart 1 : missions par statut ─────────────────────────────────
        $parStatut = (clone $base)
            ->selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut')
            ->toArray();

        // ── Chart 2 : missions par mois (12 derniers mois) ────────────────
        $parMois = Mission::whereIn('id', $ids)
            ->where('date_debut', '>=', now()->subMonths(11)->startOfMonth())
            ->selectRaw("DATE_FORMAT(date_debut, '%Y-%m') as mois, count(*) as total")
            ->groupBy('mois')
            ->orderBy('mois')
            ->pluck('total', 'mois')
            ->toArray();

        // Remplir les mois manquants
        $moisLabels = [];
        for ($i = 11; $i >= 0; $i--) {
            $key = now()->subMonths($i)->format('Y-m');
            $moisLabels[$key] = $parMois[$key] ?? 0;
        }

        // ── Chart 3 : budget par zone ─────────────────────────────────────
        $budgetParZone = BudgetLigne::whereIn('mission_id', $ids)
            ->join('missions', 'missions.id', '=', 'budget_lignes.mission_id')
            ->whereNotNull('missions.zone_intervention')
            ->selectRaw('missions.zone_intervention as zone, SUM(budget_lignes.montant_previsionnel) as total')
            ->groupBy('missions.zone_intervention')
            ->orderByDesc('total')
            ->limit(8)
            ->pluck('total', 'zone')
            ->toArray();

        // ── Chart 4 : missions par agent (top 8) ─────────────────────────
        $parAgent = (clone $base)
            ->join('users', 'users.id', '=', 'missions.demandeur_id')
            ->selectRaw("CONCAT(users.prenom, ' ', users.nom) as agent_nom, count(*) as total")
            ->groupBy('missions.demandeur_id', 'users.prenom', 'users.nom')
            ->orderByDesc('total')
            ->limit(8)
            ->pluck('total', 'agent_nom')
            ->toArray();

        // ── Liste missions paginée ─────────────────────────────────────────
        $missions = (clone $base)
            ->with('demandeur')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // ── Données pour les sélecteurs ───────────────────────────────────
        $agents = User::where('is_active', true)
            ->where('role', 'agent')
            ->orderBy('nom')
            ->get();

        $zones = Mission::whereNotNull('zone_intervention')
            ->distinct()
            ->orderBy('zone_intervention')
            ->pluck('zone_intervention');

        $statutsLabels = [
            'brouillon'          => 'Brouillon',
            'soumise'            => 'Soumise',
            'en_revision'        => 'En révision',
            'approuvee_dg'       => 'Approuvée DG',
            'validee_raf'        => 'Validée RAF',
            'ordre_emis'         => 'Ordre émis',
            'en_cours'           => 'En cours',
            'terminee'           => 'Terminée',
            'rejetee_dg'         => 'Rejetée DG',
            'rejetee_raf'        => 'Rejetée RAF',
            'rejetee_comptable'  => 'Rejetée AC',
        ];

        return view('dashboard.analytique', compact(
            'totalMissions', 'totalBudget', 'totalJustifie', 'enCoursCount',
            'termineesCount', 'budgetMoyen',
            'parStatut', 'moisLabels', 'budgetParZone', 'parAgent',
            'missions', 'agents', 'zones', 'statutsLabels',
            'agentId', 'dateDebut', 'dateFin', 'zone', 'statut',
        ));
    }
}
