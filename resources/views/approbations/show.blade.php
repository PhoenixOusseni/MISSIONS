@extends('layouts.app')
@section('title', 'Approbation DG — ' . $mission->reference)

@section('content')
<div class="mt-2 max-w-5xl">

@if($mission->statut === 'soumise')
<div x-data="{ action: null }" class="mb-6">

    {{-- Boutons d'action --}}
    <div class="card border-blue-200 bg-blue-50 mb-4">
        <div class="card-body">
            <p class="text-sm font-semibold text-blue-700 mb-4">
                <svg class="w-5 h-5 inline -mt-0.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Mission en attente de votre approbation — soumise le {{ $mission->submitted_at?->format('d/m/Y à H:i') }}
            </p>
            <div class="flex flex-wrap gap-3">
                {{-- Approuver --}}
                <form method="POST" action="{{ route('approbations.approuver', $mission) }}">
                    @csrf
                    <button type="submit" class="btn-success"
                        onclick="return confirm('Approuver cette mission et la transmettre au RAF / Agent Comptable ?')">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Approuver la mission
                    </button>
                </form>

                {{-- Renvoyer en révision budgétaire --}}
                <button type="button" @click="action = action === 'revision' ? null : 'revision'" class="btn-warning">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Renvoyer en révision
                </button>

                {{-- Rejeter --}}
                <button type="button" @click="action = action === 'rejet' ? null : 'rejet'" class="btn-danger">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Rejeter
                </button>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════════
         PANNEAU RÉVISION BUDGÉTAIRE — visible quand le DG clique "Renvoyer"
    ════════════════════════════════════════════════════════════════════ --}}
    <div x-show="action === 'revision'" x-collapse class="card border-amber-300 mb-4">
        <div class="card-header bg-amber-50 border-amber-200 p-[10px]">
            <div>
                <h3 class="font-semibold text-amber-800 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Annotations budgétaires — Révision DG
                </h3>
                <p class="text-xs text-amber-600 mt-0.5">Ajoutez un commentaire sur les lignes à corriger. L'agent verra vos annotations dans son formulaire d'édition.</p>
            </div>
        </div>

        @if($errors->has('commentaire'))
        <div class="px-6 pt-4">
            <div class="bg-red-50 border border-red-200 rounded-lg px-4 py-3 text-sm text-red-700">
                {{ $errors->first('commentaire') }}
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('approbations.revision', $mission) }}">
            @csrf

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-amber-200 bg-amber-50/50">
                            <th class="table-th pl-6">Poste de dépense</th>
                            <th class="table-th">Catégorie</th>
                            <th class="table-th text-right">Qté</th>
                            <th class="table-th">Nbr Jours</th>
                            <th class="table-th text-right">Coût unit.</th>
                            <th class="table-th text-right">Montant (XOF)</th>
                            <th class="table-th min-w-[260px]">Commentaire DG</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-amber-100">
                        @forelse($mission->budgetLignes as $ligne)
                        <tr class="hover:bg-amber-50/40 transition-colors">
                            <td class="py-3 pl-6">
                                <p class="font-medium text-slate-800">{{ $ligne->poste }}</p>
                            </td>
                            <td class="py-3 table-td capitalize text-slate-500">
                                {{ $ligne->categorie ?? '—' }}
                            </td>
                            <td class="py-3 table-td text-right text-slate-600">
                                {{ number_format($ligne->quantite, 0) }}
                            </td>
                            <td class="py-3 table-td text-slate-500">
                                {{ $ligne->nbr_jour ?? '—' }}
                            </td>
                            <td class="py-3 table-td text-right text-slate-600">
                                {{ $ligne->cout_unitaire ? number_format($ligne->cout_unitaire, 0, ',', ' ') : '—' }}
                            </td>
                            <td class="py-3 table-td text-right font-semibold text-slate-800">
                                {{ number_format($ligne->montant_previsionnel, 0, ',', ' ') }}
                            </td>
                            <td class="py-3 pr-4">
                                <input type="text"
                                       name="lignes_commentaires[{{ $ligne->id }}]"
                                       value="{{ old("lignes_commentaires.{$ligne->id}", $ligne->commentaire_dg) }}"
                                       placeholder="Ex : Diminuer le montant à 50 000 XOF…"
                                       class="form-input text-sm w-full">
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400 text-sm">Aucune ligne de budget dans cette mission.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-amber-50 border-t border-amber-200">
                            <td colspan="5" class="px-6 py-3 text-right font-semibold text-slate-700 text-sm">Total prévisionnel :</td>
                            <td class="py-3 pr-4 text-right font-bold text-amber-700">
                                {{ number_format($mission->budgetLignes->sum('montant_previsionnel'), 0, ',', ' ') }} XOF
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Commentaire général (optionnel) --}}
            <div class="px-6 py-4 border-t border-amber-200 space-y-3">
                <div>
                    <label class="form-label text-amber-800">Commentaire général <span class="text-slate-400 font-normal">(optionnel)</span></label>
                    <textarea name="commentaire" rows="2" class="form-textarea"
                              placeholder="Remarques générales sur la mission ou le budget…">{{ old('commentaire') }}</textarea>
                </div>
                <div class="flex items-center justify-between">
                    <button type="button" @click="action = null" class="btn-secondary">Annuler</button>
                    <button type="submit" class="btn-warning">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Envoyer les annotations & renvoyer en révision
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════════
         PANNEAU REJET
    ════════════════════════════════════════════════════════════════════ --}}
    <div x-show="action === 'rejet'" x-collapse class="card border-red-200 bg-red-50 mb-4">
        <div class="card-header bg-red-50 border-red-200">
            <h3 class="font-semibold text-red-700">Rejeter définitivement la mission</h3>
        </div>
        <form method="POST" action="{{ route('approbations.rejeter', $mission) }}">
            @csrf
            <div class="card-body space-y-3">
                <p class="text-sm text-red-600">Cette action est définitive. L'agent demandeur sera notifié du rejet.</p>
                <div>
                    <label class="form-label">Motif de rejet <span class="text-red-500">*</span></label>
                    <textarea name="commentaire" rows="3" class="form-textarea"
                              placeholder="Indiquez les raisons du rejet…" required minlength="10"></textarea>
                </div>
                <div class="flex items-center justify-between">
                    <button type="button" @click="action = null" class="btn-secondary">Annuler</button>
                    <button type="submit" class="btn-danger">Confirmer le rejet définitif</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

@if($mission->statut === 'en_revision')
<div class="card mb-6 border-amber-200 bg-amber-50">
    <div class="card-body">
        <p class="text-sm font-semibold text-amber-700">
            <svg class="w-5 h-5 inline -mt-0.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Mission renvoyée en révision à l'agent — en attente de la resoumission.
        </p>
    </div>
</div>
@endif

@include('missions._detail', ['mission' => $mission])

</div>
@endsection
