@extends('layouts.app')
@section('title', 'Modifier — ' . $mission->reference)

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.snow.css">

@php
$budData = $mission->budgetLignes->map(fn($l) => [
    'id'           => $l->id,
    'poste'        => $l->poste,
    'categorie'    => $l->categorie ?? '',
    'qte'          => $l->quantite,
    'nbr_jour'     => $l->nbr_jour ?? '',
    'cout'         => $l->cout_unitaire ?? '',
    'montant'      => $l->montant_previsionnel,
    'commentaireDG'=> $l->commentaire_dg ?? '',
])->values()->toArray();
$hasAnnotationsDG = $mission->budgetLignes->whereNotNull('commentaire_dg')->where('commentaire_dg', '!=', '')->isNotEmpty();
@endphp

<div class="mt-2 max-w-5xl"
     x-data='{
        budget: {{ json_encode(count($budData) ? $budData : [["poste"=>"","categorie"=>"","qte"=>1,"nbr_jour"=>"","cout"=>"","montant"=>""]]) }},
        calcMontant(ligne) {
            let m = (parseFloat(ligne.qte)||0) * (parseFloat(ligne.cout)||0) * (parseFloat(ligne.nbr_jour)||1);
            ligne.montant = m > 0 ? m.toFixed(0) : ligne.montant;
        },
        totalBudget() {
            return this.budget.reduce((s,l) => s+(parseFloat(l.montant)||0),0).toLocaleString("fr-FR");
        }
     }'>

@if($hasAnnotationsDG)
<div class="mb-6 bg-amber-50 border border-amber-300 rounded-xl px-5 py-4">
    <p class="font-semibold text-amber-700 text-sm flex items-center gap-2 mb-1">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Révision demandée par le Directeur Général
    </p>
    <p class="text-amber-600 text-sm">Le DG a annoté certaines lignes de votre budget (surlignées ci-dessous). Corrigez les montants selon ses instructions avant de resoumettre.</p>
</div>
@endif

<form method="POST" action="{{ route('missions.update', $mission) }}" id="mission-form">
    @csrf @method('PUT')

    @if($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 rounded-xl px-5 py-4">
        <p class="font-semibold text-red-700 mb-2 text-sm">Erreurs :</p>
        <ul class="list-disc list-inside text-red-600 text-sm">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    {{-- Section 1 — Informations générales --}}
    <div class="card mb-6">
        <div class="card-header bg-orange-50 border-orange-200">
            <h2 class="font-semibold text-orange-700 flex items-center gap-2">
                <span class="w-6 h-6 bg-orange-500 text-white rounded-full text-xs flex items-center justify-center font-bold">1</span>
                Informations générales
            </h2>
        </div>
        <div class="card-body space-y-4">
            <div>
                <label class="form-label">Titre <span class="text-red-500">*</span></label>
                <input type="text" name="titre" value="{{ old('titre', $mission->titre) }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Projet</label>
                <select name="projet_id" class="form-select @error('projet_id') border-red-400 @enderror">
                    <option value="">— Aucun projet —</option>
                    @foreach($projets as $projet)
                    <option value="{{ $projet->id }}" {{ (string) old('projet_id', $mission->projet_id) === (string) $projet->id ? 'selected' : '' }}>
                        {{ $projet->code }} — {{ $projet->nom }}
                    </option>
                    @endforeach
                </select>
                @error('projet_id')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Zone d'intervention</label>
                    <input type="text" name="zone_intervention" value="{{ old('zone_intervention', $mission->zone_intervention) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Lieu précis</label>
                    <input type="text" name="lieu_precis" value="{{ old('lieu_precis', $mission->lieu_precis) }}" class="form-input">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="form-label">Date début <span class="text-red-500">*</span></label>
                    <input type="date" name="date_debut" value="{{ old('date_debut', $mission->date_debut->format('Y-m-d')) }}" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Date fin <span class="text-red-500">*</span></label>
                    <input type="date" name="date_fin" value="{{ old('date_fin', $mission->date_fin->format('Y-m-d')) }}" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Priorité</label>
                    <select name="priorite" class="form-select">
                        @foreach(['normale'=>'Normale','urgente'=>'Urgente','tres_urgente'=>'Très urgente'] as $v => $l)
                        <option value="{{ $v }}" {{ old('priorite',$mission->priorite)===$v?'selected':'' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 2 — Description détaillée (éditeur riche) --}}
    <div class="card mb-6">
        <div class="card-header bg-orange-50 border-orange-200">
            <h2 class="font-semibold text-orange-700 flex items-center gap-2">
                <span class="w-6 h-6 bg-orange-500 text-white rounded-full text-xs flex items-center justify-center font-bold">2</span>
                Description détaillée de la mission
            </h2>
        </div>
        <div class="card-body">
            <p class="text-xs text-slate-400 mb-3">
                Saisissez ici les objectifs spécifiques, résultats attendus, activités principales et livrables attendus.
            </p>
            <div id="quill-editor" style="min-height: 320px; font-size: 0.9rem;"></div>
            <textarea name="description_detaillee" id="description_detaillee_input" class="hidden">{{ old('description_detaillee', $mission->description_detaillee) }}</textarea>
        </div>
    </div>

    @include('missions._equipe_form', ['agents' => $agents, 'numero' => 3])

    {{-- Section 4 — Budget --}}
    <div class="card mb-6">
        <div class="card-header bg-orange-50 border-orange-200">
            <h2 class="font-semibold text-orange-700 flex items-center gap-2">
                <span class="w-6 h-6 bg-orange-500 text-white rounded-full text-xs flex items-center justify-center font-bold">4</span>
                Budget prévisionnel
            </h2>
        </div>
        <div class="card-body">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="table-th pl-0">Poste de dépense</th>
                            <th class="table-th">Catégorie</th>
                            <th class="table-th">Qté</th>
                            <th class="table-th">Nbr Jours</th>
                            <th class="table-th">Coût unit. (XOF)</th>
                            <th class="table-th">Montant (XOF)</th>
                            <th class="table-th"></th>
                        </tr>
                    </thead>
                        <template x-for="(l, i) in budget" :key="i">
                            <tbody>
                            <tr :class="l.commentaireDG ? 'border-b border-amber-200 bg-amber-50/30' : 'border-b border-slate-100'">
                                <td class="py-2 pr-2"><input type="text" :name="`budget[${i}][poste]`" x-model="l.poste" class="form-input text-sm" placeholder="Ex : Transport"></td>
                                <td class="py-2 pr-2">
                                    <select :name="`budget[${i}][categorie]`" x-model="l.categorie" class="form-select text-sm">
                                        <option value="">—</option>
                                        <option value="transport">Transport</option>
                                        <option value="hebergement">Hébergement</option>
                                        <option value="restauration">Restauration</option>
                                        <option value="perdiem">Per diem</option>
                                        <option value="communication">Communication</option>
                                        <option value="carburant">Carburant</option>
                                        <option value="materiel">Matériel</option>
                                        <option value="autre">Autre</option>
                                    </select>
                                </td>
                                <td class="py-2 pr-2"><input type="number" :name="`budget[${i}][quantite]`" x-model="l.qte" @input="calcMontant(l)" class="form-input text-sm w-20" min="0" step="0.5"></td>
                                <td class="py-2 pr-2"><input type="number" :name="`budget[${i}][nbr_jour]`" x-model="l.nbr_jour" @input="calcMontant(l)" class="form-input text-sm w-24" placeholder="1"></td>
                                <td class="py-2 pr-2"><input type="number" :name="`budget[${i}][cout_unitaire]`" x-model="l.cout" @input="calcMontant(l)" class="form-input text-sm w-32" min="0"></td>
                                <td class="py-2 pr-2"><input type="number" :name="`budget[${i}][montant]`" x-model="l.montant" class="form-input text-sm w-32 font-semibold" min="0"></td>
                                <td class="py-2">
                                    <button type="button" @click="budget.splice(i,1)" x-show="budget.length > 1"
                                            class="text-red-400 hover:text-red-600">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </td>
                            </tr>
                            {{-- Annotation DG — visible uniquement si commentaire --}}
                            <tr x-show="l.commentaireDG" class="border-b border-amber-200">
                                <td colspan="7" class="px-3 pb-2">
                                    <div class="flex items-start gap-2 bg-amber-50 border border-amber-300 rounded-lg px-3 py-2 text-xs">
                                        <svg class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <div>
                                            <span class="font-semibold text-amber-700">Annotation DG :</span>
                                            <span class="text-amber-800" x-text="l.commentaireDG"></span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        </template>
                    <tfoot>
                        <tr class="bg-orange-50">
                            <td colspan="5" class="px-4 py-3 text-right font-semibold text-slate-700 text-sm">Total prévisionnel :</td>
                            <td class="px-4 py-3 font-bold text-orange-600" x-text="totalBudget() + ' XOF'"></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <button type="button" @click="budget.push({poste:'',categorie:'',qte:1,nbr_jour:'',cout:'',montant:''})"
                    class="mt-3 w-full border-2 border-dashed border-slate-300 rounded-lg py-2.5 text-sm text-slate-500 hover:border-orange-400 hover:text-orange-500 transition-colors flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Ajouter une ligne
            </button>
        </div>
    </div>

    {{-- Section 4 — Pièces jointes (liens Google Drive) --}}
    <div class="card mb-8">
        <div class="card-header bg-orange-50 border-orange-200">
            <h2 class="font-semibold text-orange-700 flex items-center gap-2">
                <span class="w-6 h-6 bg-orange-500 text-white rounded-full text-xs flex items-center justify-center font-bold">5</span>
                Pièces jointes
                <span class="text-xs font-normal text-slate-400 ml-1">— Liens Google Drive (optionnels)</span>
            </h2>
        </div>
        <div class="card-body space-y-4">
            <div>
                <label class="form-label">Termes de Référence (TDR)</label>
                @if($mission->lien_tdr)
                <a href="{{ $mission->lien_tdr }}" target="_blank"
                   class="flex items-center gap-2 text-xs text-orange-600 hover:underline mb-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Ouvrir le TDR actuel
                </a>
                @endif
                <input type="url" name="lien_tdr" value="{{ old('lien_tdr', $mission->lien_tdr) }}"
                       class="form-input @error('lien_tdr') border-red-400 @enderror"
                       placeholder="https://drive.google.com/file/d/...">
                @error('lien_tdr')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label">Budget</label>
                @if($mission->lien_budget)
                <a href="{{ $mission->lien_budget }}" target="_blank"
                   class="flex items-center gap-2 text-xs text-orange-600 hover:underline mb-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Ouvrir le Budget actuel
                </a>
                @endif
                <input type="url" name="lien_budget" value="{{ old('lien_budget', $mission->lien_budget) }}"
                       class="form-input @error('lien_budget') border-red-400 @enderror"
                       placeholder="https://drive.google.com/file/d/...">
                @error('lien_budget')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label">Fiche de sécurité</label>
                @if($mission->lien_fiche_securite)
                <a href="{{ $mission->lien_fiche_securite }}" target="_blank"
                   class="flex items-center gap-2 text-xs text-orange-600 hover:underline mb-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Ouvrir la Fiche de sécurité actuelle
                </a>
                @endif
                <input type="url" name="lien_fiche_securite" value="{{ old('lien_fiche_securite', $mission->lien_fiche_securite) }}"
                       class="form-input @error('lien_fiche_securite') border-red-400 @enderror"
                       placeholder="https://drive.google.com/file/d/...">
                @error('lien_fiche_securite')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <a href="{{ route('missions.show', $mission) }}" class="btn-secondary">Annuler</a>
        <button type="submit" class="btn-primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Enregistrer les modifications
        </button>
    </div>
</form>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const quill = new Quill('#quill-editor', {
        theme: 'snow',
        placeholder: 'Saisissez ici les objectifs spécifiques, résultats attendus, activités et livrables...',
        modules: {
            toolbar: [
                [{ header: [2, 3, false] }],
                ['bold', 'italic', 'underline'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['clean']
            ]
        }
    });

    const hiddenInput = document.getElementById('description_detaillee_input');
    if (hiddenInput.value.trim()) {
        quill.root.innerHTML = hiddenInput.value;
    }

    document.getElementById('mission-form').addEventListener('submit', function () {
        hiddenInput.value = quill.root.innerHTML;
    });
});
</script>
@endpush
@endsection
