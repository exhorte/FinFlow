@extends('layouts.app')

@section('title', 'Prêt — '.$pret->reference)

@section('content')

{{-- ── En-tête avec actions contextuelles ──────────────────────────────── --}}
<div class="d-flex align-items-start gap-3 mb-4 flex-wrap">
    <a href="{{ route('prets.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle flex-shrink-0"
       style="width:36px;height:36px;line-height:22px;text-align:center;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div class="flex-grow-1">
        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
            <h1 class="h4 fw-bold mb-0 font-monospace" style="color:#1F3864;">{{ $pret->reference }}</h1>
            @php
                $badgeClass = match($pret->statut) {
                    'en_attente','annule'       => 'secondary',
                    'en_instruction','approuve' => 'info',
                    'decaisse','en_cours'       => 'primary',
                    'en_retard'                 => 'danger',
                    'solde'                     => 'success',
                    'rejete'                    => 'secondary',
                    default                     => 'secondary',
                };
            @endphp
            <span class="badge bg-{{ $badgeClass }} fs-6 rounded-pill px-3">
                {{ \App\Models\Pret::STATUTS[$pret->statut] ?? $pret->statut }}
            </span>
        </div>
        <p class="text-muted small mb-0">
            Demandé le {{ $pret->date_demande?->format('d/m/Y') }}
            par <strong>{{ $pret->agent?->name ?? '—' }}</strong>
        </p>
    </div>

    {{-- Boutons contextuels selon le statut --}}
    <div class="d-flex gap-2 flex-wrap">
        @if($pret->statut === 'en_attente')
            <form method="POST" action="{{ route('prets.update', $pret) }}">
                @csrf @method('PUT')
                <input type="hidden" name="_action" value="instruction">
                <button type="submit" class="btn btn-info d-flex align-items-center gap-1">
                    <i class="bi bi-clipboard-check"></i> Mettre en instruction
                </button>
            </form>
        @endif

        @if(in_array($pret->statut, ['en_instruction']))
            @can('admin')
            <button class="btn btn-success d-flex align-items-center gap-1"
                    data-bs-toggle="modal" data-bs-target="#modalApprouver">
                <i class="bi bi-check-circle"></i> Approuver
            </button>
            <button class="btn btn-outline-danger d-flex align-items-center gap-1"
                    data-bs-toggle="modal" data-bs-target="#modalRejeter">
                <i class="bi bi-x-circle"></i> Rejeter
            </button>
            @endcan
        @endif

        @if($pret->statut === 'en_attente')
            @can('admin')
            <button class="btn btn-success d-flex align-items-center gap-1"
                    data-bs-toggle="modal" data-bs-target="#modalApprouver">
                <i class="bi bi-check-circle"></i> Approuver
            </button>
            <button class="btn btn-outline-danger d-flex align-items-center gap-1"
                    data-bs-toggle="modal" data-bs-target="#modalRejeter">
                <i class="bi bi-x-circle"></i> Rejeter
            </button>
            @endcan
        @endif

        @if($pret->statut === 'approuve')
            @can('admin')
            <button class="btn btn-primary d-flex align-items-center gap-1"
                    data-bs-toggle="modal" data-bs-target="#modalDecaisser">
                <i class="bi bi-cash-coin"></i> Décaisser
            </button>
            @endcan
        @endif
    </div>
</div>

{{-- ── Cartes header ────────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;border-left:4px solid #3a7bd5 !important;">
            <div class="card-body p-4">
                <div class="text-muted small mb-1">Membre</div>
                <a href="{{ route('membres.show', $pret->membre_id) }}" class="text-decoration-none">
                    <div class="fw-bold fs-5" style="color:#1F3864;">{{ $pret->membre?->nom_complet }}</div>
                </a>
                <div class="font-monospace text-muted" style="font-size:0.78rem;">
                    {{ $pret->membre?->numero_membre }}
                </div>
                <div class="text-muted mt-1" style="font-size:0.8rem;">
                    <i class="bi bi-telephone me-1"></i>{{ $pret->membre?->telephone }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;border-left:4px solid #1a9c5b !important;">
            <div class="card-body p-4">
                <div class="text-muted small mb-1">Produit — Montant</div>
                <div class="fw-bold fs-5" style="color:#1F3864;">
                    {{ number_format($pret->montant_approuve ?? $pret->montant_demande, 0, ',', ' ') }}
                    <span class="fs-6 text-muted">FCFA</span>
                </div>
                <div class="text-muted" style="font-size:0.8rem;">
                    {{ $pret->produit?->nom }} · {{ $pret->taux_interet }}% / an
                </div>
                <div class="text-muted" style="font-size:0.8rem;">
                    {{ $pret->duree_mois }} mois
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;border-left:4px solid #c27c00 !important;">
            <div class="card-body p-4">
                <div class="text-muted small mb-1">Dates clés</div>
                <dl class="row mb-0" style="font-size:0.82rem;">
                    <dt class="col-6 fw-normal text-muted">Demande</dt>
                    <dd class="col-6 mb-1">{{ $pret->date_demande?->format('d/m/Y') ?? '—' }}</dd>
                    <dt class="col-6 fw-normal text-muted">Approbation</dt>
                    <dd class="col-6 mb-1">{{ $pret->date_approbation?->format('d/m/Y') ?? '—' }}</dd>
                    <dt class="col-6 fw-normal text-muted">Décaissement</dt>
                    <dd class="col-6 mb-1">{{ $pret->date_decaissement?->format('d/m/Y') ?? '—' }}</dd>
                    <dt class="col-6 fw-normal text-muted">Échéance finale</dt>
                    <dd class="col-6 mb-0">{{ $pret->date_echeance_finale?->format('d/m/Y') ?? '—' }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>

{{-- Progression globale --}}
@if(in_array($pret->statut, ['en_cours','en_retard','solde','decaisse']))
<div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
    <div class="card-body px-4 py-3">
        <div class="d-flex justify-content-between mb-1" style="font-size:0.85rem;">
            <span class="text-muted">Remboursement global</span>
            <span class="fw-semibold" style="color:#1F3864;">{{ $pret->progression }}%</span>
        </div>
        <div class="progress" style="height:10px;border-radius:6px;">
            @php $prog = (int)$pret->progression; @endphp
            <div class="progress-bar {{ $pret->statut === 'en_retard' ? 'bg-danger' : 'bg-success' }}"
                 style="width:{{ $prog }}%;border-radius:6px;"></div>
        </div>
        <div class="d-flex justify-content-between mt-1" style="font-size:0.75rem;color:#6b7a99;">
            <span>{{ number_format($pret->remboursements->sum('montant_paye'), 0, ',', ' ') }} FCFA payé</span>
            <span>Restant : {{ number_format($pret->montant_restant, 0, ',', ' ') }} FCFA</span>
        </div>
    </div>
</div>
@endif

{{-- Motif rejet --}}
@if($pret->statut === 'rejete' && $pret->motif_rejet)
<div class="alert alert-danger d-flex gap-2 mb-4" style="border-radius:12px;">
    <i class="bi bi-x-circle-fill flex-shrink-0 mt-1"></i>
    <div>
        <div class="fw-semibold">Motif de rejet</div>
        <div>{{ $pret->motif_rejet }}</div>
    </div>
</div>
@endif

{{-- ── Tableau échéancier ────────────────────────────────────────────────── --}}
@if($pret->echeances->isNotEmpty())
<div class="card border-0 shadow-sm mb-4" style="border-radius:14px;overflow:hidden;">
    <div class="card-header bg-transparent border-0 px-4 pt-3 pb-2 d-flex align-items-center justify-content-between">
        <h6 class="fw-bold mb-0" style="color:#1F3864;">
            <i class="bi bi-table me-2 text-primary"></i>Échéancier de remboursement
        </h6>
        <span class="badge bg-primary-subtle text-primary rounded-pill">
            {{ $pret->echeances->count() }} échéance(s)
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size:0.82rem;">
            <thead style="background:#f8faff;">
                <tr>
                    <th class="fw-semibold ps-4 py-2" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">N°</th>
                    <th class="fw-semibold py-2" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Date prévue</th>
                    <th class="fw-semibold py-2" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Capital</th>
                    <th class="fw-semibold py-2" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Intérêts</th>
                    <th class="fw-semibold py-2" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Pénalité</th>
                    <th class="fw-semibold py-2" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Total</th>
                    <th class="fw-semibold py-2" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Payé</th>
                    <th class="fw-semibold pe-4 py-2" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pret->echeances->sortBy('numero_echeance') as $ech)
                @php
                    $echBadge = match($ech->statut) {
                        'paye'      => 'success',
                        'partiel'   => 'warning',
                        'en_retard' => 'danger',
                        default     => 'secondary',
                    };
                    $rowBg = match($ech->statut) {
                        'en_retard' => 'rgba(220,53,69,0.04)',
                        'paye'      => 'rgba(25,135,84,0.04)',
                        default     => 'transparent',
                    };
                @endphp
                <tr style="background:{{ $rowBg }};">
                    <td class="ps-4 fw-semibold" style="color:#1F3864;">{{ $ech->numero_echeance }}</td>
                    <td class="{{ $ech->statut === 'en_retard' ? 'text-danger fw-semibold' : '' }}">
                        {{ $ech->date_prevue?->format('d/m/Y') }}
                    </td>
                    <td>{{ number_format($ech->capital_du, 0, ',', ' ') }}</td>
                    <td class="text-danger">{{ number_format($ech->interet_du, 0, ',', ' ') }}</td>
                    <td class="{{ $ech->penalite > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">
                        {{ $ech->penalite > 0 ? number_format($ech->penalite, 0, ',', ' ') : '—' }}
                    </td>
                    <td class="fw-semibold" style="color:#1F3864;">
                        {{ number_format($ech->montant_total, 0, ',', ' ') }}
                    </td>
                    <td class="{{ $ech->montant_paye > 0 ? 'text-success fw-semibold' : 'text-muted' }}">
                        {{ $ech->montant_paye > 0 ? number_format($ech->montant_paye, 0, ',', ' ') : '—' }}
                    </td>
                    <td class="pe-4">
                        <span class="badge bg-{{ $echBadge }}-subtle text-{{ $echBadge }} rounded-pill px-2">
                            {{ ucfirst(str_replace('_', ' ', $ech->statut)) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- ── Historique des remboursements ────────────────────────────────────── --}}
@if($pret->remboursements->isNotEmpty())
<div class="card border-0 shadow-sm" style="border-radius:14px;overflow:hidden;">
    <div class="card-header bg-transparent border-0 px-4 pt-3 pb-2">
        <h6 class="fw-bold mb-0" style="color:#1F3864;">
            <i class="bi bi-arrow-repeat me-2 text-success"></i>Historique des remboursements
        </h6>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0" style="font-size:0.82rem;">
            <thead style="background:#f8faff;">
                <tr>
                    <th class="fw-semibold ps-4 py-2" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Référence</th>
                    <th class="fw-semibold py-2" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Date paiement</th>
                    <th class="fw-semibold py-2" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Montant payé</th>
                    <th class="fw-semibold py-2" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Mode</th>
                    <th class="fw-semibold pe-4 py-2" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Agent</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pret->remboursements->sortByDesc('date_paiement') as $rmb)
                <tr>
                    <td class="ps-4 font-monospace text-primary">{{ $rmb->reference }}</td>
                    <td>{{ $rmb->date_paiement?->format('d/m/Y H:i') }}</td>
                    <td class="fw-bold text-success">
                        {{ number_format($rmb->montant_paye, 0, ',', ' ') }} FCFA
                    </td>
                    <td class="text-muted">
                        {{ \App\Models\Remboursement::MODES_PAIEMENT[$rmb->mode_paiement] ?? $rmb->mode_paiement }}
                    </td>
                    <td class="pe-4 text-muted">{{ $rmb->agent?->name ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- ════════════════════════════════════════════════════════════════
     MODALS Bootstrap
════════════════════════════════════════════════════════════════ --}}

{{-- Modal : Approuver --}}
<div class="modal fade" id="modalApprouver" tabindex="-1" aria-labelledby="modalApprouverLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius:16px;">
            <form method="POST" action="{{ route('prets.approuver', $pret) }}">
                @csrf @method('PATCH')
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="modalApprouverLabel" style="color:#1F3864;">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>Approuver le prêt
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4">
                    <p class="text-muted">
                        Montant demandé : <strong>{{ number_format($pret->montant_demande, 0, ',', ' ') }} FCFA</strong>
                    </p>
                    <div class="mb-3">
                        <label for="montant_approuve" class="form-label fw-semibold">
                            Montant approuvé (FCFA) <span class="text-danger">*</span>
                        </label>
                        <input type="number" id="montant_approuve" name="montant_approuve"
                               class="form-control @error('montant_approuve') is-invalid @enderror"
                               value="{{ old('montant_approuve', $pret->montant_demande) }}"
                               min="{{ $pret->produit?->montant_min }}"
                               max="{{ $pret->produit?->montant_max }}"
                               step="1000" required>
                        <div class="form-text text-muted">
                            Fourchette : {{ number_format($pret->produit?->montant_min ?? 0, 0, ',', ' ') }}
                            — {{ number_format($pret->produit?->montant_max ?? 0, 0, ',', ' ') }} FCFA
                        </div>
                        @error('montant_approuve') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle me-1"></i> Confirmer l'approbation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal : Rejeter --}}
<div class="modal fade" id="modalRejeter" tabindex="-1" aria-labelledby="modalRejeterLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius:16px;">
            <form method="POST" action="{{ route('prets.rejeter', $pret) }}">
                @csrf @method('PATCH')
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger" id="modalRejeterLabel">
                        <i class="bi bi-x-circle-fill me-2"></i>Rejeter le prêt
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="mb-3">
                        <label for="motif_rejet" class="form-label fw-semibold">
                            Motif de rejet <span class="text-danger">*</span>
                        </label>
                        <textarea id="motif_rejet" name="motif_rejet" rows="4"
                                  class="form-control @error('motif_rejet') is-invalid @enderror"
                                  placeholder="Expliquez la raison du rejet…" required>{{ old('motif_rejet') }}</textarea>
                        @error('motif_rejet') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-x-circle me-1"></i> Confirmer le rejet
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal : Décaisser --}}
<div class="modal fade" id="modalDecaisser" tabindex="-1" aria-labelledby="modalDecaisserLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius:16px;">
            <form method="POST" action="{{ route('prets.decaisser', $pret) }}">
                @csrf @method('PATCH')
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="modalDecaisserLabel" style="color:#1F3864;">
                        <i class="bi bi-cash-coin text-primary me-2"></i>Décaisser le prêt
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="alert alert-info border-0 mb-3 py-2" style="background:#e8f0fe;border-radius:10px;">
                        <i class="bi bi-info-circle me-1"></i>
                        Cette action générera automatiquement l'échéancier de remboursement.
                    </div>
                    <div class="mb-3">
                        <label for="date_decaissement" class="form-label fw-semibold">
                            Date de décaissement <span class="text-danger">*</span>
                        </label>
                        <input type="date" id="date_decaissement" name="date_decaissement"
                               class="form-control @error('date_decaissement') is-invalid @enderror"
                               value="{{ old('date_decaissement', now()->toDateString()) }}"
                               min="{{ $pret->date_approbation?->toDateString() }}"
                               required>
                        @error('date_decaissement') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <p class="text-muted small mb-0">
                        Montant approuvé : <strong>{{ number_format($pret->montant_approuve, 0, ',', ' ') }} FCFA</strong>
                        sur <strong>{{ $pret->duree_mois }} mois</strong>
                    </p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-cash-coin me-1"></i> Confirmer le décaissement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Ouvrir automatiquement le modal si erreurs de validation --}}
@if($errors->has('montant_approuve'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('modalApprouver')).show();
    });
</script>
@endif
@if($errors->has('motif_rejet'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('modalRejeter')).show();
    });
</script>
@endif
@if($errors->has('date_decaissement'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('modalDecaisser')).show();
    });
</script>
@endif

@endsection
