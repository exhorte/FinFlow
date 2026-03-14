@extends('layouts.app')

@section('title', 'Activité & Croissance')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('rapports.index') }}" class="btn btn-outline-secondary btn-sm rounded-circle me-2">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="h4 fw-bold mb-0 d-inline-block" style="color:#1F3864;">Activité & Croissance</h1>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Graphique Évolution --}}
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-header bg-white border-0 p-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Évolution sur 12 mois</h5>
                <div class="d-flex gap-3 small">
                    <span class="d-flex align-items-center"><i class="bi bi-circle-fill text-primary me-1" style="font-size:8px;"></i> Décaissements</span>
                    <span class="d-flex align-items-center"><i class="bi bi-circle-fill text-success me-1" style="font-size:8px;"></i> Remboursements</span>
                </div>
            </div>
            <div class="card-body p-4">
                <div style="height: 350px;">
                    <canvas id="activityChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tableau Récap --}}
<div class="card border-0 shadow-sm" style="border-radius:20px;">
    <div class="card-header bg-white border-0 p-4">
        <h5 class="fw-bold mb-0">Tableau Récapitulatif Mensuel</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase fw-bold">
                    <tr>
                        <th class="ps-4 py-3">Mois</th>
                        <th class="text-center">Prêts Accordés</th>
                        <th class="text-end">Décaissements (F)</th>
                        <th class="text-end">Remboursements (F)</th>
                        <th class="text-center">Nouv. Membres</th>
                        <th class="text-center">Solde Flux</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(array_reverse($tableau) as $ligne)
                    <tr>
                        <td class="ps-4 fw-bold">{{ $ligne['mois'] }}</td>
                        <td class="text-center">{{ $ligne['nb_prets'] }}</td>
                        <td class="text-end font-monospace">{{ number_format($ligne['decaisse'], 0, ',', ' ') }}</td>
                        <td class="text-end font-monospace text-success">{{ number_format($ligne['rembourse'], 0, ',', ' ') }}</td>
                        <td class="text-center">
                            <span class="badge bg-info-subtle text-info px-2">+{{ $ligne['membres'] }}</span>
                        </td>
                        <td class="text-center">
                            @php $solde = $ligne['rembourse'] - $ligne['decaisse']; @endphp
                            <span class="fw-bold {{ $solde >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $solde >= 0 ? '+' : '' }}{{ number_format($solde, 0, ',', ' ') }}
                            </span>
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
    const ctx = document.getElementById('activityChart').getContext('2d');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [
                {
                    label: 'Décaissements',
                    data: @json($data_decaisse),
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#0d6efd'
                },
                {
                    label: 'Remboursements',
                    data: @json($data_rembourse),
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#198754'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index',
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    padding: 12,
                    backgroundColor: 'rgba(31, 56, 100, 0.9)',
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 },
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.raw.toLocaleString() + ' F';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [5, 5] },
                    ticks: {
                        callback: function(value) {
                            if (value >= 1000000) return (value/1000000).toFixed(1) + 'M';
                            if (value >= 1000) return (value/1000).toFixed(0) + 'k';
                            return value;
                        }
                    }
                },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>
@endsection
