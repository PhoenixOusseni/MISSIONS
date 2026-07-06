@extends('layouts.app')
@section('title', 'Mon Profil')

@section('content')
<div class="mt-2 max-w-3xl">

@if(session('success'))
<div x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,4000)"
     class="mb-6 flex gap-3 bg-green-50 border border-green-200 text-green-700 rounded-xl px-5 py-3.5 text-sm">
    <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- Avatar --}}
    <div class="card p-6 text-center flex flex-col items-center">
        <div class="w-24 h-24 rounded-2xl bg-orange-100 flex items-center justify-center overflow-hidden mb-4"
             x-data="{ preview: null }" id="avatar-preview-container">
            @if($user->avatar)
            <img src="{{ Storage::url($user->avatar) }}" alt="" class="w-full h-full object-cover" id="avatar-img">
            @else
            <span class="text-3xl font-bold text-orange-500" id="avatar-initials">
                {{ strtoupper(substr($user->prenom,0,1)) }}{{ strtoupper(substr($user->nom,0,1)) }}
            </span>
            @endif
        </div>
        <p class="font-semibold text-slate-800">{{ $user->nom_complet }}</p>
        <p class="text-sm text-slate-400 capitalize mt-0.5">{{ str_replace('_',' ',$user->role) }}</p>
        @if($user->matricule)
        <p class="text-xs text-slate-400 mt-1 font-mono">{{ $user->matricule }}</p>
        @endif

        <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data" id="avatar-form" class="mt-4 w-full">
            @csrf @method('PUT')
            <label class="btn-secondary btn-sm w-full justify-center cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Changer la photo
                <input type="file" name="avatar" accept="image/*" class="hidden"
                       onchange="previewAvatar(this); this.form.submit()">
            </label>
        </form>

        <div class="mt-4 w-full border-t border-slate-100 pt-4 text-left">
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-2">Informations</p>
            <p class="text-xs text-slate-500">Poste : <span class="font-medium text-slate-700">{{ $user->poste ?? '—' }}</span></p>
            <p class="text-xs text-slate-500 mt-1">Direction : <span class="font-medium text-slate-700">{{ $user->direction ?? '—' }}</span></p>
        </div>
    </div>

    {{-- Formulaires --}}
    <div class="md:col-span-2 space-y-6">

        {{-- Infos personnelles --}}
        <div class="card">
            <div class="card-header"><h3 class="font-semibold text-slate-700">Informations personnelles</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('profil.update') }}" class="space-y-4">
                    @csrf @method('PUT')

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Prénom</label>
                            <input type="text" name="prenom" value="{{ old('prenom', $user->prenom) }}"
                                   class="form-input @error('prenom') border-red-400 @enderror" required>
                            @error('prenom')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label">Nom</label>
                            <input type="text" name="nom" value="{{ old('nom', $user->nom) }}"
                                   class="form-input @error('nom') border-red-400 @enderror" required>
                            @error('nom')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Adresse e-mail</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                               class="form-input @error('email') border-red-400 @enderror" required>
                        @error('email')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="telephone" value="{{ old('telephone', $user->telephone) }}"
                               class="form-input" placeholder="+226 XX XX XX XX">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Poste / Fonction</label>
                            <input type="text" name="poste" value="{{ old('poste', $user->poste) }}"
                                   class="form-input" placeholder="Ex : Agronome">
                        </div>
                        <div>
                            <label class="form-label">Direction / Service</label>
                            <input type="text" name="direction" value="{{ old('direction', $user->direction) }}"
                                   class="form-input" placeholder="Ex : Direction Technique">
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="btn-primary">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Mot de passe --}}
        <div class="card">
            <div class="card-header"><h3 class="font-semibold text-slate-700">Changer le mot de passe</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('profil.update') }}" class="space-y-4">
                    @csrf @method('PUT')

                    <div>
                        <label class="form-label">Mot de passe actuel</label>
                        <input type="password" name="current_password"
                               class="form-input @error('current_password') border-red-400 @enderror"
                               placeholder="Votre mot de passe actuel">
                        @error('current_password')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="form-label">Nouveau mot de passe</label>
                        <input type="password" name="password"
                               class="form-input @error('password') border-red-400 @enderror"
                               placeholder="Min. 8 caractères">
                        @error('password')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="form-label">Confirmer le nouveau mot de passe</label>
                        <input type="password" name="password_confirmation"
                               class="form-input" placeholder="Répétez le nouveau mot de passe">
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="btn-secondary">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                            Modifier le mot de passe
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

@push('scripts')
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const container = document.getElementById('avatar-preview-container');
            container.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover rounded-2xl">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
