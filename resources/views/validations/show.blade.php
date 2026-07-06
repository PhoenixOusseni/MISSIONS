@extends('layouts.app')
@section('title', 'Validation — ' . $mission->reference)

@section('content')
<div class="mt-2 max-w-5xl">

{{-- Panneau d'action : visible uniquement si la mission attend validation RAF/AC --}}
@if($mission->statut === 'approuvee_dg')
<div x-data="{ modalRejet: false }" class="card mb-6 border-green-200 bg-green-50">
    <div class="card-body">
        <p class="text-sm font-semibold text-green-700 mb-1">
            <svg class="w-5 h-5 inline -mt-0.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Mission approuvée par le DG — en attente de votre validation
        </p>
        @if($mission->approbateurDG)
        <p class="text-xs text-green-600 mb-4">
            Approuvée par {{ $mission->approbateurDG->nom_complet }}
            @if($mission->approved_dg_at) le {{ $mission->approved_dg_at->format('d/m/Y à H:i') }} @endif
        </p>
        @endif
        <div class="flex flex-wrap gap-3">
            {{-- Valider --}}
            <form method="POST" action="{{ route('validations.valider', $mission) }}">
                @csrf
                <button type="submit" class="btn-success"
                    onclick="return confirm('Valider cette mission ? L\'Agent Comptable pourra ensuite émettre l\'ordre de mission.')">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Valider et autoriser l'ordre de mission
                </button>
            </form>

            {{-- Rejeter --}}
            <button type="button" @click="modalRejet = true" class="btn-danger">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Rejeter
            </button>
        </div>
    </div>

    {{-- Modal Rejet --}}
    <div x-show="modalRejet" x-transition class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6" @click.stop>
            <h3 class="font-semibold text-slate-800 mb-1">Rejeter la mission</h3>
            <p class="text-sm text-slate-500 mb-4">L'agent demandeur sera notifié. Cette action est définitive.</p>
            <form method="POST" action="{{ route('validations.rejeter', $mission) }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label">Motif de rejet <span class="text-red-500">*</span></label>
                    <textarea name="commentaire" rows="4" class="form-textarea"
                              placeholder="Indiquez le motif du rejet..." required minlength="10"></textarea>
                </div>
                <div class="flex gap-3 justify-end">
                    <button type="button" @click="modalRejet = false" class="btn-secondary">Annuler</button>
                    <button type="submit" class="btn-danger">Confirmer le rejet</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- Détail de la mission --}}
@include('missions._detail', ['mission' => $mission])

</div>
@endsection
