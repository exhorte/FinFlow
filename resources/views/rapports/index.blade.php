@extends('layouts.app')

@section('title', 'Rapports & Analyses')

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1" style="color:#1F3864;">Rapports & Analyses</h1>
    <p class="text-muted small">Tableau de bord de suivi opérationnel et financier</p>
</div>

<div class="row g-4 justify-content-center">
    {{-- Analyse Portefeuille --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 hover-lift text-center p-4" style="border-radius:20px;">
            <div class="card-body">
                <div class="avatar-circle mx-auto mb-4 bg-primary-subtle text-primary" style="width:80px;height:80px;font-size:2rem;">
                    <i class="bi bi-wallet2"></i>
                </div>
                <h5 class="fw-bold mb-3">Portefeuille</h5>
                <p class="text-muted small mb-4">Analyse de l'encours total, ventilation par produit et par agent, et taux de recouvrement.</p>
                <a href="{{ route('rapports.portefeuille') }}" class="btn btn-outline-primary rounded-pill px-4 w-100">
                    Ouvrir le rapport
                </a>
            </div>
        </div>
    </div>

    {{-- Suivi des Impayés --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 hover-lift text-center p-4" style="border-radius:20px;">
            <div class="card-body">
                <div class="avatar-circle mx-auto mb-4 bg-danger-subtle text-danger" style="width:80px;height:80px;font-size:2rem;">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <h5 class="fw-bold mb-3">Impayés & Retards</h5>
                <p class="text-muted small mb-4">Suivi détaillé des traites en retard, groupées par ancienneté (PAR-30, 60, 90+).</p>
                <a href="{{ route('rapports.impayes') }}" class="btn btn-outline-danger rounded-pill px-4 w-100">
                    Consulter les retards
                </a>
            </div>
        </div>
    </div>

    {{-- Activité Mensuelle --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 hover-lift text-center p-4" style="border-radius:20px;">
            <div class="card-body">
                <div class="avatar-circle mx-auto mb-4 bg-success-subtle text-success" style="width:80px;height:80px;font-size:2rem;">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <h5 class="fw-bold mb-3">Activité & Croissance</h5>
                <p class="text-muted small mb-4">Visualisation des décaissements mensuels, flux de trésorerie et nouveaux membres.</p>
                <a href="{{ route('rapports.activite') }}" class="btn btn-outline-success rounded-pill px-4 w-100">
                    Voir les tendances
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.hover-lift {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}
.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
</style>
@endsection
