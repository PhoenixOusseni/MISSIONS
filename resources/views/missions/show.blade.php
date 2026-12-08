@extends('layouts.app')
@section('title', $mission->reference . ' — ' . $mission->titre)

@section('header-actions')
    @if ($mission->peutEtreModifiee() && (auth()->id() === $mission->demandeur_id || auth()->user()->isAdmin()))
        <a href="{{ route('missions.edit', $mission) }}" class="btn-secondary btn-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            Modifier
        </a>
    @endif
    @if ($mission->peutEtreSoumise() && auth()->id() === $mission->demandeur_id)
        <form method="POST" action="{{ route('missions.soumettre', $mission) }}" class="inline">
            @csrf
            <button type="submit" class="btn-primary btn-sm"
                onclick="return confirm('Soumettre cette mission pour validation ?')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
                Soumettre
            </button>
        </form>
    @endif
@endsection

@section('content')
    <div class="mt-2 max-w-5xl">

        {{-- Alertes statut --}}
        @if ($mission->estRejetee())
            @php $lastRejet = $mission->workflowValidations->firstWhere('decision', 'rejete') @endphp
            <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-5 flex gap-4">
                <svg class="w-6 h-6 text-red-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold text-red-700">Mission rejetée</p>
                    @if ($lastRejet?->commentaire)
                        <p class="text-red-600 text-sm mt-1">{{ $lastRejet->commentaire }}</p>
                    @endif
                </div>
            </div>
        @endif

        @if ($mission->statut === 'en_revision')
            @php $lastRevision = $mission->workflowValidations->firstWhere('decision', 'renvoye_revision') @endphp
            <div class="mb-6 bg-amber-50 border border-amber-200 rounded-xl p-5 flex gap-4">
                <svg class="w-6 h-6 text-amber-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    <p class="font-semibold text-amber-700">Mission renvoyée en révision</p>
                    @if ($lastRevision?->commentaire)
                        <p class="text-amber-600 text-sm mt-1">{{ $lastRevision->commentaire }}</p>
                    @endif
                    <a href="{{ route('missions.edit', $mission) }}" class="btn-warning btn-sm mt-3 inline-flex">
                        Corriger et resoumettre
                    </a>
                </div>
            </div>
        @endif

        @if ($mission->estOrdreEmis() && $mission->ordreMission)
            <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-5 flex items-center justify-between flex-wrap gap-3">
                <div class="flex gap-4">
                    <svg class="w-6 h-6 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="font-semibold text-green-700">Ordre de mission disponible</p>
                        <p class="text-green-600 text-sm">N° {{ $mission->ordreMission->numero_ordre }} — émis le
                            {{ $mission->ordreMission->date_emission->format('d/m/Y') }}</p>
                    </div>
                </div>
                @php
                    $u = auth()->user();
                    $peutVoirOrdre    = $u->isAgentComptable() || $u->isAdmin() || $u->isDG() || $u->isRaf() || $u->id === $mission->demandeur_id;
                    $peutGererNote    = $u->id === $mission->demandeur_id || $u->isAdmin();
                    $peutVoirNote     = $peutGererNote || $u->isDG() || $u->isRaf() || $u->isAgentComptable();
                @endphp
                <div class="flex gap-2 flex-wrap">
                    @if ($peutVoirOrdre)
                        <a href="{{ route('ordres.imprimer', $mission) }}" class="btn-success btn-sm" target="_blank">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Imprimer l'ordre
                        </a>
                    @endif
                    @if ($peutGererNote)
                        <a href="{{ route('notes_frais.create', $mission) }}" class="btn-primary btn-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 7H6a2 2 0 00-2 2v9a2 2 0 002 2h9a2 2 0 002-2v-3M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2M9 7h6m-3 4v4m-2-2h4" />
                            </svg>
                            {{ $mission->noteFrais ? 'Modifier la note de frais' : 'Créer la note de frais' }}
                        </a>
                    @endif
                    @if ($peutVoirNote && $mission->noteFrais)
                        <a href="{{ route('notes_frais.imprimer', $mission) }}" class="btn-secondary btn-sm" target="_blank">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Imprimer note de frais
                        </a>
                    @endif
                </div>
            </div>
        @endif

        {{-- En-tête de la mission --}}
        <div class="card mb-6">
            <div class="card-body" x-data="{ openDemande: false }">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-mono text-orange-500 font-semibold mb-1">{{ $mission->reference }}</p>
                        <h2 class="text-xl font-bold text-slate-800">{{ $mission->titre }}</h2>
                        <div class="flex flex-wrap items-center gap-2 mt-2">
                            <x-statut-badge :statut="$mission->statut" />
                            <x-priorite-badge :priorite="$mission->priorite" />
                            @if ($mission->nb_revisions > 0)
                                <span class="badge badge-amber">{{ $mission->nb_revisions }} révision(s)</span>
                            @endif
                        </div>
                        <button type="button" @click="openDemande = !openDemande" class="btn-secondary btn-sm mt-3">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <span x-text="openDemande ? 'Masquer la demande' : 'Voir la demande'"></span>
                            <svg class="w-4 h-4 transition-transform" :class="openDemande ? 'rotate-180' : ''"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </div>
                    <div class="text-right text-sm text-slate-500">
                        <p>Créée le {{ $mission->created_at->format('d/m/Y') }}</p>
                        @if ($mission->submitted_at)
                            <p>Soumise le {{ $mission->submitted_at->format('d/m/Y') }}</p>
                        @endif
                    </div>
                </div>

                {{-- Accordéon — Détail de la demande --}}
                <div x-show="openDemande" x-collapse x-cloak
                    class="mt-4 pt-4 border-t border-slate-100 space-y-5 text-sm text-slate-600">
                    <div class="grid grid-cols-2 gap-4 bg-slate-50 rounded-lg p-4">
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wide">Zone d'intervention</p>
                            <p class="font-medium text-slate-700 mt-0.5">{{ $mission->zone_intervention ?? '—' }}</p>
                            @if ($mission->lieu_precis)
                                <p class="text-xs text-slate-400">{{ $mission->lieu_precis }}</p>
                            @endif
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wide">Période</p>
                            <p class="font-medium text-slate-700 mt-0.5">{{ $mission->date_debut->format('d/m/Y') }}
                                au {{ $mission->date_fin->format('d/m/Y') }}</p>
                            <p class="text-xs text-slate-400">{{ $mission->duree_jours }} jour(s)</p>
                        </div>
                    </div>

                    @if ($mission->contexte)
                        <div>
                            <p class="font-semibold text-slate-700 mb-1">Contexte et justification</p>
                            <p class="leading-relaxed">{{ $mission->contexte }}</p>
                        </div>
                    @endif
                    @if ($mission->objectif_general)
                        <div>
                            <p class="font-semibold text-slate-700 mb-1">Objectif général</p>
                            <p class="leading-relaxed">{{ $mission->objectif_general }}</p>
                        </div>
                    @endif
                    @if ($mission->description_detaillee)
                        <div>
                            <p class="font-semibold text-slate-700 mb-1">Description détaillée</p>
                            <div class="prose prose-sm max-w-none">
                                {!! $mission->description_detaillee !!}
                            </div>
                        </div>
                    @endif
                    @if (! $mission->contexte && ! $mission->objectif_general && ! $mission->description_detaillee)
                        <p class="text-center text-slate-400 py-6">Aucune description renseignée</p>
                    @endif
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-100">
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wide">Demandeur</p>
                        <p class="text-sm font-medium mt-1">{{ $mission->demandeur->nom_complet }}</p>
                        <p class="text-xs text-slate-400">{{ $mission->demandeur->poste }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wide">Projet</p>
                        <p class="text-sm font-medium mt-1">{{ $mission->projet?->code ?? '—' }}</p>
                        @if ($mission->projet)
                            <p class="text-xs text-slate-400">{{ $mission->projet->nom }}</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wide">Zone</p>
                        <p class="text-sm font-medium mt-1">{{ $mission->zone_intervention ?? '—' }}</p>
                        @if ($mission->lieu_precis)
                            <p class="text-xs text-slate-400">{{ $mission->lieu_precis }}</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wide">Période</p>
                        <p class="text-sm font-medium mt-1">{{ $mission->date_debut->format('d/m/Y') }}</p>
                        <p class="text-xs text-slate-400">au {{ $mission->date_fin->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wide">Durée</p>
                        <p class="text-sm font-medium mt-1">{{ $mission->duree_jours }} jour(s)</p>
                    </div>
                </div>
            </div>
        </div>

        @include('missions._equipe_liste', ['mission' => $mission, 'afficherVide' => true])

        {{-- Onglets --}}
        <div x-data="{ tab: 'budget' }">
            <div class="flex gap-1 bg-white border border-slate-200 rounded-xl p-1 mb-6">
                @foreach (['budget' => 'Budget', 'fichiers' => 'Pièces jointes', 'historique' => 'Historique'] as $key => $label)
                    <button type="button" @click="tab = '{{ $key }}'"
                        :class="tab === '{{ $key }}' ? 'bg-orange-500 text-white shadow-sm' :
                            'text-slate-600 hover:text-slate-800'"
                        class="flex-1 text-sm font-medium py-2 px-3 rounded-lg transition-colors">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            {{-- Budget --}}
            <div x-show="tab === 'budget'">
                <div class="card">
                    <div class="card-header">
                        <h3 class="font-semibold text-slate-700">Budget prévisionnel</h3>
                    </div>
                    @if ($mission->budgetLignes->isEmpty())
                        <div class="py-10 text-center text-slate-400 text-sm">Aucune ligne budgétaire</div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-slate-50 border-b border-slate-200">
                                    <tr>
                                        <th class="table-th">Poste</th>
                                        <th class="table-th">Catégorie</th>
                                        <th class="table-th">Qté</th>
                                        <th class="table-th">Nbr Jours</th>
                                        <th class="table-th text-right">Coût unit.</th>
                                        <th class="table-th text-right">Montant (XOF)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mission->budgetLignes as $l)
                                        <tr class="table-row">
                                            <td class="table-td font-medium">{{ $l->poste }}</td>
                                            <td class="table-td capitalize text-slate-500">{{ $l->categorie ?? '—' }}</td>
                                            <td class="table-td">{{ $l->quantite }}</td>
                                            <td class="table-td text-slate-500">{{ $l->nbr_jour }}</td>
                                            <td class="table-td text-right">
                                                {{ $l->cout_unitaire ? number_format($l->cout_unitaire, 0, ',', ' ') : '—' }}
                                            </td>
                                            <td class="table-td text-right font-semibold">
                                                {{ number_format($l->montant_previsionnel, 0, ',', ' ') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="border-t-2 border-orange-200">
                                    <tr class="bg-orange-50">
                                        <td colspan="5" class="px-4 py-3 text-right font-bold text-slate-700">Total :</td>
                                        <td class="px-4 py-3 text-right font-bold text-orange-600 text-base">
                                            {{ number_format($mission->budget_total_previsionnel, 0, ',', ' ') }} XOF
                                        </td>
                                    </tr>
                                    @if($mission->noteFrais)
                                    @php
                                        $nf            = $mission->noteFrais->loadMissing('lignes');
                                        $totalJustifie = $nf->total_justifie;
                                        $reste         = $mission->budget_total_previsionnel - $totalJustifie;
                                    @endphp
                                    <tr class="bg-slate-50 border-t border-slate-200">
                                        <td colspan="5" class="px-4 py-2.5 text-right text-sm font-semibold text-slate-600">Total justifié :</td>
                                        <td class="px-4 py-2.5 text-right text-sm font-semibold text-slate-700">
                                            {{ number_format($totalJustifie, 0, ',', ' ') }} XOF
                                        </td>
                                    </tr>
                                    <tr class="border-t border-slate-200 {{ $reste >= 0 ? 'bg-amber-50' : 'bg-green-50' }}">
                                        <td colspan="5" class="px-4 py-2.5 text-right text-sm font-bold {{ $reste >= 0 ? 'text-amber-700' : 'text-green-700' }}">
                                            {{ $reste >= 0 ? 'Reste à reverser' : 'Reste à percevoir' }} :
                                        </td>
                                        <td class="px-4 py-2.5 text-right text-sm font-bold {{ $reste >= 0 ? 'text-amber-700' : 'text-green-700' }}">
                                            {{ number_format(abs($reste), 0, ',', ' ') }} XOF
                                        </td>
                                    </tr>
                                    @endif
                                </tfoot>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Fichiers --}}
            <div x-show="tab === 'fichiers'">
                <div class="card">
                    <div class="card-header">
                        <h3 class="font-semibold text-slate-700">Pièces jointes</h3>
                    </div>
                    @php
                        $liens = [
                            'tdr'            => ['label' => 'Termes de Référence (TDR)', 'url' => $mission->lien_tdr],
                            'budget'         => ['label' => 'Budget',                    'url' => $mission->lien_budget],
                            'fiche_securite' => ['label' => 'Fiche de sécurité',         'url' => $mission->lien_fiche_securite],
                        ];
                        $avecLien = array_filter($liens, fn($l) => $l['url']);
                    @endphp
                    @if (empty($avecLien))
                        <div class="py-10 text-center text-slate-400 text-sm">Aucun lien de fichier renseigné</div>
                    @else
                        <div class="divide-y divide-slate-100">
                            @foreach ($avecLien as $lien)
                                <a href="{{ $lien['url'] }}" target="_blank" rel="noopener"
                                   class="flex items-center justify-between px-6 py-4 hover:bg-slate-50 transition-colors group">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-orange-50 rounded-lg flex items-center justify-center group-hover:bg-orange-100 transition-colors">
                                            <svg class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-slate-800">{{ $lien['label'] }}</p>
                                            <p class="text-xs text-slate-400 truncate max-w-xs">{{ $lien['url'] }}</p>
                                        </div>
                                    </div>
                                    <span class="btn-secondary btn-sm pointer-events-none">
                                        Ouvrir
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Historique --}}
            <div x-show="tab === 'historique'">
                <div class="card">
                    <div class="card-header">
                        <h3 class="font-semibold text-slate-700">Historique du workflow</h3>
                    </div>
                    <div class="card-body">
                        @if ($mission->historique->isEmpty())
                            <p class="text-center text-slate-400 text-sm py-6">Aucun historique</p>
                        @else
                            <div class="relative">
                                <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-slate-200"></div>
                                <div class="space-y-6">
                                    @foreach ($mission->historique as $h)
                                        <div class="flex gap-4 relative">
                                            <div
                                                class="w-8 h-8 bg-white border-2 border-orange-400 rounded-full flex items-center justify-center flex-shrink-0 z-10">
                                                <div class="w-3 h-3 bg-orange-400 rounded-full"></div>
                                            </div>
                                            <div class="flex-1 pb-2">
                                                <div class="flex items-center justify-between">
                                                    <p class="text-sm font-semibold text-slate-700">
                                                        {{ \App\Models\HistoriqueStatut::labelStatut($h->nouveau_statut) }}
                                                    </p>
                                                    <p class="text-xs text-slate-400">
                                                        {{ $h->created_at->format('d/m/Y H:i') }}</p>
                                                </div>
                                                <p class="text-xs text-slate-500 mt-0.5">par
                                                    {{ $h->modificateur->nom_complet }}</p>
                                                @if ($h->commentaire)
                                                    <p
                                                        class="text-sm text-slate-600 mt-2 bg-slate-50 rounded-lg px-3 py-2">
                                                        {{ $h->commentaire }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
