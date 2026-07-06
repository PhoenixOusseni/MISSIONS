@extends('layouts.app')
@section('title', 'Note de frais — ' . $mission->reference)

@section('content')
<div class="mt-2 max-w-5xl">

    {{-- En-tête --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Note de frais</h2>
            <p class="text-sm text-slate-500 mt-0.5">Mission {{ $mission->reference }} — {{ $mission->titre }}</p>
        </div>
        <a href="{{ route('missions.show', $mission) }}" class="btn-secondary btn-sm">← Retour à la mission</a>
    </div>

    @if($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 rounded-xl px-5 py-4">
        <ul class="list-disc list-inside text-red-600 text-sm">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    @php
        $budgetLignes = $mission->budgetLignes;
        $avanceRecue  = $budgetLignes->sum('montant_previsionnel');

        // Pré-remplir depuis la note existante ou depuis les lignes du budget
        if ($noteFrais) {
            $lignesInitiales = $noteFrais->load('lignes')->lignes->map(fn($l) => [
                'budget_ligne_id'           => $l->budget_ligne_id,
                'libelle'                   => $l->libelle,
                'montant'                   => $l->montant,
                'type_piece_justificative'  => $l->type_piece_justificative,
                'observation'               => $l->observation,
            ])->values()->toArray();
        } else {
            $lignesInitiales = $budgetLignes->map(fn($l) => [
                'budget_ligne_id'           => $l->id,
                'libelle'                   => $l->poste . ($l->categorie ? ' + ' . ucfirst($l->categorie) : ''),
                'montant'                   => $l->montant_previsionnel,
                'type_piece_justificative'  => null,
                'observation'               => null,
            ])->values()->toArray();
        }
    @endphp

    <form method="POST" action="{{ route('notes_frais.store', $mission) }}"
          x-data='{
            lignes: {{ json_encode($lignesInitiales) }},
            avanceRecue: {{ $avanceRecue }},
            totalJustifie() {
                return this.lignes.reduce((s, l) => s + (parseFloat(l.montant) || 0), 0);
            },
            reste() {
                return this.avanceRecue - this.totalJustifie();
            },
            resteAbs() {
                return Math.abs(this.reste());
            },
            resteLabel() {
                return this.reste() >= 0 ? "Reste à reverser" : "Reste à percevoir";
            },
            fmt(n) {
                return Math.round(Math.abs(parseFloat(n) || 0)).toLocaleString("fr-FR");
            }
          }'>
        @csrf

        {{-- Informations générales --}}
        <div class="card mb-6">
            <div class="card-header bg-orange-50 border-orange-200">
                <h3 class="font-semibold text-orange-700">Informations</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">Nom & Prénom</label>
                    <input type="text" class="form-input bg-slate-50" value="{{ $mission->demandeur->nom_complet }}" readonly>
                </div>
                <div>
                    <label class="form-label">Date de la note <span class="text-red-500">*</span></label>
                    <input type="date" name="date_note" class="form-input"
                           value="{{ old('date_note', $noteFrais?->date_note?->format('Y-m-d') ?? today()->format('Y-m-d')) }}" required>
                </div>
                <div>
                    <label class="form-label">Activité / Mission</label>
                    <input type="text" class="form-input bg-slate-50" value="{{ $mission->titre }}" readonly>
                </div>
            </div>
        </div>

        {{-- Tableau des dépenses --}}
        <div class="card mb-6">
            <div class="card-header bg-orange-50 border-orange-200">
                <h3 class="font-semibold text-orange-700">Dépenses justifiées</h3>
                <p class="text-xs text-slate-500">(joindre pièces justificatives)</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50">
                            <th class="table-th pl-6 w-1/3">Libellé des dépenses</th>
                            <th class="table-th text-right w-32">Montant (XOF)</th>
                            <th class="table-th w-48">Type de pièce justificative</th>
                            <th class="table-th">Observation</th>
                            <th class="table-th w-8"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(l, i) in lignes" :key="i">
                            <tr class="border-b border-slate-100">
                                <input type="hidden" :name="`lignes[${i}][budget_ligne_id]`" :value="l.budget_ligne_id ?? ''">
                                <td class="py-2 pl-6 pr-2">
                                    <input type="text" :name="`lignes[${i}][libelle]`" x-model="l.libelle"
                                           class="form-input text-sm w-full" placeholder="Libellé" required>
                                </td>
                                <td class="py-2 pr-2">
                                    <input type="number" :name="`lignes[${i}][montant]`" x-model="l.montant"
                                           class="form-input text-sm w-full text-right" min="0" placeholder="0">
                                </td>
                                <td class="py-2 pr-2">
                                    <input type="text" :name="`lignes[${i}][type_piece_justificative]`"
                                           x-model="l.type_piece_justificative"
                                           class="form-input text-sm w-full" placeholder="Ex : Reçu, Facture, Tiké…">
                                </td>
                                <td class="py-2 pr-2">
                                    <input type="text" :name="`lignes[${i}][observation]`" x-model="l.observation"
                                           class="form-input text-sm w-full" placeholder="Observation">
                                </td>
                                <td class="py-2 pr-2">
                                    <button type="button" @click="lignes.splice(i,1)"
                                            class="text-red-400 hover:text-red-600">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-slate-300 bg-slate-50 font-semibold">
                            <td class="py-3 pl-6 text-slate-700">TOTAL justifié</td>
                            <td class="py-3 pr-2 text-right text-slate-800" x-text="fmt(totalJustifie()) + ' XOF'"></td>
                            <td colspan="3"></td>
                        </tr>
                        <tr class="border-t border-slate-200 bg-blue-50/50">
                            <td class="py-3 pl-6 font-semibold text-blue-700">Avance reçue</td>
                            <td class="py-3 pr-2 text-right font-semibold text-blue-700"
                                x-text="fmt(avanceRecue) + ' XOF'"></td>
                            <td colspan="3"></td>
                        </tr>
                        <tr class="border-t border-slate-200"
                            :class="reste() >= 0 ? 'bg-amber-50' : 'bg-green-50'">
                            <td class="py-3 pl-6 font-bold"
                                :class="reste() >= 0 ? 'text-amber-700' : 'text-green-700'"
                                x-text="resteLabel()"></td>
                            <td class="py-3 pr-2 text-right font-bold"
                                :class="reste() >= 0 ? 'text-amber-700' : 'text-green-700'"
                                x-text="fmt(resteAbs()) + ' XOF'"></td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="px-6 py-3 border-t border-slate-200">
                <button type="button"
                        @click="lignes.push({budget_ligne_id:'',libelle:'',montant:'',type_piece_justificative:'',observation:''})"
                        class="w-full border-2 border-dashed border-slate-300 rounded-lg py-2 text-sm text-slate-500 hover:border-orange-400 hover:text-orange-500 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Ajouter une ligne
                </button>
            </div>
        </div>

        {{-- Justification & reversement --}}
        <div class="card mb-6">
            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Justifié le</label>
                    <input type="date" name="justifie_le" class="form-input"
                           value="{{ old('justifie_le', $noteFrais?->justifie_le?->format('Y-m-d')) }}">
                </div>
                <div>
                    <label class="form-label">Reversement fait le</label>
                    <input type="date" name="reversement_fait_le" class="form-input"
                           value="{{ old('reversement_fait_le', $noteFrais?->reversement_fait_le?->format('Y-m-d')) }}">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('missions.show', $mission) }}" class="btn-secondary">Annuler</a>
            <div class="flex gap-3">
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Enregistrer la note de frais
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
