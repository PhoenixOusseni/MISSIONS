@php
    $membresEquipe = $mission->membres->sortByDesc('est_chef_mission');
@endphp

@if($membresEquipe->isNotEmpty() || !empty($afficherVide))
<div class="card mb-6">
    <div class="card-header">
        <h3 class="font-semibold text-slate-700">Équipe de la mission</h3>
        <span class="text-xs font-medium text-slate-400">{{ $membresEquipe->count() }} personne(s)</span>
    </div>
    @if($membresEquipe->isEmpty())
        <div class="py-8 text-center text-slate-400 text-sm">Aucun personnel désigné pour cette mission.</div>
    @else
        <div class="divide-y divide-slate-100">
            @foreach($membresEquipe as $membre)
            <div class="flex items-center gap-3 px-6 py-3">
                <div class="w-9 h-9 rounded-full bg-orange-100 text-orange-600 text-xs font-semibold flex items-center justify-center flex-shrink-0">
                    @php
                        $nomEquipe = $membre->nom_affichage;
                        $parts = preg_split('/\s+/', trim($nomEquipe)) ?: [];
                        $initiales = strtoupper(mb_substr($parts[0] ?? '', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
                    @endphp
                    {{ $initiales }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-slate-800">{{ $nomEquipe }}</p>
                    <p class="text-xs text-slate-400">
                        {{ $membre->role_dans_mission ?: ($membre->user->poste ?? '—') }}
                        @if($membre->user?->direction)
                            · {{ $membre->user->direction }}
                        @endif
                    </p>
                </div>
                @if($membre->est_chef_mission)
                    <span class="text-xs font-semibold text-orange-700 bg-orange-50 border border-orange-200 rounded-full px-2.5 py-1">Chef de mission</span>
                @endif
            </div>
            @endforeach
        </div>
    @endif
</div>
@endif
