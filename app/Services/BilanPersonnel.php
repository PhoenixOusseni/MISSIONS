<?php

namespace App\Services;

use App\Models\DemandePersonnel;
use App\Models\Mission;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BilanPersonnel
{
    public const JOURS_CONGE_ANNUEL = 30;

    /** @var list<string> */
    private const STATUTS_MISSION_EFFECTUEE = ['ordre_emis', 'en_cours', 'terminee'];

    public function pour(User $user): Collection
    {
        $aujourdhui = today()->startOfDay();
        $missions = $this->missionsEffectuees($user);
        $conges = DemandePersonnel::query()
            ->where('demandeur_id', $user->id)
            ->where('statut', 'approuvee')
            ->where('type', 'conge')
            ->get();
        $absences = DemandePersonnel::query()
            ->where('demandeur_id', $user->id)
            ->where('statut', 'approuvee')
            ->where('type', 'absence')
            ->get();

        $annees = collect([now()->year]);

        foreach ($missions as $mission) {
            $annees = $annees->merge($this->anneesConcernees($mission->date_debut, $this->finEffectif($mission, $aujourdhui)));
        }
        foreach ($conges as $conge) {
            $annees = $annees->merge($this->anneesConcernees($conge->date_debut, $conge->date_fin));
        }
        foreach ($absences as $absence) {
            $annees = $annees->merge($this->anneesConcernees($absence->date_debut, $absence->date_fin));
        }

        return $annees->unique()->sortDesc()->values()->map(function (int $annee) use ($missions, $conges, $absences, $aujourdhui) {
            $joursConge = $conges
                ->where('type_conge', 'annuel')
                ->sum(fn (DemandePersonnel $conge) => $this->joursOuvresDansAnnee($conge->date_debut, $conge->date_fin, $annee));

            $autresConges = $conges
                ->where('type_conge', '!=', 'annuel')
                ->sum(fn (DemandePersonnel $conge) => $this->joursOuvresDansAnnee($conge->date_debut, $conge->date_fin, $annee));

            $joursMission = $missions->sum(function (Mission $mission) use ($annee, $aujourdhui) {
                return $this->joursCalendairesDansAnnee($mission->date_debut, $this->finEffectif($mission, $aujourdhui), $annee);
            });

            $autorisations = $absences->filter(function (DemandePersonnel $absence) use ($annee) {
                return $absence->date_debut->year <= $annee && $absence->date_fin->year >= $annee;
            })->count();

            return [
                'annee'            => $annee,
                'jours_mission'    => $joursMission,
                'autorisations'    => $autorisations,
                'jours_conge'      => $joursConge,
                'autres_conges'    => $autresConges,
                'jours_restants'   => max(0, self::JOURS_CONGE_ANNUEL - $joursConge),
                'depassement'      => max(0, $joursConge - self::JOURS_CONGE_ANNUEL),
                'quota'            => self::JOURS_CONGE_ANNUEL,
            ];
        });
    }

    private function missionsEffectuees(User $user): Collection
    {
        $commeDemandeur = Mission::query()
            ->where('demandeur_id', $user->id)
            ->whereIn('statut', self::STATUTS_MISSION_EFFECTUEE)
            ->get();

        $commeMembre = Mission::query()
            ->whereHas('membres', fn ($query) => $query->where('user_id', $user->id))
            ->whereIn('statut', self::STATUTS_MISSION_EFFECTUEE)
            ->get();

        return $commeDemandeur->merge($commeMembre)->unique('id')->values();
    }

    private function finEffectif(Mission $mission, Carbon $aujourdhui): Carbon
    {
        $fin = $mission->date_fin->copy()->startOfDay();

        return $fin->gt($aujourdhui) ? $aujourdhui->copy() : $fin;
    }

    private function anneesConcernees(Carbon $debut, Carbon $fin): Collection
    {
        $debut = $debut->copy()->startOfDay();
        $fin = $fin->copy()->startOfDay();

        if ($debut->gt($fin)) {
            return collect();
        }

        return collect(range($debut->year, $fin->year));
    }

    private function joursCalendairesDansAnnee(Carbon $debut, Carbon $fin, int $annee): int
    {
        [$from, $to] = $this->bornes($debut, $fin, $annee);

        if ($from->gt($to)) {
            return 0;
        }

        return (int) round($from->diffInDays($to)) + 1;
    }

    private function joursOuvresDansAnnee(Carbon $debut, Carbon $fin, int $annee): int
    {
        [$from, $to] = $this->bornes($debut, $fin, $annee);

        if ($from->gt($to)) {
            return 0;
        }

        $jours = 0;
        for ($date = $from->copy(); $date->lte($to); $date->addDay()) {
            if (! $date->isWeekend()) {
                $jours++;
            }
        }

        return $jours;
    }

    /** @return array{0: Carbon, 1: Carbon} */
    private function bornes(Carbon $debut, Carbon $fin, int $annee): array
    {
        $from = $debut->copy()->startOfDay();
        $to = $fin->copy()->startOfDay();
        $anneeDebut = Carbon::create($annee, 1, 1)->startOfDay();
        $anneeFin = Carbon::create($annee, 12, 31)->startOfDay();

        if ($from->lt($anneeDebut)) {
            $from = $anneeDebut;
        }
        if ($to->gt($anneeFin)) {
            $to = $anneeFin;
        }

        return [$from, $to];
    }
}
