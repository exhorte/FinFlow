@extends('layouts.app')

@section('title', 'Reçu de Paiement — ' . $remboursement->reference)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <a href="{{ route('remboursements.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Retour à la liste
            </a>
            <button onclick="window.print()" class="btn btn-primary rounded-pill px-4">
                <i class="bi bi-printer me-1"></i> Imprimer le reçu
            </button>
        </div>

        <div class="card border-0 shadow receipt-card" style="border-radius:20px; overflow:hidden;">
            <div class="card-header bg-success text-white py-4 text-center">
                <div class="mb-2"><i class="bi bi-check-circle-fill fs-1"></i></div>
                <h2 class="h5 fw-bold mb-1">REÇU DE PAIEMENT</h2>
                <div class="font-monospace small">{{ $remboursement->reference }}</div>
            </div>
            
            <div class="card-body p-5">
                <div class="text-center mb-5">
                    <div class="display-5 fw-bold text-success">{{ number_format($remboursement->montant_paye, 0, ',', ' ') }} FCFA</div>
                    <div class="text-muted small">Payé le {{ $remboursement->date_paiement->format('d/m/Y') }}</div>
                </div>

                <div class="row g-4 mb-5">
                    <div class="col-6">
                        <div class="text-muted small mb-1">MEMBRE</div>
                        <div class="fw-bold fs-6">{{ $remboursement->pret->membre->nom_complet }}</div>
                        <div class="text-muted small font-monospace">{{ $remboursement->pret->membre->numero_membre }}</div>
                    </div>
                    <div class="col-6 text-end">
                        <div class="text-muted small mb-1">PRÊT</div>
                        <div class="fw-bold fs-6">{{ $remboursement->pret->reference }}</div>
                        <div class="text-muted small">{{ $remboursement->pret->produit->nom }}</div>
                    </div>
                </div>

                <div class="border-top border-bottom py-3 mb-5">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Mode de paiement</span>
                        <span class="fw-bold">{{ \App\Models\Remboursement::MODES_PAIEMENT[$remboursement->mode_paiement] ?? $remboursement->mode_paiement }}</span>
                    </div>
                    @if($remboursement->reference_ext)
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Réf. Externe</span>
                        <span class="fw-bold">{{ $remboursement->reference_ext }}</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Caissier / Agent</span>
                        <span class="fw-bold">{{ $remboursement->agent->name }}</span>
                    </div>
                </div>

                @if($remboursement->commentaire)
                <div class="mb-5">
                    <div class="text-muted small mb-1">COMMENTAIRE</div>
                    <div class="bg-light p-3 small italic" style="border-radius:8px;">
                        "{{ $remboursement->commentaire }}"
                    </div>
                </div>
                @endif

                <div class="text-center no-print">
                    <a href="{{ route('prets.show', $remboursement->pret_id) }}" class="btn btn-link link-primary text-decoration-none small">
                        <i class="bi bi-info-circle me-1"></i> Voir les détails du prêt
                    </a>
                </div>
            </div>
            
            <div class="card-footer bg-light border-0 py-3 text-center text-muted small">
                © {{ date('Y') }} FinFlow — Système de Microfinance
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print { display: none !important; }
    body { background: white !important; padding: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #eee !important; }
    .receipt-card { width: 100% !important; border: none !important; }
}
</style>
@endsection
