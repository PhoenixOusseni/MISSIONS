<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — AUXFIN Missions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('build/assets/app-D6eMmj3t.css') }}">
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center font-sans p-4">

<div class="w-full max-w-md">

    {{-- Card --}}
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        {{-- Header orange --}}
        <div class="bg-orange-500 px-8 py-8 text-center">
            <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-white">AUXFIN</h1>
            <p class="text-orange-100 text-sm mt-1">Gestion des Missions — Burkina Faso</p>
        </div>

        {{-- Form --}}
        <div class="px-8 py-8">
            <h2 class="text-xl font-semibold text-slate-800 mb-6">Connexion</h2>

            @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="form-label">Umva ID</label>
                    <input type="text" name="matricule" value="{{ old('matricule') }}"
                           class="form-input @error('matricule') border-red-400 @enderror"
                           placeholder="votre Umva ID" required autofocus>
                    @error('matricule')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password"
                           class="form-input @error('password') border-red-400 @enderror"
                           placeholder="••••••••" required>
                    @error('password')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember"
                           class="w-4 h-4 rounded border-slate-300 text-orange-500 focus:ring-orange-500">
                    <label for="remember" class="ml-2 text-sm text-slate-600">Se souvenir de moi</label>
                </div>

                <button type="submit" class="btn-primary w-full justify-center py-2.5">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Se connecter
                </button>
            </form>
        </div>
    </div>

    <p class="text-center text-xs text-slate-400 mt-6">
        © {{ date('Y') }} AUXFIN Burkina Faso — Tous droits réservés
    </p>
</div>
</body>
</html>
