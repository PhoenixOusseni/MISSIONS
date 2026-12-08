@extends('layouts.app')
@section('title', $meta['titre'])

@section('header-actions')
<a href="{{ route($meta['prefix'].'.create') }}" class="btn-primary btn-sm">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    {{ $meta['nouveau'] }}
</a>
@endsection

@section('content')
@php
    $voitAutres = auth()->user()->isRh();
    $statuts = [
        null         => 'Toutes',
        'brouillon'  => 'Brouillons',
        'soumise'    => 'Soumises',
        'approuvee'  => 'Approuvées',
        'rejetee'    => 'Rejetées',
    ];
@endphp

<div class="mt-2">
    <p class="text-sm text-slate-500 mb-4">
        @if(auth()->user()->isRh())
            Vous voyez vos demandes et celles soumises par le personnel, pour les valider ou les refuser.
        @else
            Vous ne voyez que vos propres demandes. Seul le RH peut les valider ou les refuser.
        @endif
    </p>

    <div class="flex flex-wrap gap-2 mb-6">
        @foreach($statuts as $val => $label)
        <a href="{{ route($meta['prefix'].'.index', $val ? ['statut' => $val] : []) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition-colors {{ $statut === $val ? 'bg-orange-500 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:border-orange-400 hover:text-orange-600' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            @if($demandes->isEmpty())
            <div class="py-20 text-center text-slate-400">
                <p class="font-medium">Aucune demande vous concernant</p>
                <a href="{{ route($meta['prefix'].'.create') }}" class="btn-primary btn-sm mt-4 inline-flex">{{ $meta['nouveau'] }}</a>
            </div>
            @else
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="table-th">Référence</th>
                        @if($voitAutres)
                        <th class="table-th">Demandeur</th>
                        @endif
                        @if($meta['type'] === 'conge')
                        <th class="table-th">Type</th>
                        @endif
                        <th class="table-th">Période</th>
                        <th class="table-th">Durée</th>
                        <th class="table-th">Statut</th>
                        <th class="table-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($demandes as $demande)
                    <tr class="table-row">
                        <td class="table-td font-mono text-xs text-orange-600 font-semibold whitespace-nowrap">{{ $demande->reference }}</td>
                        @if($voitAutres)
                        <td class="table-td">
                            <p class="font-medium text-slate-800">{{ $demande->demandeur->nom_complet }}</p>
                            @if($demande->statut === 'soumise' && $demande->demandeur_id !== auth()->id())
                            <p class="text-xs text-orange-600">À statuer</p>
                            @endif
                        </td>
                        @endif
                        @if($meta['type'] === 'conge')
                        <td class="table-td text-sm text-slate-600">{{ $demande->libelleTypeConge() ?? '—' }}</td>
                        @endif
                        <td class="table-td text-sm text-slate-500 whitespace-nowrap">
                            {{ $demande->date_debut->format('d/m/Y') }}
                            @if(! $demande->date_debut->equalTo($demande->date_fin))
                                <br>{{ $demande->date_fin->format('d/m/Y') }}
                            @endif
                        </td>
                        <td class="table-td text-sm">{{ $demande->duree_libelle }}</td>
                        <td class="table-td"><x-statut-badge :statut="$demande->statut" :libelle="$demande->statut === 'soumise' ? 'Soumise — Att. RH' : null"/></td>
                        <td class="table-td">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route($meta['prefix'].'.show', $demande) }}" class="btn-secondary btn-sm">Voir</a>
                                <a href="{{ route($meta['prefix'].'.telecharger', $demande) }}" class="btn-secondary btn-sm" target="_blank">Télécharger</a>
                                @if($demande->peutEtreModifieePar(auth()->user()))
                                <a href="{{ route($meta['prefix'].'.edit', $demande) }}" class="btn-secondary btn-sm">Modifier</a>
                                <form method="POST" action="{{ route($meta['prefix'].'.destroy', $demande) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger btn-sm" onclick="return confirm('Supprimer ce brouillon ?')">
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
        @if($demandes->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $demandes->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
