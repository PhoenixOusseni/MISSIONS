@extends('layouts.app')
@section('title', 'Validations — Missions approuvées par le DG')

@section('content')
<div class="mt-2">

{{-- Stats --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="card p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center">
            <span class="text-2xl font-bold text-amber-600">{{ $stats['en_attente'] }}</span>
        </div>
        <p class="text-sm font-medium text-slate-600">En attente de validation</p>
    </div>
    <div class="card p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-green-50 border border-green-200 flex items-center justify-center">
            <span class="text-2xl font-bold text-green-600">{{ $stats['validees'] }}</span>
        </div>
        <p class="text-sm font-medium text-slate-600">Validées ce mois</p>
    </div>
    <div class="card p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-red-50 border border-red-200 flex items-center justify-center">
            <span class="text-2xl font-bold text-red-600">{{ $stats['rejetees'] }}</span>
        </div>
        <p class="text-sm font-medium text-slate-600">Rejetées</p>
    </div>
</div>

{{-- Filtre priorité --}}
<div class="flex gap-2 mb-4">
    @foreach([null => 'Toutes', 'tres_urgente' => 'Très urgentes', 'urgente' => 'Urgentes', 'normale' => 'Normales'] as $val => $label)
    <a href="{{ route('validations.index', $val ? ['priorite' => $val] : []) }}"
       class="px-3 py-1.5 rounded-full text-sm font-medium transition-colors {{ $priorite === $val ? 'bg-orange-500 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:border-orange-400 hover:text-orange-600' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

{{-- Tableau --}}
<div class="card">
    <div class="overflow-x-auto">
        @if($missions->isEmpty())
        <div class="py-20 text-center text-slate-400">
            <svg class="w-14 h-14 mx-auto mb-4 opacity-25" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="font-medium">Aucune mission en attente de validation</p>
            <p class="text-sm mt-1">Les missions apparaissent ici après approbation du Directeur Général.</p>
        </div>
        @else
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="table-th">Référence</th>
                    <th class="table-th">Titre</th>
                    <th class="table-th">Agent demandeur</th>
                    <th class="table-th">Approuvée par DG le</th>
                    <th class="table-th">Zone</th>
                    <th class="table-th">Priorité</th>
                    <th class="table-th">Révisions</th>
                    <th class="table-th"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($missions as $mission)
                <tr class="table-row {{ $mission->priorite === 'tres_urgente' ? 'bg-red-50/50' : '' }}">
                    <td class="table-td font-mono text-xs text-orange-600 font-semibold">{{ $mission->reference }}</td>
                    <td class="table-td">
                        <p class="font-medium max-w-xs truncate">{{ $mission->titre }}</p>
                    </td>
                    <td class="table-td">
                        <p class="text-sm font-medium">{{ $mission->demandeur->nom_complet }}</p>
                        <p class="text-xs text-slate-400">{{ $mission->demandeur->poste }}</p>
                    </td>
                    <td class="table-td text-sm whitespace-nowrap text-slate-500">
                        {{ $mission->approbateurDG?->nom_complet ?? '—' }}
                        @if($mission->approved_dg_at)
                        <p class="text-xs">{{ $mission->approved_dg_at->format('d/m/Y H:i') }}</p>
                        @endif
                    </td>
                    <td class="table-td text-slate-500">{{ $mission->zone_intervention ?? '—' }}</td>
                    <td class="table-td"><x-priorite-badge :priorite="$mission->priorite"/></td>
                    <td class="table-td text-center">
                        @if($mission->nb_revisions > 0)
                        <span class="badge badge-amber">{{ $mission->nb_revisions }}</span>
                        @else <span class="text-slate-300">—</span>
                        @endif
                    </td>
                    <td class="table-td">
                        <a href="{{ route('validations.show', $mission) }}" class="btn-primary btn-sm">
                            Valider
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
    @if($missions->hasPages())
    <div class="px-6 py-4 border-t border-slate-200">{{ $missions->links() }}</div>
    @endif
</div>
</div>
@endsection
