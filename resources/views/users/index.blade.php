@extends('layouts.app')
@section('title', 'Gestion des utilisateurs')

@section('header-actions')
@if(auth()->user()->isAdmin())
<a href="{{ route('users.create') }}" class="btn-primary text-sm">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    Nouvel utilisateur
</a>
@endif
@endsection

@section('content')
<div class="mt-2">

    {{-- Statistiques rapides --}}
    @php
        $total    = $users->count();
        $actifs   = $users->where('is_active', true)->count();
        $inactifs = $users->where('is_active', false)->count();
    @endphp
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="card text-center py-4">
            <p class="text-2xl font-bold text-slate-800">{{ $total }}</p>
            <p class="text-xs text-slate-500 mt-1">Total utilisateurs</p>
        </div>
        <div class="card text-center py-4">
            <p class="text-2xl font-bold text-green-600">{{ $actifs }}</p>
            <p class="text-xs text-slate-500 mt-1">Comptes actifs</p>
        </div>
        <div class="card text-center py-4">
            <p class="text-2xl font-bold text-red-500">{{ $inactifs }}</p>
            <p class="text-xs text-slate-500 mt-1">Comptes inactifs</p>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="card">
        <div class="card-header">
            <h2 class="font-semibold text-slate-700">Liste des comptes</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50">
                        <th class="table-th pl-6">Utilisateur</th>
                        <th class="table-th">Matricule</th>
                        <th class="table-th">Rôle</th>
                        <th class="table-th">Poste / Direction</th>
                        <th class="table-th">Téléphone</th>
                        <th class="table-th">Statut</th>
                        <th class="table-th text-right pr-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-slate-50 transition-colors">
                        {{-- Avatar + nom --}}
                        <td class="py-3 pl-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-orange-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
                                    @if($user->avatar)
                                        <img src="{{ Storage::url($user->avatar) }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-orange-600 font-semibold text-xs">
                                            {{ strtoupper(substr($user->prenom, 0, 1)) }}{{ strtoupper(substr($user->nom, 0, 1)) }}
                                        </span>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $user->nom_complet }}</p>
                                    <p class="text-xs text-slate-400">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>

                        {{-- Matricule --}}
                        <td class="py-3 font-mono text-slate-600 text-xs">{{ $user->matricule ?? '—' }}</td>

                        {{-- Rôle --}}
                        <td class="py-3">
                            @php
                                $roleLabels = [
                                    'admin'          => ['Admin',          'bg-purple-100 text-purple-700'],
                                    'dg'             => ['Dir. Général',   'bg-blue-100 text-blue-700'],
                                    'chef_comptable' => ['Chef Comptable', 'bg-indigo-100 text-indigo-700'],
                                    'agent_comptable'=> ['Agent Comptable','bg-cyan-100 text-cyan-700'],
                                    'agent'          => ['Agent',          'bg-slate-100 text-slate-600'],
                                    'rh'             => ['RH',             'bg-teal-100 text-teal-700'],
                                ];
                                [$label, $cls] = $roleLabels[$user->role] ?? [$user->role, 'bg-slate-100 text-slate-600'];
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $cls }}">
                                {{ $label }}
                            </span>
                        </td>

                        {{-- Poste / Direction --}}
                        <td class="py-3 text-slate-600">
                            <p class="truncate max-w-[180px]">{{ $user->poste ?? '—' }}</p>
                            @if($user->direction)
                            <p class="text-xs text-slate-400 truncate max-w-[180px]">{{ $user->direction }}</p>
                            @endif
                        </td>

                        {{-- Téléphone --}}
                        <td class="py-3 text-slate-600">{{ $user->telephone ?? '—' }}</td>

                        {{-- Statut --}}
                        <td class="py-3">
                            @if($user->is_active)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Actif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Inactif
                                </span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="py-3 pr-6">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('users.show', $user) }}" class="btn-secondary btn-sm">Voir</a>

                                @if(auth()->user()->isAdmin())
                                {{-- Activer / Désactiver --}}
                                @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('users.toggle', $user) }}">
                                    @csrf
                                    <button type="submit"
                                            title="{{ $user->is_active ? 'Désactiver' : 'Activer' }}"
                                            class="p-1.5 rounded-lg {{ $user->is_active ? 'text-slate-400 hover:text-red-500 hover:bg-red-50' : 'text-slate-400 hover:text-green-600 hover:bg-green-50' }} transition-colors">
                                        @if($user->is_active)
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                        @else
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        @endif
                                    </button>
                                </form>
                                @endif

                                {{-- Modifier --}}
                                <a href="{{ route('users.edit', $user) }}"
                                   class="p-1.5 rounded-lg text-slate-400 hover:text-orange-500 hover:bg-orange-50 transition-colors"
                                   title="Modifier">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>

                                {{-- Supprimer --}}
                                @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('users.destroy', $user) }}"
                                      onsubmit="return confirm('Supprimer le compte de {{ $user->nom_complet }} ? Cette action est irréversible.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                            title="Supprimer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                                @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400 text-sm">Aucun utilisateur trouvé.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
