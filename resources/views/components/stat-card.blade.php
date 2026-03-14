@props(['titre', 'valeur', 'icone', 'couleur', 'sous_titre' => null])

<div class="card border-0 shadow-sm h-100 overflow-hidden" style="border-radius:15px; border-left: 5px solid {{ $couleur == 'primary' ? '#0d6efd' : ($couleur == 'success' ? '#198754' : ($couleur == 'danger' ? '#dc3545' : ($couleur == 'warning' ? '#ffc107' : '#6c757d'))) }} !important;">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center bg-{{ $couleur }}-subtle text-{{ $couleur }}" style="width:45px; height:45px;">
                <i class="bi bi-{{ $icone }} fs-4"></i>
            </div>
            <div class="text-end">
                <h6 class="text-muted small text-uppercase fw-bold mb-0">{{ $titre }}</h6>
            </div>
        </div>
        <div class="d-flex align-items-baseline gap-2">
            <h3 class="fw-bold mb-0">{{ $valeur }}</h3>
        </div>
        @if($sous_titre)
            <p class="text-muted small mt-2 mb-0">
                <i class="bi bi-info-circle me-1"></i>{{ $sous_titre }}
            </p>
        @endif
    </div>
</div>
