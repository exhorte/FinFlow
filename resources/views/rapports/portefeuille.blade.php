@extends('layouts.app')

@section('title', 'Rapport Portefeuille')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
    <div>
        <a href="{{ route('rapports.index') }}" class="btn btn-outline-secondary btn-sm rounded-circle me-2">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="h4 fw-bold mb-0 d-inline-block" style="color:#1F3864;">Analyse du Portefeuille</h1>
    </div>
    <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm">
        <i class="bi bi-printer me-1"></i> Imprimer le rapport
    </button>
</div>

{{-- Header pour l'impression --}}
<div class="d-none d-print-block text-center mb-5">
    <h2 class="fw-bold">FinFlow - Rapport de Portefeuille</h2>
    <p class="text-muted">Généré le {{ now()->format('d/m/Y H:i') }}</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <x-stat-card titre="Encours Total" valeur="{{ number_format($encours_total, 0, ',', ' ') }} F" icone="cash-stack" couleur="primary" />
    </div>
    <div class="col-md-3">
        <x-stat-card titre="PAR 30" valeur="{{ $par30 }}%" icone="exclamation-circle" couleur="warning" sous_titre="Retard > 30 jours" />
    </div>
    <div class="col-md-3">
        <x-stat-card titre="PAR 60" valeur="{{ $par60 }}%" icone="exclamation-diamond" couleur="orange" sous_titre="Retard > 60 jours" />
    </div>
    <div class="col-md-3">
        <x-stat-card titre="PAR 90" valeur="{{ $par90 }}%" icone="exclamation-triangle" couleur="danger" sous_titre="Retard > 90 jours" />
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Graphique Répartition Produit --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100" style="border-radius:20px;">
            <div class="card-header bg-white border-0 p-4 pb-0">
                <h5 class="fw-bold mb-0">Répartition par Produit</h5>
            </div>
            <div class="card-body p-4">
                <canvas id="productChart" height="250"></canvas>
            </div>
        </div>
    </div>

    {{-- Stats Produits (Tableau) --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100" style="border-radius:20px;">
            <div class="card-header bg-white border-0 p-4 pb-0">
                <h5 class="fw-bold mb-0">Détails Produits</h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr class="text-muted small">
                                <th>Produit</th>
                                <th class="text-center">Prêts</th>
                                <th class="text-end">Encours</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($par_produit as $nom => $data)
                            <tr>
                                <td class="fw-semibold">{{ $nom }}</td>
                                <td class="text-center">{{ $data['nb'] }}</td>
                                <td class="text-end font-monospace small">{{ number_format($data['montant'], 0, ',', ' ') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Suivi des Agents --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:20px;">
    <div class="card-header bg-white border-0 p-4">
        <h5 class="fw-bold mb-0">Performances par Agent de Crédit</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">Agent</th>
                        <th class="text-center">Membres</th>
                        <th class="text-center">Prêts Actifs</th>
                        <th class="text-center">Recouvrement</th>
                        <th class="text-end pe-4">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($par_agent as $agent)
                    <tr>
                        <td class="ps-4 fw-bold">{{ $agent['nom'] }}</td>
                        <td class="text-center">{{ $agent['membres'] }}</td>
                        <td class="text-center">{{ $agent['prets'] }}</td>
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <span class="fw-bold">{{ $agent['taux'] }}%</span>
                                <div class="progress" style="width: 100px; height: 6px;">
                                    <div class="progress-bar {{ $agent['taux'] > 95 ? 'bg-success' : ($agent['taux'] > 85 ? 'bg-primary' : 'bg-danger') }}" 
                                         role="progressbar" style="width: {{ $agent['taux'] }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="text-end pe-4">
                            @if($agent['taux'] > 95)
                                <span class="badge bg-success-subtle text-success border border-success px-2">Excellent</span>
                            @elseif($agent['taux'] > 85)
                                <span class="badge bg-primary-subtle text-primary border border-primary px-2">Bon</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger px-2">Alerte</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('productChart').getContext('2d');
    const data = @json($par_produit);
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Object.keys(data),
            datasets: [{
                label: 'Encours par produit (FCFA)',
                data: Object.values(data).map(d => d.montant),
                backgroundColor: 'rgba(31, 56, 100, 0.7)',
                borderColor: '#1F3864',
                borderWidth: 1,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString() + ' F';
                        }
                    }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
});
</script>

<style>
@media print {
    body { background: white !important; }
    #sidebar, .navbar, .d-print-none { display: none !important; }
    .content-wrapper { padding: 0 !important; margin: 0 !important; }
    .card { border: 1px solid #eee !important; box-shadow: none !important; }
}
</style>
@endsection
