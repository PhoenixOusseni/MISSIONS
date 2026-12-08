{{--
  Composant partiel réutilisable : affiche le détail d'une mission.
  Requis : $mission (avec relations chargées)
--}}
<div class="card mb-6">
    <div class="card-body">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-mono text-orange-500 font-semibold mb-1">{{ $mission->reference }}</p>
                <h2 class="text-xl font-bold text-slate-800">{{ $mission->titre }}</h2>
                <div class="flex flex-wrap items-center gap-2 mt-2">
                    <x-statut-badge :statut="$mission->statut"/>
                    <x-priorite-badge :priorite="$mission->priorite"/>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-100">
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide">Demandeur</p>
                <p class="text-sm font-medium mt-1">{{ $mission->demandeur->nom_complet }}</p>
                <p class="text-xs text-slate-400">{{ $mission->demandeur->poste }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide">Zone</p>
                <p class="text-sm font-medium mt-1">{{ $mission->zone_intervention ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide">Période</p>
                <p class="text-sm font-medium mt-1">{{ $mission->date_debut->format('d/m/Y') }} → {{ $mission->date_fin->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide">Durée</p>
                <p class="text-sm font-medium mt-1">{{ $mission->duree_jours }} jour(s)</p>
            </div>
        </div>
    </div>
</div>

@if($mission->contexte || $mission->objectif_general)
<div class="card mb-4">
    <div class="card-header"><h3 class="font-semibold text-slate-700">Contexte & Objectif général</h3></div>
    <div class="card-body space-y-3">
        @if($mission->contexte)
        <p class="text-sm text-slate-600 leading-relaxed">{{ $mission->contexte }}</p>
        @endif
        @if($mission->objectif_general)
        <div class="bg-orange-50 border border-orange-200 rounded-lg p-3 text-sm text-orange-800">
            <strong>Objectif général :</strong> {{ $mission->objectif_general }}
        </div>
        @endif
    </div>
</div>
@endif

@if($mission->objectifsSpecifiques->count())
<div class="card mb-4">
    <div class="card-header"><h3 class="font-semibold text-slate-700">Objectifs spécifiques</h3></div>
    <div class="card-body"><ul class="space-y-2">
        @foreach($mission->objectifsSpecifiques as $obj)
        <li class="flex gap-3 text-sm text-slate-600">
            <span class="w-6 h-6 bg-orange-100 text-orange-600 rounded-full text-xs flex items-center justify-center flex-shrink-0 font-semibold mt-0.5">{{ $obj->ordre }}</span>
            {{ $obj->description }}
        </li>
        @endforeach
    </ul></div>
</div>
@endif

@if($mission->activites->count() || $mission->livrables->count())
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
    @if($mission->activites->count())
    <div class="card">
        <div class="card-header"><h3 class="font-semibold text-slate-700">Activités</h3></div>
        <div class="card-body"><ul class="space-y-2">
            @foreach($mission->activites as $a)
            <li class="flex gap-2 text-sm text-slate-600">
                <svg class="w-4 h-4 text-blue-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                {{ $a->description }}
            </li>
            @endforeach
        </ul></div>
    </div>
    @endif
    @if($mission->livrables->count())
    <div class="card">
        <div class="card-header"><h3 class="font-semibold text-slate-700">Livrables</h3></div>
        <div class="card-body"><ul class="space-y-2">
            @foreach($mission->livrables as $l)
            <li class="flex gap-2 text-sm text-slate-600">
                <svg class="w-4 h-4 text-green-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                {{ $l->description }}
            </li>
            @endforeach
        </ul></div>
    </div>
    @endif
</div>
@endif

@include('missions._equipe_liste', ['mission' => $mission])

{{-- Budget résumé --}}
@if($mission->budgetLignes->count())
<div class="card mb-4">
    <div class="card-header">
        <h3 class="font-semibold text-slate-700">Budget prévisionnel</h3>
        <span class="font-bold text-orange-600">{{ number_format($mission->budget_total_previsionnel, 0, ',', ' ') }} XOF</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="table-th">Poste</th><th class="table-th">Catégorie</th>
                    <th class="table-th text-right">Montant (XOF)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mission->budgetLignes as $l)
                <tr class="table-row">
                    <td class="table-td font-medium">{{ $l->poste }}</td>
                    <td class="table-td capitalize text-slate-500">{{ $l->categorie ?? '—' }}</td>
                    <td class="table-td text-right font-semibold">{{ number_format($l->montant_previsionnel, 0, ',', ' ') }}</td>
                </tr>
                @endforeach
            </tbody>
            @if($mission->noteFrais)
            @php
                $noteFrais     = $mission->noteFrais->load('lignes');
                $totalJustifie = $noteFrais->total_justifie;
                $avance        = (float) $noteFrais->avance_recue;
                $reste         = $avance - $totalJustifie;
            @endphp
            <tfoot>
                <tr class="border-t border-slate-200 bg-slate-50">
                    <td colspan="2" class="px-4 py-2 text-right text-sm text-slate-500">Total justifié :</td>
                    <td class="px-4 py-2 text-right text-sm font-semibold text-slate-700">{{ number_format($totalJustifie, 0, ',', ' ') }} XOF</td>
                </tr>
                <tr class="border-t border-slate-200 {{ $reste >= 0 ? 'bg-amber-50' : 'bg-green-50' }}">
                    <td colspan="2" class="px-4 py-2 text-right text-sm font-semibold {{ $reste >= 0 ? 'text-amber-700' : 'text-green-700' }}">
                        {{ $reste >= 0 ? 'Reste à reverser' : 'Reste à percevoir' }} :
                    </td>
                    <td class="px-4 py-2 text-right text-sm font-bold {{ $reste >= 0 ? 'text-amber-700' : 'text-green-700' }}">
                        {{ number_format(abs($reste), 0, ',', ' ') }} XOF
                    </td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endif

{{-- Pièces jointes (liens Google Drive) --}}
@if($mission->lien_tdr || $mission->lien_budget || $mission->lien_fiche_securite)
<div class="card mb-4">
    <div class="card-header"><h3 class="font-semibold text-slate-700">Pièces jointes</h3></div>
    <div class="divide-y divide-slate-100">
        @if($mission->lien_tdr)
        <div class="flex items-center justify-between px-6 py-3">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-sm font-medium">Termes de Référence (TDR)</p>
            </div>
            <a href="{{ $mission->lien_tdr }}" target="_blank" rel="noopener"
               class="btn-secondary btn-sm flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Ouvrir
            </a>
        </div>
        @endif
        @if($mission->lien_budget)
        <div class="flex items-center justify-between px-6 py-3">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-sm font-medium">Budget</p>
            </div>
            <a href="{{ $mission->lien_budget }}" target="_blank" rel="noopener"
               class="btn-secondary btn-sm flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Ouvrir
            </a>
        </div>
        @endif
        @if($mission->lien_fiche_securite)
        <div class="flex items-center justify-between px-6 py-3">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-sm font-medium">Fiche de sécurité</p>
            </div>
            <a href="{{ $mission->lien_fiche_securite }}" target="_blank" rel="noopener"
               class="btn-secondary btn-sm flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Ouvrir
            </a>
        </div>
        @endif
    </div>
</div>
@endif

{{-- Historique --}}
@if(isset($mission->historique) && $mission->historique->count())
<div class="card">
    <div class="card-header"><h3 class="font-semibold text-slate-700">Historique</h3></div>
    <div class="card-body">
        <div class="space-y-4">
            @foreach($mission->historique as $h)
            <div class="flex gap-3">
                <div class="w-7 h-7 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <div class="w-2.5 h-2.5 bg-orange-500 rounded-full"></div>
                </div>
                <div>
                    <p class="text-sm font-medium">{{ \App\Models\HistoriqueStatut::labelStatut($h->nouveau_statut) }}</p>
                    <p class="text-xs text-slate-400">{{ $h->modificateur->nom_complet }} · {{ $h->created_at->format('d/m/Y H:i') }}</p>
                    @if($h->commentaire)
                    <p class="text-sm text-slate-500 mt-1 italic">{{ $h->commentaire }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
