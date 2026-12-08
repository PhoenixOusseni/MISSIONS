@extends('layouts.app')
@section('title', isset($demande) ? 'Modifier — '.$demande->reference : $meta['nouveau'])

@section('content')
<div class="mt-2 max-w-3xl">
    <form method="POST" action="{{ isset($demande) ? route($meta['prefix'].'.update', $demande) : route($meta['prefix'].'.store') }}" class="card">
        @csrf
        @if(isset($demande)) @method('PUT') @endif

        <div class="card-header bg-orange-50 border-orange-200">
            <h2 class="font-semibold text-orange-700">{{ $meta['singulier'] }}</h2>
        </div>

        <div class="card-body space-y-4">
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl px-5 py-4">
                <ul class="list-disc list-inside text-red-600 text-sm space-y-1">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
            @endif

            @if($meta['type'] === 'conge')
            <div>
                <label class="form-label">Type de congé <span class="text-red-500">*</span></label>
                <select name="type_conge" class="form-select @error('type_conge') border-red-400 @enderror" required>
                    <option value="">— Choisir —</option>
                    @foreach(\App\Models\DemandePersonnel::TYPES_CONGE as $val => $label)
                    <option value="{{ $val }}" {{ old('type_conge', $demande->type_conge ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Date de début <span class="text-red-500">*</span></label>
                    <input type="date" name="date_debut" value="{{ old('date_debut', isset($demande) ? $demande->date_debut->format('Y-m-d') : '') }}" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Date de fin <span class="text-red-500">*</span></label>
                    <input type="date" name="date_fin" value="{{ old('date_fin', isset($demande) ? $demande->date_fin->format('Y-m-d') : '') }}" class="form-input" required>
                </div>
            </div>

            @if($meta['type'] === 'absence')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Heure de début</label>
                    <input type="time" name="heure_debut" value="{{ old('heure_debut', isset($demande) && $demande->heure_debut ? substr($demande->heure_debut, 0, 5) : '') }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Heure de fin</label>
                    <input type="time" name="heure_fin" value="{{ old('heure_fin', isset($demande) && $demande->heure_fin ? substr($demande->heure_fin, 0, 5) : '') }}" class="form-input">
                </div>
            </div>
            <p class="text-xs text-slate-400 -mt-2">Pour une absence de quelques heures, indiquez les deux heures le même jour. Laissez vide pour une ou plusieurs journées.</p>
            @endif

            <div>
                <label class="form-label">Motif <span class="text-red-500">*</span></label>
                <textarea name="motif" rows="4" class="form-textarea" required placeholder="Précisez le motif de la demande">{{ old('motif', $demande->motif ?? '') }}</textarea>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-200 flex items-center justify-between">
            <a href="{{ isset($demande) ? route($meta['prefix'].'.show', $demande) : route($meta['prefix'].'.index') }}" class="btn-secondary">Annuler</a>
            <div class="flex gap-3">
                <button type="submit" class="btn-secondary">Enregistrer en brouillon</button>
                <button type="submit" name="soumettre" value="1" class="btn-primary" onclick="return confirm('Soumettre cette demande ?')">
                    Soumettre
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
