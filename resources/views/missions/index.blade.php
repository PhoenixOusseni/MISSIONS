@extends('layouts.app')
@section('title', 'Mes Missions')

@section('header-actions')
<a href="{{ route('missions.create') }}" class="btn-primary btn-sm">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    Nouvelle mission
</a>
@endsection

@section('content')
<div class="mt-2">

{{-- Filtres par statut --}}
@php
$statuts = [
    null                 => 'Toutes',
    'brouillon'          => 'Brouillon',
    'soumise'            => 'Soumises',
    'en_revision'        => 'En révision',
    'validee_comptable'  => 'Validées',
    'approuvee_dg'       => 'Approuvées',
    'ordre_emis'         => 'Ordre émis',
    'terminee'           => 'Terminées',
];
@endphp
<div class="flex flex-wrap gap-2 mb-6">
    @foreach($statuts as $val => $label)
    <a href="{{ route('missions.index', $val ? ['statut' => $val] : []) }}"
       class="px-3 py-1.5 rounded-full text-sm font-medium transition-colors {{ $statut === $val ? 'bg-orange-500 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:border-orange-400 hover:text-orange-600' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

{{-- Tableau --}}
<div class="card">
    <div class="overflow-x-auto">
        @if($missions->isEmpty())
        <div class="py-20 text-center text-slate-400">
            <svg class="w-14 h-14 mx-auto mb-4 opacity-25" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <p class="font-medium">Aucune mission trouvée</p>
            <p class="text-sm mt-1">Créez votre première mission pour commencer</p>
            <a href="{{ route('missions.create') }}" class="btn-primary btn-sm mt-4 inline-flex">Créer une mission</a>
        </div>
        @else
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="table-th">Référence</th>
                    <th class="table-th">Titre</th>
                    <th class="table-th">Projet</th>
                    <th class="table-th">Zone</th>
                    <th class="table-th">Dates</th>
                    <th class="table-th">Durée</th>
                    <th class="table-th">Statut</th>
                    <th class="table-th">Priorité</th>
                    <th class="table-th text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($missions as $mission)
                <tr class="table-row">
                    <td class="table-td font-mono text-xs text-orange-600 font-semibold whitespace-nowrap">
                        {{ $mission->reference }}
                    </td>
                    <td class="table-td">
                        <p class="font-medium text-slate-800 max-w-xs truncate">{{ $mission->titre }}</p>
                        @if($mission->lieu_precis)
                        <p class="text-xs text-slate-400">{{ $mission->lieu_precis }}</p>
                        @endif
                    </td>
                    <td class="table-td">
                        @if($mission->projet)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-mono font-semibold bg-orange-100 text-orange-700">{{ $mission->projet->code }}</span>
                        @else
                        <span class="text-slate-400 text-sm">—</span>
                        @endif
                    </td>
                    <td class="table-td text-slate-500 text-sm">{{ $mission->zone_intervention ?? '—' }}</td>
                    <td class="table-td text-sm text-slate-500 whitespace-nowrap">
                        <span>{{ $mission->date_debut->format('d/m/Y') }}</span><br>
                        <span>{{ $mission->date_fin->format('d/m/Y') }}</span>
                    </td>
                    <td class="table-td text-center">
                        <span class="text-sm font-medium">{{ $mission->duree_jours }}j</span>
                    </td>
                    <td class="table-td"><x-statut-badge :statut="$mission->statut"/></td>
                    <td class="table-td"><x-priorite-badge :priorite="$mission->priorite"/></td>
                    <td class="table-td">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('missions.show', $mission) }}" class="btn-secondary btn-sm">Voir</a>
                            @if($mission->peutEtreModifiee())
                            <a href="{{ route('missions.edit', $mission) }}" class="btn-secondary btn-sm">Modifier</a>
                            @endif
                            @if($mission->peutEtreSoumise())
                            <form method="POST" action="{{ route('missions.soumettre', $mission) }}">
                                @csrf
                                <button type="submit" class="btn-primary btn-sm"
                                    onclick="return confirm('Soumettre cette mission pour validation ?')">Soumettre</button>
                            </form>
                            @endif
                            @if($mission->estBrouillon())
                            <form method="POST" action="{{ route('missions.destroy', $mission) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger btn-sm"
                                    onclick="return confirm('Supprimer cette mission ?')">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
    @if($missions->hasPages())
    <div class="px-6 py-4 border-t border-slate-200">
        {{ $missions->links() }}
    </div>
    @endif
</div>
</div>
@endsection
