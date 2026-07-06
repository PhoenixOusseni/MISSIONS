@extends('layouts.app')
@section('title', 'Ordre de Mission — ' . $mission->reference)

@section('content')
<div class="mt-2 max-w-4xl">

@if($mission->statut === 'validee_raf' && ! $mission->ordreMission)
<div class="card mb-6 border-amber-200"
     x-data="{
        equipe: [{ nom: '', prenom: '', poste: '' }],
        ajouterMembre() { if (this.equipe.length < 4) this.equipe.push({ nom: '', prenom: '', poste: '' }); },
        retirerMembre(i) { if (this.equipe.length > 1) this.equipe.splice(i, 1); }
     }">

    <div class="card-header bg-amber-50 border-amber-200">
        <div>
            <h3 class="font-semibold text-amber-800 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Émission de l'ordre de mission
            </h3>
            <p class="text-xs text-amber-600 mt-0.5">
                Approuvée DG le {{ $mission->approved_dg_at?->format('d/m/Y') }} — validée RAF/AC le {{ $mission->validated_comptable_at?->format('d/m/Y') }}
            </p>
        </div>
    </div>

    @if($errors->any())
    <div class="mx-6 mt-4 bg-red-50 border border-red-200 rounded-lg px-4 py-3 text-sm text-red-700">
        <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form method="POST" action="{{ route('ordres.emettre', $mission) }}">
        @csrf

        {{-- Véhicule & Chauffeur --}}
        <div class="card-body border-b border-amber-100 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">N° Immatriculation Véhicule</label>
                <input type="text" name="numero_vehicule" value="{{ old('numero_vehicule') }}"
                       class="form-input" placeholder="Ex : 11 A 2345 BF">
            </div>
            <div>
                <label class="form-label">Chauffeur</label>
                <input type="text" name="chauffeur" value="{{ old('chauffeur') }}"
                       class="form-input" placeholder="Nom complet du chauffeur">
            </div>
        </div>

        {{-- Équipe de mission --}}
        <div class="card-body">
            <p class="text-sm font-semibold text-slate-700 mb-3">
                Équipe de mission
                <span class="text-xs font-normal text-slate-400 ml-1">(1 à 4 personnes)</span>
            </p>

            <div class="space-y-3">
                <template x-for="(m, i) in equipe" :key="i">
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-slate-400 w-5 flex-shrink-0" x-text="i + 1 + '.'"></span>
                        <div class="grid grid-cols-3 gap-3 flex-1">
                            <div>
                                <input type="text" :name="`equipe[${i}][nom]`" x-model="m.nom"
                                       class="form-input text-sm" placeholder="Nom *">
                            </div>
                            <div>
                                <input type="text" :name="`equipe[${i}][prenom]`" x-model="m.prenom"
                                       class="form-input text-sm" placeholder="Prénom">
                            </div>
                            <div>
                                <input type="text" :name="`equipe[${i}][poste]`" x-model="m.poste"
                                       class="form-input text-sm" placeholder="Poste / Fonction">
                            </div>
                        </div>
                        <button type="button" @click="retirerMembre(i)" x-show="equipe.length > 1"
                                class="text-red-400 hover:text-red-600 flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </template>
            </div>

            <button type="button" @click="ajouterMembre()" x-show="equipe.length < 4"
                    class="mt-3 w-full border-2 border-dashed border-slate-300 rounded-lg py-2 text-sm text-slate-500 hover:border-orange-400 hover:text-orange-500 transition-colors flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Ajouter un membre
            </button>

            <div class="flex items-center justify-end mt-5 pt-4 border-t border-amber-100">
                <button type="submit" class="btn-primary"
                    onclick="return confirm('Émettre l\'ordre de mission pour « {{ $mission->titre }} » ?')">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Émettre l'ordre de mission
                </button>
            </div>
        </div>
    </form>
</div>
@endif

@if($mission->ordreMission)
<div class="card mb-6 border-green-200 bg-green-50">
    <div class="card-body flex items-center justify-between">
        <div class="flex gap-4 items-center">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="font-bold text-green-700 text-lg">{{ $mission->ordreMission->numero_ordre }}</p>
                <p class="text-sm text-green-600">
                    Émis le {{ $mission->ordreMission->date_emission->format('d/m/Y') }}
                    par {{ $mission->ordreMission->generePar->nom_complet }}
                </p>
                <p class="text-xs text-green-500">{{ $mission->ordreMission->nb_impressions }} impression(s)</p>
            </div>
        </div>
        <a href="{{ route('ordres.imprimer', $mission) }}" target="_blank" class="btn-success">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Imprimer l'ordre de mission
        </a>
    </div>
</div>
@endif

@include('missions._detail', ['mission' => $mission])

</div>
@endsection
