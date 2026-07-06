@extends('layouts.app')
@section('title', 'Ordres de Mission')

@section('content')
<div class="mt-2" x-data="{ tab: {{ $aEmettre->isEmpty() ? "'emis'" : "'emettre'" }} }">

{{-- Tabs --}}
<div class="flex gap-1 bg-white border border-slate-200 rounded-xl p-1 mb-6 w-fit">
    <button @click="tab='emettre'"
            :class="tab==='emettre' ? 'bg-orange-500 text-white shadow-sm' : 'text-slate-600 hover:text-slate-800'"
            class="text-sm font-medium py-2 px-6 rounded-lg transition-colors flex items-center gap-2">
        À émettre
        @if($aEmettre->count())
        <span class="bg-white text-orange-500 text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">{{ $aEmettre->count() }}</span>
        @endif
    </button>
    <button @click="tab='emis'"
            :class="tab==='emis' ? 'bg-orange-500 text-white shadow-sm' : 'text-slate-600 hover:text-slate-800'"
            class="text-sm font-medium py-2 px-6 rounded-lg transition-colors">
        Ordres émis
    </button>
</div>

{{-- À émettre --}}
<div x-show="tab === 'emettre'">
    <div class="card">
        <div class="overflow-x-auto">
            @if($aEmettre->isEmpty())
            <div class="py-20 text-center text-slate-400">
                <svg class="w-14 h-14 mx-auto mb-4 opacity-25" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="font-medium">Aucune mission en attente d'ordre</p>
            </div>
            @else
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="table-th">Référence</th>
                        <th class="table-th">Titre</th>
                        <th class="table-th">Agent</th>
                        <th class="table-th">Zone / Lieu</th>
                        <th class="table-th">Dates</th>
                        <th class="table-th">Budget total</th>
                        <th class="table-th">Priorité</th>
                        <th class="table-th"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($aEmettre as $mission)
                    <tr class="table-row {{ $mission->priorite === 'tres_urgente' ? 'bg-red-50/50' : '' }}">
                        <td class="table-td font-mono text-xs text-orange-600 font-semibold">{{ $mission->reference }}</td>
                        <td class="table-td font-medium max-w-xs truncate">{{ $mission->titre }}</td>
                        <td class="table-td">
                            <p class="text-sm font-medium">{{ $mission->demandeur->nom_complet }}</p>
                            <p class="text-xs text-slate-400">{{ $mission->demandeur->poste }}</p>
                        </td>
                        <td class="table-td text-slate-500 text-sm">
                            {{ $mission->zone_intervention }}<br>
                            <span class="text-xs">{{ $mission->lieu_precis }}</span>
                        </td>
                        <td class="table-td text-xs whitespace-nowrap">
                            {{ $mission->date_debut->format('d/m/Y') }}<br>{{ $mission->date_fin->format('d/m/Y') }}
                        </td>
                        <td class="table-td font-semibold text-slate-700">
                            {{ number_format($mission->budgetLignes->sum('montant_previsionnel'), 0, ',', ' ') }} XOF
                        </td>
                        <td class="table-td"><x-priorite-badge :priorite="$mission->priorite"/></td>
                        <td class="table-td">
                            <a href="{{ route('ordres.show', $mission) }}" class="btn-primary btn-sm">
                                Émettre l'ordre
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>

{{-- Émis --}}
<div x-show="tab === 'emis'">
    <div class="card">
        <div class="overflow-x-auto">
            @if($emis->isEmpty())
            <div class="py-20 text-center text-slate-400">
                <svg class="w-14 h-14 mx-auto mb-4 opacity-25" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <p class="font-medium">Aucun ordre émis</p>
            </div>
            @else
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="table-th">N° Ordre</th>
                        <th class="table-th">Référence mission</th>
                        <th class="table-th">Titre</th>
                        <th class="table-th">Agent</th>
                        <th class="table-th">Statut</th>
                        <th class="table-th">Date émission</th>
                        <th class="table-th">Impressions</th>
                        <th class="table-th"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($emis as $mission)
                    <tr class="table-row">
                        <td class="table-td font-mono text-xs font-semibold text-purple-600">
                            {{ $mission->ordreMission?->numero_ordre ?? '—' }}
                        </td>
                        <td class="table-td font-mono text-xs text-orange-600">{{ $mission->reference }}</td>
                        <td class="table-td font-medium max-w-xs truncate">{{ $mission->titre }}</td>
                        <td class="table-td text-sm">{{ $mission->demandeur->nom_complet }}</td>
                        <td class="table-td"><x-statut-badge :statut="$mission->statut"/></td>
                        <td class="table-td text-sm text-slate-500">
                            {{ $mission->ordreMission?->date_emission->format('d/m/Y') ?? '—' }}
                        </td>
                        <td class="table-td text-center text-sm">
                            {{ $mission->ordreMission?->nb_impressions ?? 0 }}
                        </td>
                        <td class="table-td">
                            <div class="flex gap-2">
                                <a href="{{ route('ordres.show', $mission) }}" class="btn-secondary btn-sm">Voir</a>
                                @if($mission->ordreMission)
                                <a href="{{ route('ordres.imprimer', $mission) }}" target="_blank" class="btn-primary btn-sm">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    Imprimer
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
        @if($emis->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">{{ $emis->links() }}</div>
        @endif
    </div>
</div>

</div>
@endsection
