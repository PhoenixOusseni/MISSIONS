@extends('layouts.app')
@section('title', 'Modifier ' . $user->nom_complet)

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
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
                    @if($user->avatar)
                        <img src="{{ Storage::url($user->avatar) }}" alt="" class="w-full h-full object-cover">
                    @else
                        <span class="text-orange-600 font-semibold text-sm">
                            {{ strtoupper(substr($user->prenom, 0, 1)) }}{{ strtoupper(substr($user->nom, 0, 1)) }}
                        </span>
                    @endif
                </div>
                <div>
                    <h2 class="font-semibold text-orange-700">Modifier le compte</h2>
                    <p class="text-xs text-orange-500">{{ $user->nom_complet }} — {{ $user->matricule }}</p>
                </div>
            </div>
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

            <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Identité --}}
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Identité</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Prénom <span class="text-red-500">*</span></label>
                            <input type="text" name="prenom" value="{{ old('prenom', $user->prenom) }}"
                                   class="form-input @error('prenom') border-red-400 @enderror" required>
                            @error('prenom')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label">Nom <span class="text-red-500">*</span></label>
                            <input type="text" name="nom" value="{{ old('nom', $user->nom) }}"
                                   class="form-input @error('nom') border-red-400 @enderror" required>
                            @error('nom')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Matricule --}}
                <div>
                    <label class="form-label">Matricule <span class="text-red-500">*</span></label>
                    <input type="text" name="matricule" value="{{ old('matricule', $user->matricule) }}"
                           class="form-input font-mono @error('matricule') border-red-400 @enderror"
                           required maxlength="20">
                    @error('matricule')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                {{-- Connexion --}}
                <div class="pt-1">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Connexion</p>
                    <div class="space-y-4">
                        <div>
                            <label class="form-label">Adresse email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                   class="form-input @error('email') border-red-400 @enderror" required>
                            @error('email')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Nouveau mot de passe</label>
                                <input type="password" name="password"
                                       class="form-input @error('password') border-red-400 @enderror"
                                       placeholder="Laisser vide pour ne pas changer" minlength="8">
                                @error('password')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label">Confirmer le nouveau mot de passe</label>
                                <input type="password" name="password_confirmation"
                                       class="form-input"
                                       placeholder="Répéter le nouveau mot de passe" minlength="8">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Rôle --}}
                <div class="pt-1">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Rôle & permissions</p>
                    <div>
                        <label class="form-label">Rôle <span class="text-red-500">*</span></label>
                        @if($user->id === auth()->id())
                        <input type="hidden" name="role" value="{{ $user->role }}">
                        <div class="form-input bg-slate-50 text-slate-500 cursor-not-allowed">
                            {{ ['admin' => 'Administrateur', 'dg' => 'Directeur Général', 'chef_comptable' => 'Chef Comptable', 'agent_comptable' => 'Agent Comptable', 'agent' => 'Agent', 'rh' => 'RH'][$user->role] ?? $user->role }}
                            <span class="text-xs ml-2">(vous ne pouvez pas modifier votre propre rôle)</span>
                        </div>
                        @else
                        <select name="role" class="form-select @error('role') border-red-400 @enderror" required>
                            <option value="agent"          {{ old('role', $user->role) === 'agent'           ? 'selected' : '' }}>Agent</option>
                            <option value="chef_comptable" {{ old('role', $user->role) === 'chef_comptable'  ? 'selected' : '' }}>Chef Comptable</option>
                            <option value="agent_comptable"{{ old('role', $user->role) === 'agent_comptable' ? 'selected' : '' }}>Agent Comptable</option>
                            <option value="rh"             {{ old('role', $user->role) === 'rh'              ? 'selected' : '' }}>RH</option>
                            <option value="dg"             {{ old('role', $user->role) === 'dg'              ? 'selected' : '' }}>Directeur Général</option>
                            <option value="admin"          {{ old('role', $user->role) === 'admin'           ? 'selected' : '' }}>Administrateur</option>
                        </select>
                        @error('role')<p class="form-error">{{ $message }}</p>@enderror
                        @endif
                    </div>
                </div>

                {{-- Poste & Direction --}}
                <div class="pt-1">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Informations professionnelles</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Poste</label>
                            <input type="text" name="poste" value="{{ old('poste', $user->poste) }}"
                                   class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Direction</label>
                            <input type="text" name="direction" value="{{ old('direction', $user->direction) }}"
                                   class="form-input">
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="telephone" value="{{ old('telephone', $user->telephone) }}"
                               class="form-input">
                    </div>
                </div>

                {{-- Statut --}}
                @if($user->id !== auth()->id())
                <div class="flex items-center gap-3 pt-1 pb-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           {{ old('is_active', $user->is_active ? '1' : '0') === '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-orange-500 focus:ring-orange-500">
                    <label for="is_active" class="text-sm text-slate-700 font-medium">Compte actif</label>
                </div>
                @else
                <input type="hidden" name="is_active" value="1">
                @endif

                {{-- Actions --}}
                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                    <a href="{{ route('users.index') }}" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
