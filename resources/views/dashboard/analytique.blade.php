@extends('layouts.app')
@section('title', 'Tableau de bord analytique')

@section('content')
@php
    $fmt = fn($n) => number_format($n, 0, ',', ' ');

    $statutColors = [
        'brouillon'         => '#94a3b8',
        'soumise'           => '#3b82f6',
        'en_revision'       => '#f59e0b',
        'approuvee_dg'      => '#8b5cf6',
        'validee_raf'       => '#06b6d4',
        'ordre_emis'        => '#14b8a6',
        'en_cours'          => '#10b981',
        'terminee'          => '#22c55e',
        'rejetee_dg'        => '#ef4444',
        'rejetee_raf'       => '#f97316',
        'rejetee_comptable' => '#dc2626',
    ];

    $chartStatutLabels = collect($parStatut)->keys()->map(fn($k) => $statutsLabels[$k] ?? $k)->values()->toArray();
    $chartStatutData   = collect($parStatut)->values()->toArray();
    $chartStatutColors = collect($parStatut)->keys()->map(fn($k) => $statutColors[$k] ?? '#94a3b8')->values()->toArray();

    $chartMoisLabels = collect($moisLabels)->keys()->map(fn($m) => \Carbon\Carbon::parse($m)->translatedFormat('M y'))->toArray();
    $chartMoisData   = collect($moisLabels)->values()->toArray();

    $chartZoneLabels = collect($budgetParZone)->keys()->toArray();
    $chartZoneData   = collect($budgetParZone)->values()->toArray();

    $chartAgentLabels = collect($parAgent)->keys()->toArray();
    $chartAgentData   = collect($parAgent)->values()->toArray();

    $roleLabel = match(true) {
        auth()->user()->isDG()            => 'Directeur Général',
        auth()->user()->isRaf()           => 'RAF',
        auth()->user()->isAgentComptable() => 'Agent Comptable',
        default                           => 'Analyste',
    };
@endphp

<div class="mt-2 space-y-6">

    {{-- ── En-tête ──────────────────────────────────────────────────────── --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Tableau de bord analytique</h2>
            <p class="text-slate-500 text-sm mt-0.5">
                {{ now()->translatedFormat('l d F Y') }} —
                <span class="font-medium text-orange-500">{{ $roleLabel }}</span>
            </p>
        </div>
        <a href="{{ route('missions.index') }}" class="btn-secondary btn-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Toutes les missions
        </a>
    </div>

    {{-- ── Barre de filtres ──────────────────────────────────────────────── --}}
    <form method="GET" action="{{ route('dashboard') }}"
          class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
        <div class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[160px]">
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Agent</label>
                <select name="agent_id" class="form-select text-sm">
                    <option value="">Tous les agents</option>
                    @foreach($agents as $a)
                        <option value="{{ $a->id }}" {{ $agentId == $a->id ? 'selected' : '' }}>
                            {{ $a->nom_complet }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1 min-w-[140px]">
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Période — Début</label>
                <input type="date" name="date_debut" value="{{ $dateDebut }}" class="form-input text-sm">
            </div>
            <div class="flex-1 min-w-[140px]">
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Période — Fin</label>
                <input type="date" name="date_fin" value="{{ $dateFin }}" class="form-input text-sm">
            </div>
            <div class="flex-1 min-w-[140px]">
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Zone</label>
                <select name="zone" class="form-select text-sm">
                    <option value="">Toutes les zones</option>
                    @foreach($zones as $z)
                        <option value="{{ $z }}" {{ $zone === $z ? 'selected' : '' }}>{{ $z }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1 min-w-[140px]">
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Statut</label>
                <select name="statut" class="form-select text-sm">
                    <option value="">Tous les statuts</option>
                    @foreach($statutsLabels as $key => $label)
                        <option value="{{ $key }}" {{ $statut === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary btn-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                    </svg>
                    Filtrer
                </button>
                @if($agentId || $dateDebut || $dateFin || $zone || $statut)
                <a href="{{ route('dashboard') }}" class="btn-secondary btn-sm">Réinitialiser</a>
                @endif
            </div>
        </div>
    </form>

    {{-- ── KPI Cards ─────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm xl:col-span-1">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-2">Total missions</p>
            <p class="text-3xl font-bold text-slate-800">{{ $totalMissions }}</p>
            <p class="text-xs text-slate-400 mt-1">missions filtrées</p>
        </div>
        <div class="bg-white border border-orange-200 rounded-2xl p-5 shadow-sm bg-gradient-to-br from-orange-50 xl:col-span-1">
            <p class="text-xs font-semibold text-orange-400 uppercase tracking-wide mb-2">Budget prévisionnel</p>
            <p class="text-2xl font-bold text-orange-700 leading-tight">{{ $fmt($totalBudget) }}</p>
            <p class="text-xs text-orange-400 mt-1">XOF</p>
        </div>
        <div class="bg-white border border-blue-200 rounded-2xl p-5 shadow-sm bg-gradient-to-br from-blue-50 xl:col-span-1">
            <p class="text-xs font-semibold text-blue-400 uppercase tracking-wide mb-2">Total justifié</p>
            <p class="text-2xl font-bold text-blue-700 leading-tight">{{ $fmt($totalJustifie) }}</p>
            <p class="text-xs text-blue-400 mt-1">XOF (notes de frais)</p>
        </div>
        <div class="bg-white border border-amber-200 rounded-2xl p-5 shadow-sm bg-gradient-to-br from-amber-50 xl:col-span-1">
            <p class="text-xs font-semibold text-amber-400 uppercase tracking-wide mb-2">En cours de traitement</p>
            <p class="text-3xl font-bold text-amber-700">{{ $enCoursCount }}</p>
            <p class="text-xs text-amber-400 mt-1">missions actives</p>
        </div>
        <div class="bg-white border border-green-200 rounded-2xl p-5 shadow-sm bg-gradient-to-br from-green-50 xl:col-span-1">
            <p class="text-xs font-semibold text-green-400 uppercase tracking-wide mb-2">Terminées</p>
            <p class="text-3xl font-bold text-green-700">{{ $termineesCount }}</p>
            <p class="text-xs text-green-400 mt-1">missions clôturées</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm xl:col-span-1">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-2">Budget moyen</p>
            <p class="text-2xl font-bold text-slate-700 leading-tight">{{ $fmt($budgetMoyen) }}</p>
            <p class="text-xs text-slate-400 mt-1">XOF / mission</p>
        </div>
    </div>

    {{-- ── Graphiques Ligne 1 : Statuts + Évolution mensuelle ────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">

        {{-- Donut : par statut --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm lg:col-span-2">
            <h3 class="font-semibold text-slate-700 mb-4">Répartition par statut</h3>
            @if(empty($parStatut))
                <div class="flex items-center justify-center h-52 text-slate-400 text-sm">Aucune donnée</div>
            @else
                <div class="relative h-52">
                    <canvas id="chartStatut"></canvas>
                </div>
                <div class="mt-4 space-y-1.5">
                    @foreach($parStatut as $s => $count)
                    <div class="flex items-center justify-between text-xs">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full flex-shrink-0"
                                  style="background:{{ $statutColors[$s] ?? '#94a3b8' }}"></span>
                            {{ $statutsLabels[$s] ?? $s }}
                        </span>
                        <span class="font-semibold text-slate-700">{{ $count }}</span>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Ligne : évolution mensuelle --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm lg:col-span-3">
            <h3 class="font-semibold text-slate-700 mb-4">Évolution des missions (12 derniers mois)</h3>
            <div class="relative h-64">
                <canvas id="chartMois"></canvas>
            </div>
        </div>
    </div>

    {{-- ── Graphiques Ligne 2 : Budget par zone + Missions par agent ──────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        {{-- Barres horizontales : budget par zone --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <h3 class="font-semibold text-slate-700 mb-4">Budget prévisionnel par zone (XOF)</h3>
            @if(empty($budgetParZone))
                <div class="flex items-center justify-center h-52 text-slate-400 text-sm">Aucune donnée</div>
            @else
                <div class="relative h-64">
                    <canvas id="chartZone"></canvas>
                </div>
            @endif
        </div>

        {{-- Barres horizontales : missions par agent --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <h3 class="font-semibold text-slate-700 mb-4">Missions par agent (top 8)</h3>
            @if(empty($parAgent))
                <div class="flex items-center justify-center h-52 text-slate-400 text-sm">Aucune donnée</div>
            @else
                <div class="relative h-64">
                    <canvas id="chartAgent"></canvas>
                </div>
            @endif
        </div>
    </div>

    {{-- ── Liste des missions ─────────────────────────────────────────────── --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-700">
                Missions
                <span class="ml-2 text-xs font-normal text-slate-400">({{ $missions->total() }} résultat(s))</span>
            </h3>
        </div>
        @if($missions->isEmpty())
            <div class="py-14 text-center text-slate-400 text-sm">Aucune mission correspondant aux critères</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="table-th">Référence</th>
                            <th class="table-th">Titre</th>
                            <th class="table-th">Agent</th>
                            <th class="table-th">Zone</th>
                            <th class="table-th">Période</th>
                            <th class="table-th text-right">Budget (XOF)</th>
                            <th class="table-th">Statut</th>
                            <th class="table-th"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($missions as $m)
                        <tr class="table-row">
                            <td class="table-td font-mono text-xs text-orange-600 font-semibold">{{ $m->reference }}</td>
                            <td class="table-td font-medium max-w-[200px] truncate">{{ $m->titre }}</td>
                            <td class="table-td text-sm text-slate-600">{{ $m->demandeur->nom_complet }}</td>
                            <td class="table-td text-sm text-slate-500">{{ $m->zone_intervention ?? '—' }}</td>
                            <td class="table-td text-xs text-slate-500 whitespace-nowrap">
                                {{ $m->date_debut->format('d/m/Y') }}<br>{{ $m->date_fin->format('d/m/Y') }}
                            </td>
                            <td class="table-td text-right font-semibold text-slate-700 text-sm whitespace-nowrap">
                                {{ $fmt($m->budget_total_previsionnel) }}
                            </td>
                            <td class="table-td"><x-statut-badge :statut="$m->statut"/></td>
                            <td class="table-td">
                                <a href="{{ route('missions.show', $m) }}" class="btn-secondary btn-sm">Voir</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($missions->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $missions->links() }}
            </div>
            @endif
        @endif
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'Inter', 'system-ui', sans-serif";
Chart.defaults.color = '#64748b';

// ── Palette orange AUXFIN ──────────────────────────────────────────────────
const ORANGE = '#e87722';
const ORANGE_LIGHT = 'rgba(232,119,34,0.15)';
const BLUE  = '#3b82f6';
const TEAL  = '#14b8a6';

// ── Donut : par statut ────────────────────────────────────────────────────
@if(!empty($parStatut))
new Chart(document.getElementById('chartStatut'), {
    type: 'doughnut',
    data: {
        labels: @json($chartStatutLabels),
        datasets: [{
            data: @json($chartStatutData),
            backgroundColor: @json($chartStatutColors),
            borderWidth: 2,
            borderColor: '#fff',
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ` ${ctx.label} : ${ctx.parsed} mission(s)`
                }
            }
        }
    }
});
@endif

// ── Line : évolution mensuelle ────────────────────────────────────────────
new Chart(document.getElementById('chartMois'), {
    type: 'line',
    data: {
        labels: @json($chartMoisLabels),
        datasets: [{
            label: 'Missions',
            data: @json($chartMoisData),
            borderColor: ORANGE,
            backgroundColor: ORANGE_LIGHT,
            borderWidth: 2.5,
            pointBackgroundColor: ORANGE,
            pointRadius: 4,
            fill: true,
            tension: 0.4,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 },
                grid: { color: '#f1f5f9' },
            },
            x: { grid: { display: false } }
        },
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: ctx => ` ${ctx.parsed.y} mission(s)` } }
        }
    }
});

// ── Barres horizontales : budget par zone ─────────────────────────────────
@if(!empty($budgetParZone))
new Chart(document.getElementById('chartZone'), {
    type: 'bar',
    data: {
        labels: @json($chartZoneLabels),
        datasets: [{
            label: 'Budget (XOF)',
            data: @json($chartZoneData),
            backgroundColor: ORANGE,
            borderRadius: 6,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: {
                beginAtZero: true,
                ticks: {
                    callback: v => v.toLocaleString('fr-FR')
                },
                grid: { color: '#f1f5f9' },
            },
            y: { grid: { display: false } }
        },
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ` ${ctx.parsed.x.toLocaleString('fr-FR')} XOF`
                }
            }
        }
    }
});
@endif

// ── Barres horizontales : missions par agent ──────────────────────────────
@if(!empty($parAgent))
new Chart(document.getElementById('chartAgent'), {
    type: 'bar',
    data: {
        labels: @json($chartAgentLabels),
        datasets: [{
            label: 'Missions',
            data: @json($chartAgentData),
            backgroundColor: TEAL,
            borderRadius: 6,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: {
                beginAtZero: true,
                ticks: { precision: 0 },
                grid: { color: '#f1f5f9' },
            },
            y: { grid: { display: false } }
        },
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: ctx => ` ${ctx.parsed.x} mission(s)` } }
        }
    }
});
@endif
</script>
@endpush
@endsection
