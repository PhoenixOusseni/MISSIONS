<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — AUXFIN Missions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('build/assets/app-D6eMmj3t.css') }}">
    
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script defer src="{{ asset('build/assets/app-DMRtMKZ6.js') }}"></script>
</head>
<body class="h-full bg-slate-50 font-sans" x-data="{ sidebarOpen: false }">

<div class="flex h-screen overflow-hidden">

    {{-- ===== SIDEBAR ===== --}}
    <aside class="w-64 flex-shrink-0 bg-white border-r border-slate-200 flex flex-col h-full overflow-y-auto">

        {{-- Logo --}}
        <div class="h-16 flex items-center px-6 border-b border-slate-200">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <p class="font-bold text-orange-500 leading-none text-sm">AUXFIN</p>
                    <p class="text-xs text-slate-400 leading-none">Burkina Faso</p>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 space-y-1">
            @php $role = auth()->user()->role; $path = request()->path(); @endphp

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ str_starts_with($path, 'dashboard') || $path === '' ? 'nav-link-active' : '' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Tableau de bord
            </a>

            {{-- Congés --}}
            <a href="{{ route('conges.index') }}"
               class="nav-link {{ request()->routeIs('conges.*') ? 'nav-link-active' : '' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Demandes de congé
                @if($role === 'rh')
                    @php $congesPending = \App\Models\DemandePersonnel::where('type', 'conge')->where('statut', 'soumise')->where('demandeur_id', '!=', auth()->id())->count() @endphp
                    @if($congesPending > 0)
                    <span class="ml-auto bg-orange-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold">{{ $congesPending }}</span>
                    @endif
                @endif
            </a>

            {{-- Autorisations d'absence --}}
            <a href="{{ route('absences.index') }}"
               class="nav-link {{ request()->routeIs('absences.*') ? 'nav-link-active' : '' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Autorisations d'absence
                @if($role === 'rh')
                    @php $absencesPending = \App\Models\DemandePersonnel::where('type', 'absence')->where('statut', 'soumise')->where('demandeur_id', '!=', auth()->id())->count() @endphp
                    @if($absencesPending > 0)
                    <span class="ml-auto bg-orange-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold">{{ $absencesPending }}</span>
                    @endif
                @endif
            </a>

            {{-- Missions --}}
            <a href="{{ route('missions.index') }}"
               class="nav-link {{ request()->routeIs('missions.index') ? 'nav-link-active' : '' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                {{ $role === 'agent' ? 'Mes Missions' : 'Toutes les missions' }}
            </a>

            {{-- Validations — raf + agent_comptable + admin (étape 2 : valider après DG) --}}
            @if(in_array($role, ['raf', 'agent_comptable', 'admin']))
            <a href="{{ route('validations.index') }}"
               class="nav-link {{ str_starts_with($path, 'validations') ? 'nav-link-active' : '' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Validations
                @php $pending = \App\Models\Mission::where('statut','approuvee_dg')->count() @endphp
                @if($pending > 0)
                <span class="ml-auto bg-orange-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold">{{ $pending }}</span>
                @endif
            </a>
            @endif

            {{-- Approbations — dg + admin (étape 1 : le DG approuve en premier) --}}
            @if(in_array($role, ['dg', 'admin']))
            <a href="{{ route('approbations.index') }}"
               class="nav-link {{ str_starts_with($path, 'approbations') ? 'nav-link-active' : '' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Approbations DG
                @php $dgPending = \App\Models\Mission::where('statut','soumise')->count() @endphp
                @if($dgPending > 0)
                <span class="ml-auto bg-orange-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold">{{ $dgPending }}</span>
                @endif
            </a>
            @endif

            {{-- Ordres — agent_comptable + admin (étape 3 : émettre l'ordre) --}}
            @if(in_array($role, ['agent_comptable', 'admin']))
            <a href="{{ route('ordres.index') }}"
               class="nav-link {{ str_starts_with($path, 'ordres') ? 'nav-link-active' : '' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Ordres de mission
                @php $ordresPending = \App\Models\Mission::where('statut','validee_raf')->count() @endphp
                @if($ordresPending > 0)
                <span class="ml-auto bg-orange-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold">{{ $ordresPending }}</span>
                @endif
            </a>
            @endif

            {{-- Utilisateurs — admin et RH --}}
            @if(in_array($role, ['admin', 'rh']))
            <a href="{{ route('users.index') }}"
               class="nav-link {{ str_starts_with($path, 'users') ? 'nav-link-active' : '' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Utilisateurs
            </a>
            @endif

            {{-- Projets — admin uniquement --}}
            @if($role === 'admin')
            <a href="{{ route('projets.index') }}"
               class="nav-link {{ str_starts_with($path, 'projets') ? 'nav-link-active' : '' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2M5 21H3m16 0h-4m-6 0H5m2-14h2m-2 4h2m4-4h2m-2 4h2m-6 8v-4a1 1 0 011-1h2a1 1 0 011 1v4"/></svg>
                Projets
            </a>
            @endif

            <div class="pt-3 border-t border-slate-100 mt-3">
                <a href="{{ route('notifications.index') }}"
                   class="nav-link {{ str_starts_with($path, 'notifications') ? 'nav-link-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    Notifications
                    @php $notifCount = \App\Models\MissionNotification::where('user_id', auth()->id())->where('lu', false)->count() @endphp
                    @if($notifCount > 0)
                    <span class="ml-auto bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold">{{ $notifCount }}</span>
                    @endif
                </a>
            </div>
        </nav>

        {{-- Profil utilisateur en bas --}}
        <div class="border-t border-slate-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-orange-100 flex items-center justify-center overflow-hidden flex-shrink-0">
                    @if(auth()->user()->avatar)
                        <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="" class="w-full h-full object-cover">
                    @else
                        <span class="text-orange-600 font-semibold text-sm">{{ strtoupper(substr(auth()->user()->prenom, 0, 1)) }}{{ strtoupper(substr(auth()->user()->nom, 0, 1)) }}</span>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ auth()->user()->nom_complet }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ auth()->user()->libelle_role }}</p>
                </div>
                <a href="{{ route('profil.edit') }}" class="text-slate-400 hover:text-orange-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </a>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 text-xs text-slate-500 hover:text-red-500 transition-colors py-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Topbar --}}
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 flex-shrink-0">
            <h1 class="text-lg font-semibold text-slate-800">@yield('title', 'Tableau de bord')</h1>
            <div class="flex items-center gap-3">
                @yield('header-actions')
                <a href="{{ route('notifications.index') }}" class="relative text-slate-500 hover:text-orange-500 transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    @if(isset($notifCount) && $notifCount > 0)
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">{{ $notifCount }}</span>
                    @endif
                </a>
            </div>
        </header>

        {{-- Flash messages --}}
        <div class="px-6 pt-4">
            @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="mb-4 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-3 text-sm">
                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                 class="mb-4 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm">
                <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') }}
            </div>
            @endif
        </div>

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto px-6 pb-6">
            @yield('content')
        </main>
    </div>
</div>

@stack('modals')
@stack('scripts')
</body>
</html>
