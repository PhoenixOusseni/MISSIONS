@props(['priorite'])
@php
$map = [
    'normale'      => ['class' => 'badge-gray',   'label' => 'Normale'],
    'urgente'      => ['class' => 'badge-amber',  'label' => 'Urgente'],
    'tres_urgente' => ['class' => 'badge-red',    'label' => 'Très urgente'],
];
$info = $map[$priorite] ?? ['class' => 'badge-gray', 'label' => $priorite];
@endphp
<span class="{{ $info['class'] }}">{{ $info['label'] }}</span>
