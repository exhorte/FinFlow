@extends('layouts.app')

@section('title', 'Rapport des Impayés')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('rapports.index') }}" class="btn btn-outline-secondary btn-sm rounded-circle me-2">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="h4 fw-bold mb-0 d-inline-block" style="color:#1F3864;">Suivi des Impayés</h1>
    </div>
    <div class="text-end">
        <h5 class="fw-bold text-danger mb-0">{{ number_format($groupes['1-30']->sum('montant_retard') + $groupes['31-60']->sum('montant_retard') + $groupes['61-90']->sum('montant_retard') + $groupes['plus90']->sum('montant_retard'), 0, ',', ' ') }} F</h5>
        <p class="text-muted small mb-0">Volume total en retard</p>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden" style="border-radius:20px;">
    <div class="card-header bg-white p-0">
        <ul class="nav nav-tabs nav-justified border-0" id="impayesTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link active py-3 fw-bold text-warning" data-bs-toggle="tab" data-bs-target="#tab-1-30">
                    <i class="bi bi-exclamation-triangle me-2"></i>1 - 30 Jours
                    <span class="badge bg-warning text-dark ms-1">{{ $groupes['1-30']->count() }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-3 fw-bold text-orange" data-bs-toggle="tab" data-bs-target="#tab-31-60">
                    <i class="bi bi-exclamation-octagon me-2"></i>31 - 60 Jours
                    <span class="badge bg-orange text-white ms-1" style="background-color: #fd7e14 !important;">{{ $groupes['31-60']->count() }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-3 fw-bold text-danger" data-bs-toggle="tab" data-bs-target="#tab-61-plus">
                    <i class="bi bi-exclamation-diamond me-2"></i>Plus de 60 Jours
                    <span class="badge bg-danger ms-1">{{ $groupes['61-90']->count() + $groupes['plus90']->count() }}</span>
                </button>
            </li>
        </ul>
    </div>
    <div class="card-body p-0">
        <div class="tab-content">
            {{-- Tranche 1-30 --}}
            <div class="tab-pane fade show active" id="tab-1-30">
                @include('rapports.partials.impayes_table', ['items' => $groupes['1-30'], 'color' => 'warning'])
            </div>
            {{-- Tranche 31-60 --}}
            <div class="tab-pane fade" id="tab-31-60">
                @include('rapports.partials.impayes_table', ['items' => $groupes['31-60'], 'color' => 'orange'])
            </div>
            {{-- Tranche 61+ --}}
            <div class="tab-pane fade" id="tab-61-plus">
                @php $combined = $groupes['61-90']->merge($groupes['plus90']); @endphp
                @include('rapports.partials.impayes_table', ['items' => $combined, 'color' => 'danger'])
            </div>
        </div>
    </div>
</div>

<style>
.nav-tabs .nav-link { border: none; border-bottom: 3px solid transparent; color: #6c757d; }
.nav-tabs .nav-link.active { border-bottom-color: currentColor; background: #f8f9fa; }
.text-orange { color: #fd7e14; }
</style>
@endsection
