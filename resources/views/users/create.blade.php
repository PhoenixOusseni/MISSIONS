@extends('layouts.app')
@section('title', 'Nouvel utilisateur')

@section('content')
<div class="mt-2 max-w-2xl">

    <div class="mb-4">
        <a href="{{ route('users.index') }}" class="text-sm text-slate-500 hover:text-orange-500 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Retour à la liste
        </a>
    </div>

    <div class="card">
        <div class="card-header bg-orange-50 border-orange-200">
            <h2 class="font-semibold text-orange-700 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Créer un nouveau compte utilisateur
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

            <form method="POST" action="{{ route('users.store') }}" class="space-y-5">
                @csrf

                {{-- Identité --}}
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Identité</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Prénom <span class="text-red-500">*</span></label>
                            <input type="text" name="prenom" value="{{ old('prenom') }}"
                                   class="form-input @error('prenom') border-red-400 @enderror"
                                   placeholder="Karim" required>
                            @error('prenom')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label">Nom <span class="text-red-500">*</span></label>
                            <input type="text" name="nom" value="{{ old('nom') }}"
                                   class="form-input @error('nom') border-red-400 @enderror"
                                   placeholder="KOANDA" required>
                            @error('nom')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Matricule --}}
                <div>
                    <label class="form-label">Matricule <span class="text-red-500">*</span></label>
                    <input type="text" name="matricule" value="{{ old('matricule') }}"
                           class="form-input font-mono @error('matricule') border-red-400 @enderror"
                           placeholder="AUX-XXXXX" required maxlength="20">
                    @error('matricule')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                {{-- Connexion --}}
                <div class="pt-1">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Connexion</p>
                    <div class="space-y-4">
                        <div>
                            <label class="form-label">Adresse email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="form-input @error('email') border-red-400 @enderror"
                                   placeholder="prenom.nom@auxfin.com" required>
                            @error('email')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Mot de passe <span class="text-red-500">*</span></label>
                                <input type="password" name="password"
                                       class="form-input @error('password') border-red-400 @enderror"
                                       placeholder="Minimum 8 caractères" required minlength="8">
                                @error('password')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label">Confirmer le mot de passe <span class="text-red-500">*</span></label>
                                <input type="password" name="password_confirmation"
                                       class="form-input"
                                       placeholder="Répéter le mot de passe" required minlength="8">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Rôle --}}
                <div class="pt-1">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Rôle & permissions</p>
                    <div>
                        <label class="form-label">Rôle <span class="text-red-500">*</span></label>
                        <select name="role" class="form-select @error('role') border-red-400 @enderror" required>
                            <option value="">— Sélectionner un rôle —</option>
                            <option value="agent"          {{ old('role') === 'agent'           ? 'selected' : '' }}>Agent</option>
                            <option value="chef_comptable" {{ old('role') === 'chef_comptable'  ? 'selected' : '' }}>Chef Comptable</option>
                            <option value="agent_comptable"{{ old('role') === 'agent_comptable' ? 'selected' : '' }}>Agent Comptable</option>
                            <option value="rh"             {{ old('role') === 'rh'              ? 'selected' : '' }}>RH</option>
                            <option value="dg"             {{ old('role') === 'dg'              ? 'selected' : '' }}>Directeur Général</option>
                            <option value="admin"          {{ old('role') === 'admin'           ? 'selected' : '' }}>Administrateur</option>
                        </select>
                        @error('role')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Poste & Direction --}}
                <div class="pt-1">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Informations professionnelles</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Poste</label>
                            <input type="text" name="poste" value="{{ old('poste') }}"
                                   class="form-input" placeholder="Ex : Chef de projet">
                        </div>
                        <div>
                            <label class="form-label">Direction</label>
                            <input type="text" name="direction" value="{{ old('direction') }}"
                                   class="form-input" placeholder="Ex : Direction Financière">
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="telephone" value="{{ old('telephone') }}"
                               class="form-input" placeholder="+226 XX XX XX XX">
                    </div>
                </div>

                {{-- Statut --}}
                <div class="flex items-center gap-3 pt-1 pb-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           {{ old('is_active', '1') === '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-orange-500 focus:ring-orange-500">
                    <label for="is_active" class="text-sm text-slate-700 font-medium">Compte actif dès la création</label>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                    <a href="{{ route('users.index') }}" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Créer le compte
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection