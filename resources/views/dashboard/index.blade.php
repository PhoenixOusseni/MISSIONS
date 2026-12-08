@extends('layouts.app')
@section('title', 'Tableau de bord')

@section('content')
@php
$colorMap = [
    'blue'    => 'bg-blue-50 text-blue-600 border-blue-200',
    'amber'   => 'bg-amber-50 text-amber-600 border-amber-200',
    'green'   => 'bg-green-50 text-green-600 border-green-200',
    'emerald' => 'bg-emerald-50 text-emerald-600 border-emerald-200',
    'red'     => 'bg-red-50 text-red-600 border-red-200',
    'purple'  => 'bg-purple-50 text-purple-600 border-purple-200',
    'orange'  => 'bg-orange-50 text-orange-600 border-orange-200',
];
@endphp

{{-- Salutation --}}
<div class="mt-2 mb-6">
    <h2 class="text-2xl font-bold text-slate-800">Bonjour, {{ auth()->user()->prenom }} 👋</h2>
    <p class="text-slate-500 text-sm mt-1">
        {{ now()->translatedFormat('l d F Y') }} —
        <span class="font-medium text-orange-500">{{ auth()->user()->libelle_role }}</span>
    </p>
</div>

@if(auth()->user()->isRh())
<div class="card mb-8">
    <div class="card-header">
        <h3 class="font-semibold text-slate-800">Absents du service aujourd'hui</h3>
        <span class="text-xs font-medium text-slate-400">{{ $absents->unique('user_id')->count() }} personne(s)</span>
    </div>
    @if($absents->isEmpty())
    <div class="py-10 text-center text-slate-400 text-sm">Tout le personnel est présent.</div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="table-th">Agent</th>
                    <th class="table-th">Cause</th>
                    <th class="table-th">Détail</th>
                    <th class="table-th">Période</th>
                    <th class="table-th"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($absents as $absent)
                <tr class="table-row">
                    <td class="table-td">
                        <p class="font-medium text-slate-800">{{ $absent['nom'] }}</p>
                        <p class="text-xs text-slate-400">{{ $absent['poste'] ?: '—' }}</p>
                    </td>
                    <td class="table-td">
                        @php
                            $causeClass = match ($absent['couleur']) {
                                'blue' => 'badge-blue',
                                'amber' => 'badge-amber',
                                default => 'badge-orange',
                            };
                        @endphp
                        <span class="{{ $causeClass }}">{{ $absent['cause'] }}</span>
                    </td>
                    <td class="table-td text-slate-600">{{ $absent['detail'] }}</td>
                    <td class="table-td text-slate-500 text-xs whitespace-nowrap">
                        {{ $absent['debut']->format('d/m/Y') }} → {{ $absent['fin']->format('d/m/Y') }}
                    </td>
                    <td class="table-td text-right">
                        <a href="{{ $absent['url'] }}" class="btn-secondary btn-sm">Voir</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endif

{{-- Stats cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach($stats as $stat)
    @php $c = $colorMap[$stat['color']] ?? 'bg-slate-50 text-slate-600 border-slate-200'; @endphp
    <div class="card p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl border {{ $c }} flex items-center justify-center flex-shrink-0">
            <span class="text-2xl font-bold">{{ $stat['value'] }}</span>
        </div>
        <p class="text-sm font-medium text-slate-600 leading-tight">{{ $stat['label'] }}</p>
    </div>
    @endforeach
</div>

{{-- Missions récentes --}}
<div class="card">
    <div class="card-header">
        <h3 class="font-semibold text-slate-800">
            @if(auth()->user()->isAgent()) Mes dernières missions
            @elseif(auth()->user()->isDG()) Missions en attente d'approbation (DG)
            @elseif(auth()->user()->isRaf()) Missions à valider après DG
            @elseif(auth()->user()->isAgentComptable()) Missions à traiter
            @else Missions récentes
            @endif
        </h3>
        @if(auth()->user()->isAgent())
        <a href="{{ route('missions.create') }}" class="btn-primary btn-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle mission
        </a>
        @endif
    </div>
    <div class="overflow-x-auto">
        @if($recentMissions->isEmpty())
        <div class="py-16 text-center text-slate-400">
            <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <p class="text-sm">Aucune mission pour le moment</p>
        </div>
        @else
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="table-th">Référence</th>
                    <th class="table-th">Titre</th>
                    <th class="table-th">Zone</th>
                    <th class="table-th">Période</th>
                    <th class="table-th">Statut</th>
                    <th class="table-th">Priorité</th>
                    <th class="table-th"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentMissions as $mission)
                <tr class="table-row">
                    <td class="table-td font-mono text-xs text-orange-600 font-semibold">{{ $mission->reference }}</td>
                    <td class="table-td font-medium max-w-xs truncate">{{ $mission->titre }}</td>
                    <td class="table-td text-slate-500">{{ $mission->zone_intervention ?? '—' }}</td>
                    <td class="table-td text-slate-500 text-xs">
                        {{ $mission->date_debut->format('d/m/Y') }} → {{ $mission->date_fin->format('d/m/Y') }}
                    </td>
                    <td class="table-td"><x-statut-badge :statut="$mission->statut"/></td>
                    <td class="table-td"><x-priorite-badge :priorite="$mission->priorite"/></td>
                    <td class="table-td">
                        <a href="{{ route('missions.show', $mission) }}" class="btn-secondary btn-sm">Voir</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
