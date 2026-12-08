@extends('layouts.app')
@section('title', 'Notifications')

@section('header-actions')
@if($nonLues > 0)
<form method="POST" action="{{ route('notifications.lire-tout') }}">
    @csrf
    <button type="submit" class="btn-secondary btn-sm">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Tout marquer comme lu ({{ $nonLues }})
    </button>
</form>
@endif
@endsection

@section('content')
<div class="mt-2 max-w-3xl">
@php
$typeIcons = [
    'validation_requise' => ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'text-amber-500 bg-amber-50'],
    'approuve'           => ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'text-green-500 bg-green-50'],
    'rejete'             => ['icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'text-red-500 bg-red-50'],
    'revision_requise'   => ['icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', 'color' => 'text-orange-500 bg-orange-50'],
    'ordre_disponible'   => ['icon' => 'M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z', 'color' => 'text-purple-500 bg-purple-50'],
    'info'               => ['icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'text-blue-500 bg-blue-50'],
    'alerte'             => ['icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z', 'color' => 'text-red-500 bg-red-50'],
];
@endphp

@if($notifications->isEmpty())
<div class="card py-20 text-center text-slate-400">
    <svg class="w-14 h-14 mx-auto mb-4 opacity-25" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
    <p class="font-medium">Aucune notification</p>
</div>
@else

{{-- Groupées par date --}}
@php $grouped = $notifications->groupBy(fn($n) => $n->created_at->format('Y-m-d')); @endphp

@foreach($grouped as $date => $group)
<div class="mb-6">
    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">
        {{ \Carbon\Carbon::parse($date)->isToday() ? "Aujourd'hui" : (\Carbon\Carbon::parse($date)->isYesterday() ? 'Hier' : \Carbon\Carbon::parse($date)->format('l d F Y')) }}
    </p>
    <div class="card divide-y divide-slate-100">
        @foreach($group as $notif)
        @php $ti = $typeIcons[$notif->type] ?? $typeIcons['info']; @endphp
        <div class="flex gap-4 px-5 py-4 {{ $notif->lu ? '' : 'bg-orange-50/40' }} hover:bg-slate-50 transition-colors">
            <div class="w-10 h-10 rounded-full {{ $ti['color'] }} flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $ti['icon'] }}"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-sm font-semibold text-slate-800 {{ $notif->lu ? '' : 'text-slate-900' }}">
                        {{ $notif->titre }}
                        @if(! $notif->lu)
                        <span class="inline-block w-2 h-2 bg-orange-500 rounded-full ml-1 align-middle"></span>
                        @endif
                    </p>
                    <p class="text-xs text-slate-400 whitespace-nowrap flex-shrink-0">{{ $notif->created_at->format('H:i') }}</p>
                </div>
                <p class="text-sm text-slate-500 mt-1 leading-relaxed">{{ $notif->message }}</p>
                @if($notif->mission || $notif->lien)
                <div class="mt-2">
                    <form method="POST" action="{{ route('notifications.lire', $notif) }}">
                        @csrf
                        <button type="submit" class="text-xs text-orange-500 hover:text-orange-700 font-medium hover:underline">
                            @if($notif->mission)
                                Voir la mission {{ $notif->mission->reference }} →
                            @else
                                Voir la demande →
                            @endif
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
@endforeach

@if($notifications->hasPages())
<div class="mt-4">{{ $notifications->links() }}</div>
@endif
@endif
</div>
@endsection
