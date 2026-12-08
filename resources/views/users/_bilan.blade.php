@php
    $courant = $bilans->firstWhere('annee', now()->year);
    $serie = $bilans->sortBy('annee')->values();
    $chartConge = 'chart-conge-'.$user->id;
    $chartActivite = 'chart-activite-'.$user->id;
    $compact = $compact ?? false;
@endphp

<div class="grid {{ $compact ? 'grid-cols-2' : 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4' }} gap-4">
    <div class="card p-5">
        <p class="text-xs font-medium text-slate-400">Jours de mission en {{ now()->year }}</p>
        <p class="text-2xl font-bold text-slate-800 mt-1">{{ $courant['jours_mission'] }}</p>
    </div>
    <div class="card p-5">
        <p class="text-xs font-medium text-slate-400">Autorisations d'absence</p>
        <p class="text-2xl font-bold text-slate-800 mt-1">{{ $courant['autorisations'] }}</p>
    </div>
    <div class="card p-5">
        <p class="text-xs font-medium text-slate-400">Jours de congé pris</p>
        <p class="text-2xl font-bold text-slate-800 mt-1">{{ $courant['jours_conge'] }}</p>
    </div>
    <div class="card p-5">
        <p class="text-xs font-medium text-slate-400">Congé restant / {{ $courant['quota'] }}</p>
        <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $courant['jours_restants'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 {{ $compact ? '' : 'lg:grid-cols-3' }} gap-4">
    <div class="card p-6">
        <h3 class="font-semibold text-slate-800">Congé annuel {{ $courant['annee'] }}</h3>
        <p class="text-xs text-slate-400 mt-1">Répartition des {{ $courant['quota'] }} jours</p>
        <div class="relative h-52 mt-4">
            <canvas id="{{ $chartConge }}"></canvas>
        </div>
        <div class="mt-4 space-y-1.5 text-xs">
            <div class="flex items-center justify-between">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span> Congé pris</span>
                <span class="font-semibold text-slate-700">{{ $courant['jours_conge'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Congé restant</span>
                <span class="font-semibold text-slate-700">{{ $courant['jours_restants'] }}</span>
            </div>
            @if($courant['depassement'] > 0)
            <p class="text-red-500">Dépassement de {{ $courant['depassement'] }} jour(s)</p>
            @endif
        </div>
    </div>

    <div class="card p-6 {{ $compact ? '' : 'lg:col-span-2' }}">
        <h3 class="font-semibold text-slate-800">Activité par année</h3>
        <p class="text-xs text-slate-400 mt-1">Missions, congés et autorisations d'absence</p>
        <div class="relative h-64 mt-4">
            <canvas id="{{ $chartActivite }}"></canvas>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="font-semibold text-slate-800">Bilan par année</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50">
                    <th class="table-th pl-6">Année</th>
                    <th class="table-th">Jours de mission</th>
                    <th class="table-th">Autorisations d'absence</th>
                    <th class="table-th">Jours de congé pris</th>
                    <th class="table-th">Autres congés</th>
                    <th class="table-th pr-6">Congé restant</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($bilans as $bilan)
                <tr class="{{ $bilan['annee'] === now()->year ? 'bg-orange-50/40' : '' }}">
                    <td class="table-td pl-6 font-semibold text-slate-800">{{ $bilan['annee'] }}</td>
                    <td class="table-td">{{ $bilan['jours_mission'] }}</td>
                    <td class="table-td">{{ $bilan['autorisations'] }}</td>
                    <td class="table-td">{{ $bilan['jours_conge'] }}</td>
                    <td class="table-td text-slate-500">{{ $bilan['autres_conges'] }}</td>
                    <td class="table-td pr-6">
                        <span class="font-semibold {{ $bilan['jours_restants'] === 0 ? 'text-red-600' : 'text-emerald-600' }}">{{ $bilan['jours_restants'] }}</span>
                        <span class="text-xs text-slate-400">/ {{ $bilan['quota'] }}</span>
                        @if($bilan['depassement'] > 0)
                        <p class="text-xs text-red-500">Dépassement de {{ $bilan['depassement'] }} jour(s)</p>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="px-6 py-4 text-xs text-slate-400 border-t border-slate-100">
        Les jours de mission comptent les missions terminées, en cours ou dont l'ordre est émis, jusqu'à aujourd'hui, y compris lorsque la personne est membre de l'équipe.
        Le solde porte sur le congé annuel approuvé : {{ $courant['quota'] }} jours ouvrés par année. Les permissions, maladies, récupérations et congés sans solde figurent dans « Autres congés » et ne sont pas déduits.
        Une autorisation d'absence compte pour une demande approuvée.
    </p>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'Inter', 'system-ui', sans-serif";
Chart.defaults.color = '#64748b';

new Chart(document.getElementById(@json($chartConge)), {
    type: 'doughnut',
    data: {
        labels: ['Congé pris', 'Congé restant'],
        datasets: [{
            data: @json([$courant['jours_conge'], $courant['jours_restants']]),
            backgroundColor: ['#3b82f6', '#10b981'],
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
                    label: ctx => ` ${ctx.label} : ${ctx.parsed} jour(s)`
                }
            }
        }
    }
});

new Chart(document.getElementById(@json($chartActivite)), {
    type: 'bar',
    data: {
        labels: @json($serie->pluck('annee')),
        datasets: [
            {
                label: 'Jours de mission',
                data: @json($serie->pluck('jours_mission')),
                backgroundColor: '#e87722',
                borderRadius: 6,
            },
            {
                label: 'Jours de congé pris',
                data: @json($serie->pluck('jours_conge')),
                backgroundColor: '#3b82f6',
                borderRadius: 6,
            },
            {
                label: 'Autres congés',
                data: @json($serie->pluck('autres_conges')),
                backgroundColor: '#94a3b8',
                borderRadius: 6,
            },
            {
                label: "Autorisations d'absence",
                data: @json($serie->pluck('autorisations')),
                backgroundColor: '#f59e0b',
                borderRadius: 6,
            },
        ]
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
            legend: {
                position: 'bottom',
                labels: { boxWidth: 12, usePointStyle: true }
            }
        }
    }
});
</script>
@endpush
