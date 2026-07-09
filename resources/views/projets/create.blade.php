@extends('layouts.app')
@section('title', 'Nouveau projet')

@section('content')
<div class="mt-2 max-w-2xl">

    <div class="mb-4">
        <a href="{{ route('projets.index') }}" class="text-sm text-slate-500 hover:text-orange-500 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Retour à la liste
        </a>
    </div>

    <div class="card">
        <div class="card-header bg-orange-50 border-orange-200">
            <h2 class="font-semibold text-orange-700 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2M5 21H3m16 0h-4m-6 0H5m2-14h2m-2 4h2m4-4h2m-2 4h2m-6 8v-4a1 1 0 011-1h2a1 1 0 011 1v4"/></svg>
                Créer un nouveau projet
            </h2>
        </div>
        <div class="card-body">

            @if($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 rounded-xl px-5 py-4">
                <p class="font-semibold text-red-700 mb-2 text-sm">Veuillez corriger les erreurs suivantes :</p>
                <ul class="list-disc list-inside text-red-600 text-sm space-y-1">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('projets.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="form-label">Code <span class="text-red-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code') }}"
                           class="form-input font-mono uppercase @error('code') border-red-400 @enderror"
                           placeholder="Ex : HACA" required maxlength="30">
                    @error('code')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Nom du projet <span class="text-red-500">*</span></label>
                    <input type="text" name="nom" value="{{ old('nom') }}"
                           class="form-input @error('nom') border-red-400 @enderror"
                           placeholder="Ex : HACA" required>
                    @error('nom')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="4" class="form-textarea @error('description') border-red-400 @enderror"
                              placeholder="Description du projet (optionnel)">{{ old('description') }}</textarea>
                    @error('description')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3 pt-1 pb-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           {{ old('is_active', '1') === '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-orange-500 focus:ring-orange-500">
                    <label for="is_active" class="text-sm text-slate-700 font-medium">Projet actif dès la création</label>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                    <a href="{{ route('projets.index') }}" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Créer le projet
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
