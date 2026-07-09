@extends('layouts.app')
@section('title', 'Gestion des projets')

@section('header-actions')
<a href="{{ route('projets.create') }}" class="btn-primary text-sm">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    Nouveau projet
</a>
@endsection

@section('content')
<div class="mt-2">

    {{-- Tableau --}}
    <div class="card">
        <div class="card-header">
            <h2 class="font-semibold text-slate-700">Liste des projets</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50">
                        <th class="table-th pl-6">Code</th>
                        <th class="table-th">Nom</th>
                        <th class="table-th">Description</th>
                        <th class="table-th">Missions</th>
                        <th class="table-th">Statut</th>
                        <th class="table-th text-right pr-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($projets as $projet)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-3 pl-6">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-mono font-semibold bg-orange-100 text-orange-700">
                                {{ $projet->code }}
                            </span>
                        </td>
                        <td class="py-3 font-semibold text-slate-800">{{ $projet->nom }}</td>
                        <td class="py-3 text-slate-600">
                            <p class="truncate max-w-xs">{{ $projet->description ?? '—' }}</p>
                        </td>
                        <td class="py-3 text-slate-600">{{ $projet->missions_count }}</td>
                        <td class="py-3">
                            @if($projet->is_active)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Actif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Inactif
                                </span>
                            @endif
                        </td>
                        <td class="py-3 pr-6">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('projets.edit', $projet) }}"
                                   class="p-1.5 rounded-lg text-slate-400 hover:text-orange-500 hover:bg-orange-50 transition-colors"
                                   title="Modifier">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>

                                <form method="POST" action="{{ route('projets.destroy', $projet) }}"
                                      onsubmit="return confirm('Supprimer le projet {{ $projet->nom }} ? Cette action est irréversible.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                            title="Supprimer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400 text-sm">Aucun projet trouvé.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
