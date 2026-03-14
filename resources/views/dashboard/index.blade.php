@extends('layouts.app')

@section('title', 'Tableau de Bord')

@section('content')

{{-- ══════════════════════════════════════════
     EN-TÊTE DE PAGE
══════════════════════════════════════════ --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-0" style="color:#1F3864;">
            <i class="bi bi-speedometer2 me-2 text-primary"></i>Tableau de Bord
        </h1>
        <p class="text-muted small mb-0">
            Bienvenue, <strong>{{ auth()->user()->name }}</strong> &mdash;
            {{ now()->translatedFormat('l d F Y') }}
        </p>
    </div>
    <div class="d-flex gap-2">
        @if($prets_en_attente > 0)
            <a href="{{ url('/prets?statut=en_attente') }}"
               class="btn btn-sm btn-warning d-flex align-items-center gap-1">
                <i class="bi bi-hourglass-split"></i>
                {{ $prets_en_attente }} en attente
            </a>
        @endif
        <a href="{{ url('/prets/create') }}"
           class="btn btn-sm btn-primary d-flex align-items-center gap-1">
            <i class="bi bi-plus-circle"></i> Nouveau prêt
        </a>
    </div>
</div>

{{-- ══════════════════════════════════════════
     LIGNE 1 — CARTES KPI
══════════════════════════════════════════ --}}
<div class="row g-3 mb-4">

    {{-- Membres actifs --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 kpi-card" style="border-radius:14px; border-left:4px solid #3a7bd5 !important;">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="kpi-icon rounded-3 p-3 flex-shrink-0" style="background:#e8f0fe;">
                    <i class="bi bi-people-fill fs-2" style="color:#3a7bd5;"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-muted small text-truncate">Membres actifs</div>
                    <div class="fw-bold display-6 lh-1 mt-1" style="color:#1F3864;font-size:2rem;">
                        {{ number_format($total_membres) }}
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-4">
                <a href="{{ url('/membres') }}" class="text-primary small text-decoration-none">
                    Voir tous les membres <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Prêts actifs --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 kpi-card" style="border-radius:14px; border-left:4px solid #1a9c5b !important;">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="kpi-icon rounded-3 p-3 flex-shrink-0" style="background:#e8fef0;">
                    <i class="bi bi-cash-stack fs-2" style="color:#1a9c5b;"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-muted small text-truncate">Prêts actifs</div>
                    <div class="fw-bold display-6 lh-1 mt-1" style="color:#1F3864;font-size:2rem;">
                        {{ number_format($total_prets_actifs) }}
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-4">
                <a href="{{ url('/prets?statut=en_cours') }}" class="small text-decoration-none" style="color:#1a9c5b;">
                    Voir prêts en cours <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Portefeuille --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 kpi-card" style="border-radius:14px; border-left:4px solid #0a7bc4 !important;">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="kpi-icon rounded-3 p-3 flex-shrink-0" style="background:#e8f8fe;">
                    <i class="bi bi-bank fs-2" style="color:#0a7bc4;"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-muted small text-truncate">Portefeuille</div>
                    <div class="fw-bold lh-1 mt-1" style="color:#1F3864;font-size:1.35rem;">
                        {{ number_format($portefeuille_total, 0, ',', ' ') }}
                        <span style="font-size:0.75rem;color:#6b7a99;">FCFA</span>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-4">
                <span class="small text-muted">
                    <i class="bi bi-info-circle me-1"></i>Décaissé + en cours + retard
                </span>
            </div>
        </div>
    </div>

    {{-- Prêts en retard --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 kpi-card" style="border-radius:14px; border-left:4px solid #dc3545 !important;">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="kpi-icon rounded-3 p-3 flex-shrink-0" style="background:#fee8e8;">
                    <i class="bi bi-exclamation-triangle-fill fs-2 text-danger"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-muted small text-truncate">En retard</div>
                    <div class="fw-bold display-6 lh-1 mt-1 text-danger" style="font-size:2rem;">
                        {{ number_format($prets_en_retard) }}
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-4">
                <a href="{{ url('/prets?statut=en_retard') }}" class="text-danger small text-decoration-none">
                    Gérer les retards <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

</div>

{{-- ══════════════════════════════════════════
     LIGNE — REMBOURSEMENTS DU MOIS (bandeau)
══════════════════════════════════════════ --}}
<div class="alert d-flex align-items-center gap-3 mb-4 border-0 shadow-sm"
     style="background:linear-gradient(135deg,#1F3864,#3a7bd5);border-radius:12px;color:#fff;">
    <i class="bi bi-arrow-repeat fs-3 flex-shrink-0"></i>
    <div>
        <div class="small opacity-75">Remboursements encaissés ce mois</div>
        <div class="fw-bold fs-5">
            {{ number_format($remboursements_mois, 0, ',', ' ') }} FCFA
        </div>
    </div>
    <a href="{{ url('/remboursements') }}"
       class="btn btn-sm btn-light ms-auto text-primary fw-semibold">
        Voir détails
    </a>
</div>

{{-- ══════════════════════════════════════════
     LIGNE 2 — GRAPHIQUES
══════════════════════════════════════════ --}}
<div class="row g-3 mb-4">

    {{-- Graphique Barres — Décaissements 6 mois --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
            <div class="card-header bg-transparent border-0 pt-3 pb-0 px-4 d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0" style="color:#1F3864;">
                    <i class="bi bi-bar-chart-fill me-2 text-primary"></i>
                    Décaissements — 6 derniers mois
                </h6>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3">FCFA</span>
            </div>
            <div class="card-body p-4">
                <canvas id="chartDecaissements" height="110"></canvas>
            </div>
        </div>
    </div>

    {{-- Graphique Doughnut — Répartition statuts --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
            <div class="card-header bg-transparent border-0 pt-3 pb-0 px-4">
                <h6 class="fw-bold mb-0" style="color:#1F3864;">
                    <i class="bi bi-pie-chart-fill me-2 text-info"></i>
                    Répartition des statuts
                </h6>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center p-3">
                @if(array_sum($chart_statuts['data']) > 0)
                    <canvas id="chartStatuts" height="220"></canvas>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-pie-chart fs-1 opacity-25 d-block mb-2"></i>
                        Aucun prêt enregistré
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

{{-- ══════════════════════════════════════════
     LIGNE 3 — TABLEAUX
══════════════════════════════════════════ --}}
<div class="row g-3">

    {{-- Prêts récents --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
            <div class="card-header bg-transparent border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0" style="color:#1F3864;">
                    <i class="bi bi-clock-history me-2 text-primary"></i>
                    Derniers prêts enregistrés
                </h6>
                <a href="{{ url('/prets') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    Voir tout
                </a>
            </div>
            <div class="card-body p-0">
                @if($prets_recents->isEmpty())
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-cash-coin fs-1 opacity-25 d-block mb-2"></i>
                        Aucun prêt enregistré pour le moment.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size:0.875rem;">
                            <thead style="background:#f8faff;">
                                <tr>
                                    <th class="fw-semibold ps-4" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Référence</th>
                                    <th class="fw-semibold" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Membre</th>
                                    <th class="fw-semibold" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Produit</th>
                                    <th class="fw-semibold" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Montant</th>
                                    <th class="fw-semibold" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Statut</th>
                                    <th class="fw-semibold pe-4" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prets_recents as $pret)
                                <tr>
                                    <td class="ps-4">
                                        <a href="{{ url('/prets/'.$pret->id) }}"
                                           class="fw-semibold text-decoration-none text-primary font-monospace">
                                            {{ $pret->reference }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-xs rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                                                 style="width:30px;height:30px;font-size:0.7rem;background:#3a7bd5;">
                                                {{ strtoupper(substr($pret->membre->prenom ?? 'M', 0, 1)) }}
                                            </div>
                                            <span>{{ $pret->membre->nom_complet ?? '—' }}</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">{{ $pret->produit->nom ?? '—' }}</td>
                                    <td class="fw-semibold" style="color:#1F3864;">
                                        {{ number_format($pret->montant_approuve ?? $pret->montant_demande, 0, ',', ' ') }}
                                        <span class="text-muted" style="font-size:0.72rem;">FCFA</span>
                                    </td>
                                    <td>
                                        @php
                                            $badge = match($pret->statut) {
                                                'en_attente'    => 'warning',
                                                'en_instruction'=> 'info',
                                                'approuve'      => 'info',
                                                'decaisse'      => 'primary',
                                                'en_cours'      => 'primary',
                                                'en_retard'     => 'danger',
                                                'solde'         => 'success',
                                                'rejete'        => 'secondary',
                                                'annule'        => 'secondary',
                                                default         => 'secondary',
                                            };
                                            $label = \App\Models\Pret::STATUTS[$pret->statut] ?? $pret->statut;
                                        @endphp
                                        <span class="badge bg-{{ $badge }}-subtle text-{{ $badge }} rounded-pill px-2 py-1">
                                            {{ $label }}
                                        </span>
                                    </td>
                                    <td class="pe-4 text-muted">
                                        {{ $pret->date_demande?->format('d/m/Y') ?? '—' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Prochaines échéances --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
            <div class="card-header bg-transparent border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0" style="color:#1F3864;">
                    <i class="bi bi-calendar-event me-2 text-warning"></i>
                    Prochaines échéances
                </h6>
                <a href="{{ url('/echeances') }}" class="btn btn-sm btn-outline-warning rounded-pill px-3"
                   style="color:#c27c00;border-color:#c27c00;">
                    Voir tout
                </a>
            </div>
            <div class="card-body p-0">
                @if($echeances_a_venir->isEmpty())
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-calendar-check fs-1 opacity-25 d-block mb-2"></i>
                        Aucune échéance à venir.
                    </div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($echeances_a_venir as $echeance)
                            @php
                                $jours = now()->diffInDays($echeance->date_prevue, false);
                                $urgence = $jours <= 3 ? 'danger' : ($jours <= 7 ? 'warning' : 'success');
                                $statBadge = match($echeance->statut) {
                                    'paye'      => 'success',
                                    'partiel'   => 'warning',
                                    'en_retard' => 'danger',
                                    default     => 'secondary',
                                };
                            @endphp
                            <li class="list-group-item border-0 px-4 py-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-semibold" style="font-size:0.85rem;color:#1F3864;">
                                            {{ $echeance->pret->membre->nom_complet ?? '—' }}
                                        </div>
                                        <div class="text-muted" style="font-size:0.75rem;">
                                            <i class="bi bi-receipt me-1"></i>
                                            {{ $echeance->pret->reference ?? '—' }}
                                        </div>
                                    </div>
                                    <span class="badge bg-{{ $statBadge }}-subtle text-{{ $statBadge }} rounded-pill px-2">
                                        {{ ucfirst($echeance->statut) }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <div class="d-flex align-items-center gap-1 text-muted" style="font-size:0.78rem;">
                                        <i class="bi bi-calendar3 bi-{{ $urgence }}"></i>
                                        <span class="text-{{ $urgence }} fw-semibold">
                                            {{ $echeance->date_prevue?->format('d/m/Y') ?? '—' }}
                                        </span>
                                    </div>
                                    <span class="fw-bold" style="font-size:0.88rem;color:#1F3864;">
                                        {{ number_format($echeance->montant_total, 0, ',', ' ') }}
                                        <span class="text-muted fw-normal" style="font-size:0.7rem;">FCFA</span>
                                    </span>
                                </div>
                                @if($jours <= 7 && $jours >= 0)
                                    <div class="mt-1">
                                        <span class="badge bg-{{ $urgence }}-subtle text-{{ $urgence }}" style="font-size:0.7rem;">
                                            <i class="bi bi-alarm me-1"></i>
                                            {{ $jours == 0 ? "Aujourd'hui" : "Dans {$jours} jour(s)" }}
                                        </span>
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

</div>

@endsection

{{-- ══════════════════════════════════════════
     STYLES
══════════════════════════════════════════ --}}
<style>
.kpi-card {
    border-left-width: 4px !important;
    border-left-style: solid !important;
    transition: transform 0.2s, box-shadow 0.2s;
}
.kpi-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 28px rgba(30,60,120,0.13) !important;
}
.kpi-icon { transition: transform 0.2s; }
.kpi-card:hover .kpi-icon { transform: scale(1.08); }
</style>

@section('scripts')
{{-- Chart.js CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

<script>
(function () {
    'use strict';

    // ——— Données injectées depuis le contrôleur ———
    const moisLabels  = @json($chart_mois['labels']);
    const moisData    = @json($chart_mois['data']);
    const statutLabels = @json($chart_statuts['labels']);
    const statutData   = @json($chart_statuts['data']);

    // ——— Palette de couleurs ———
    const COLORS = [
        '#3a7bd5', '#1a9c5b', '#c27c00', '#dc3545',
        '#6b2fd9', '#0a7bc4', '#b01a77', '#495057',
    ];

    // Defaults globaux Chart.js
    Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
    Chart.defaults.color       = '#6b7a99';

    // ══════════════════════════════════════════
    //  GRAPHIQUE 1 — Barres : Décaissements
    // ══════════════════════════════════════════
    const ctxBar = document.getElementById('chartDecaissements');
    if (ctxBar) {
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: moisLabels,
                datasets: [{
                    label: 'Montant décaissé (FCFA)',
                    data: moisData,
                    backgroundColor: moisData.map((_, i) =>
                        i === moisData.length - 1 ? '#3a7bd5' : 'rgba(58,123,213,0.55)'
                    ),
                    borderColor: '#3a7bd5',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label(ctx) {
                                return ' ' + ctx.parsed.y.toLocaleString('fr-FR') + ' FCFA';
                            },
                        },
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: {
                            callback(val) {
                                if (val >= 1_000_000) return (val / 1_000_000).toFixed(1) + 'M';
                                if (val >= 1_000)     return (val / 1_000).toFixed(0) + 'k';
                                return val;
                            },
                        },
                    },
                },
            },
        });
    }

    // ══════════════════════════════════════════
    //  GRAPHIQUE 2 — Doughnut : Statuts
    // ══════════════════════════════════════════
    const ctxDoughnut = document.getElementById('chartStatuts');
    if (ctxDoughnut && statutData.length > 0) {
        new Chart(ctxDoughnut, {
            type: 'doughnut',
            data: {
                labels: statutLabels,
                datasets: [{
                    data: statutData,
                    backgroundColor: COLORS.slice(0, statutData.length),
                    borderColor: '#fff',
                    borderWidth: 3,
                    hoverOffset: 10,
                }],
            },
            options: {
                responsive: true,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 14,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: { size: 11 },
                        },
                    },
                    tooltip: {
                        callbacks: {
                            label(ctx) {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const pct   = total > 0 ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
                                return ` ${ctx.label} : ${ctx.parsed} (${pct}%)`;
                            },
                        },
                    },
                },
            },
        });
    }
})();
</script>
@endsection
