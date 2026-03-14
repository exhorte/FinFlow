@props(['statut'])

@php
    $config = [
        'en_attente'     => ['color' => 'warning',   'label' => 'En attente'],
        'en_instruction' => ['color' => 'info',      'label' => 'En instruction'],
        'approuve'       => ['color' => 'primary',   'label' => 'Approuvé'],
        'decaisse'       => ['color' => 'cyan',      'label' => 'Décaissé'],
        'en_cours'       => ['color' => 'primary',   'label' => 'En cours'],
        'en_retard'      => ['color' => 'danger',    'label' => 'En retard'],
        'solde'          => ['color' => 'success',   'label' => 'Soldé'],
        'rejete'         => ['color' => 'secondary', 'label' => 'Rejeté'],
        'annule'         => ['color' => 'dark',      'label' => 'Annulé'],
    ][$statut] ?? ['color' => 'secondary', 'label' => $statut];
@endphp

<span class="badge bg-{{ $config['color'] }}-subtle text-{{ $config['color'] }} border border-{{ $config['color'] }} px-2 py-1" 
      style="{{ $config['color'] == 'cyan' ? 'background-color: #e0fcff !important; color: #008b8b !important; border-color: #008b8b !important;' : '' }}">
    {{ $config['label'] }}
</span>
