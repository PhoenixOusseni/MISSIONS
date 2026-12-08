@extends('layouts.app')
@section('title', $demande->reference)

@section('header-actions')
<a href="{{ route($meta['prefix'].'.telecharger', $demande) }}" class="btn-secondary btn-sm" target="_blank">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
    Télécharger
</a>
@if($demande->peutEtreModifieePar(auth()->user()))
<a href="{{ route($meta['prefix'].'.edit', $demande) }}" class="btn-secondary btn-sm">Modifier</a>
<form method="POST" action="{{ route($meta['prefix'].'.soumettre', $demande) }}" class="inline">
    @csrf
    <button type="submit" class="btn-primary btn-sm" onclick="return confirm('Soumettre cette demande ?')">Soumettre</button>
</form>
@endif
@endsection

@section('content')
<div class="mt-2 max-w-3xl space-y-6">
    <div class="card">
        <div class="card-body">
            <p class="text-xs font-mono text-orange-500 font-semibold mb-1">{{ $demande->reference }}</p>
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-xl font-bold text-slate-800">{{ $meta['singulier'] }}</h2>
                <x-statut-badge :statut="$demande->statut" :libelle="$demande->statut === 'soumise' ? 'Soumise — Att. RH' : null"/>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6 pt-6 border-t border-slate-100">
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">Demandeur</p>
                    <p class="text-sm font-medium mt-1">{{ $demande->demandeur->nom_complet }}</p>
                    <p class="text-xs text-slate-400">{{ $demande->demandeur->poste }}</p>
                </div>
                @if($demande->libelleTypeConge())
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">Type de congé</p>
                    <p class="text-sm font-medium mt-1">{{ $demande->libelleTypeConge() }}</p>
                </div>
                @endif
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">Période</p>
                    <p class="text-sm font-medium mt-1">
                        {{ $demande->date_debut->format('d/m/Y') }}
                        @if(! $demande->date_debut->equalTo($demande->date_fin))
                            → {{ $demande->date_fin->format('d/m/Y') }}
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">Durée</p>
                    <p class="text-sm font-medium mt-1">{{ $demande->duree_libelle }}</p>
                </div>
            </div>

            <div class="mt-6">
                <p class="text-xs text-slate-400 uppercase tracking-wide">Motif</p>
                <p class="text-sm text-slate-700 mt-1 whitespace-pre-line">{{ $demande->motif }}</p>
            </div>

            @if($demande->submitted_at)
            <p class="text-xs text-slate-400 mt-6">Soumise le {{ $demande->submitted_at->format('d/m/Y à H:i') }}</p>
            @endif
        </div>
    </div>

    @if(in_array($demande->statut, ['approuvee', 'rejetee']))
    <div class="card">
        <div class="card-header">
            <h3 class="font-semibold text-slate-700">Décision</h3>
            <x-statut-badge :statut="$demande->statut"/>
        </div>
        <div class="card-body text-sm text-slate-600">
            <p>Statuée par {{ $demande->decideur?->nom_complet ?? '—' }} le {{ $demande->decided_at?->format('d/m/Y à H:i') }}.</p>
            @if($demande->commentaire_decision)
            <p class="mt-2 whitespace-pre-line">{{ $demande->commentaire_decision }}</p>
            @endif
        </div>
    </div>
    @endif

    @if($demande->statut === 'soumise' && $demande->demandeur_id === auth()->id())
    <form method="POST" action="{{ route($meta['prefix'].'.annuler', $demande) }}">
        @csrf
        <button type="submit" class="btn-secondary" onclick="return confirm('Retirer cette demande et la remettre en brouillon ?')">
            Retirer la demande
        </button>
    </form>
    @endif

    @if($demande->peutEtreDecideePar(auth()->user()))
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <form method="POST" action="{{ route($meta['prefix'].'.approuver', $demande) }}" class="card">
            @csrf
            <div class="card-header"><h3 class="font-semibold text-green-700">Approuver</h3></div>
            <div class="card-body space-y-3">
                <textarea name="commentaire_decision" rows="3" class="form-textarea" placeholder="Commentaire (optionnel)"></textarea>
                <button type="submit" class="btn-success" onclick="return confirm('Approuver cette demande ?')">Approuver</button>
            </div>
        </form>
        <form method="POST" action="{{ route($meta['prefix'].'.rejeter', $demande) }}" class="card">
            @csrf
            <div class="card-header"><h3 class="font-semibold text-red-700">Rejeter</h3></div>
            <div class="card-body space-y-3">
                <textarea name="commentaire_decision" rows="3" class="form-textarea" placeholder="Motif du rejet" required></textarea>
                <button type="submit" class="btn-danger" onclick="return confirm('Rejeter cette demande ?')">Rejeter</button>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection
