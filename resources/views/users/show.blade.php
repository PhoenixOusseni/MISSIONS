@extends('layouts.app')
@section('title', $user->nom_complet)

@section('header-actions')
<a href="{{ route('users.index') }}" class="btn-secondary btn-sm">Retour à la liste</a>
@if(auth()->user()->isAdmin())
<a href="{{ route('users.edit', $user) }}" class="btn-primary btn-sm">Modifier</a>
@endif
@endsection

@section('content')
<div class="mt-2 space-y-6">
    <div class="card p-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-orange-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
                @if($user->avatar)
                    <img src="{{ Storage::url($user->avatar) }}" alt="" class="w-full h-full object-cover">
                @else
                    <span class="text-orange-600 font-semibold">
                        {{ strtoupper(substr($user->prenom, 0, 1)) }}{{ strtoupper(substr($user->nom, 0, 1)) }}
                    </span>
                @endif
            </div>
            <div class="min-w-0">
                <h2 class="text-lg font-semibold text-slate-800">{{ $user->nom_complet }}</h2>
                <p class="text-sm text-slate-500">{{ $user->poste ?: 'Poste non renseigné' }}@if($user->direction) — {{ $user->direction }}@endif</p>
            </div>
            <span class="ml-auto inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-teal-50 text-teal-700">{{ $user->libelle_role }}</span>
        </div>
        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6 text-sm">
            <div>
                <dt class="text-xs text-slate-400">Matricule</dt>
                <dd class="font-medium text-slate-700">{{ $user->matricule ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-400">E-mail</dt>
                <dd class="font-medium text-slate-700 truncate">{{ $user->email }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-400">Téléphone</dt>
                <dd class="font-medium text-slate-700">{{ $user->telephone ?: '—' }}</dd>
            </div>
        </dl>
    </div>

    @include('users._bilan')
</div>
@endsection
