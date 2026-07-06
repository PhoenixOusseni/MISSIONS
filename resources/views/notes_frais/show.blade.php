@extends('layouts.app')
@section('title', 'Note de frais — ' . $mission->reference)

@section('content')
<div class="mt-2 max-w-5xl">

    <div class="mb-6 flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Note de frais</h2>
            <p class="text-sm text-slate-500 mt-0.5">{{ $mission->reference }} — {{ $mission->titre }}</p>
        </div>
        <div class="flex gap-2">
            @if(auth()->id() === $mission->demandeur_id || auth()->user()->isAdmin())
            <a href="{{ route('notes_frais.create', $mission) }}" class="btn-secondary btn-sm">Modifier</a>
            @endif
            <a href="{{ route('notes_frais.imprimer', $mission) }}" target="_blank" class="btn-primary btn-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Imprimer
            </a>
            <a href="{{ route('missions.show', $mission) }}" class="btn-secondary btn-sm">← Mission</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body border-b border-slate-200 grid grid-cols-3 gap-4 text-sm">
            <div><span class="text-slate-500">Demandeur :</span> <span class="font-semibold">{{ $mission->demandeur->nom_complet }}</span></div>
            <div><span class="text-slate-500">Date note :</span> <span class="font-semibold">{{ $noteFrais->date_note->format('d/m/Y') }}</span></div>
            <div><span class="text-slate-500">Activité :</span> <span class="font-semibold">{{ $mission->titre }}</span></div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50">
                        <th class="table-th pl-6">Libellé des dépenses</th>
                        <th class="table-th text-right">Montant (XOF)</th>
                        <th class="table-th">Type de pièce justificative</th>
                        <th class="table-th">Observation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($noteFrais->lignes as $ligne)
                    <tr>
                        <td class="py-3 pl-6 font-medium text-slate-800">{{ $ligne->libelle }}</td>
                        <td class="py-3 table-td text-right">
                            @if($ligne->montant)
                                {{ number_format($ligne->montant, 0, ',', ' ') }}
                            @else
                                <span class="text-slate-300">—</span>
                            @endif
                        </td>
                        <td class="py-3 table-td text-slate-600">{{ $ligne->type_piece_justificative ?? '—' }}</td>
                        <td class="py-3 table-td text-slate-500">{{ $ligne->observation ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-slate-300 bg-slate-50 font-semibold">
                        <td class="py-3 pl-6 text-slate-700">TOTAL justifié</td>
                        <td class="py-3 table-td text-right text-slate-800">{{ number_format($noteFrais->total_justifie, 0, ',', ' ') }} XOF</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr class="border-t border-slate-200 bg-blue-50/50 font-semibold">
                        <td class="py-3 pl-6 text-blue-700">Avance reçue</td>
                        <td class="py-3 table-td text-right text-blue-700">{{ number_format($noteFrais->avance_recue, 0, ',', ' ') }} XOF</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr class="border-t border-slate-200 font-bold {{ $noteFrais->reste >= 0 ? 'bg-amber-50' : 'bg-green-50' }}">
                        <td class="py-3 pl-6 {{ $noteFrais->reste >= 0 ? 'text-amber-700' : 'text-green-700' }}">
                            {{ $noteFrais->reste >= 0 ? 'Reste à reverser' : 'Reste à percevoir' }}
                        </td>
                        <td class="py-3 table-td text-right {{ $noteFrais->reste >= 0 ? 'text-amber-700' : 'text-green-700' }}">
                            {{ number_format(abs($noteFrais->reste), 0, ',', ' ') }} XOF
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if($noteFrais->justifie_le || $noteFrais->reversement_fait_le)
        <div class="card-body border-t border-slate-200 grid grid-cols-2 gap-4 text-sm">
            <div><span class="text-slate-500">Justifié le :</span> <span class="font-semibold">{{ $noteFrais->justifie_le?->format('d/m/Y') ?? '—' }}</span></div>
            <div><span class="text-slate-500">Reversement fait le :</span> <span class="font-semibold">{{ $noteFrais->reversement_fait_le?->format('d/m/Y') ?? '—' }}</span></div>
        </div>
        @endif
    </div>
</div>
@endsection
