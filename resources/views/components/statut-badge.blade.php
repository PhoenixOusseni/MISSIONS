@props(['statut', 'libelle' => null])
@php
$map = [
    'brouillon'         => ['class' => 'badge-gray',    'label' => 'Brouillon'],
    'soumise'           => ['class' => 'badge-blue',    'label' => 'Soumise — Att. DG'],
    'en_revision'       => ['class' => 'badge-amber',   'label' => 'En révision'],
    'validee_comptable' => ['class' => 'badge-cyan',    'label' => 'Validée (Comptable)'],
    'rejetee_comptable' => ['class' => 'badge-red',     'label' => 'Rejetée (Comptable)'],
    'approuvee_dg'      => ['class' => 'badge-indigo',  'label' => 'Approuvée DG'],
    'rejetee_dg'        => ['class' => 'badge-red',     'label' => 'Rejetée DG'],
    'validee_raf'       => ['class' => 'badge-green',   'label' => 'Validée — Att. Ordre'],
    'rejetee_raf'       => ['class' => 'badge-red',     'label' => 'Rejetée (RAF/AC)'],
    'ordre_emis'        => ['class' => 'badge-purple',  'label' => 'Ordre émis'],
    'en_cours'          => ['class' => 'badge-orange',  'label' => 'En cours'],
    'terminee'          => ['class' => 'badge-emerald', 'label' => 'Terminée'],
    'annulee'           => ['class' => 'badge-gray',    'label' => 'Annulée'],
    'approuvee'         => ['class' => 'badge-green',   'label' => 'Approuvée'],
    'rejetee'           => ['class' => 'badge-red',     'label' => 'Rejetée'],
];
$info = $map[$statut] ?? ['class' => 'badge-gray', 'label' => $statut];
@endphp
<span class="{{ $info['class'] }}">{{ $libelle ?? $info['label'] }}</span>
