@extends('layouts.app')

@section('title', 'Historique des Remboursements')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0" style="color:#1F3864;">
            <i class="bi bi-clock-history me-2 text-success"></i>Historique des Remboursements
        </h1>
        <p class="text-muted small mb-0">Suivi chronologique de tous les paiements reçus</p>
    </div>
    <a href="{{ route('remboursements.create') }}" class="btn btn-success rounded-pill px-4">
        <i class="bi bi-plus-circle me-1"></i> Nouveau paiement
    </a>
</div>

{{-- Filtres --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('remboursements.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Recherche</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Réf, Nom membre, Numéro..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Mode de paiement</label>
                <select name="mode" class="form-select form-select-sm">
                    <option value="">Tous les modes</option>
                    @foreach(\App\Models\Remboursement::MODES_PAIEMENT as $key => $label)
                        <option value="{{ $key }}" {{ request('mode') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Filtrer</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('remboursements.index') }}" class="btn btn-outline-secondary btn-sm w-100">Réinitialiser</a>
            </div>
        </form>
    </div>
</div>

{{-- Tableau --}}
<div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Référence</th>
                    <th>Date</th>
                    <th>Membre / Prêt</th>
                    <th>Montant</th>
                    <th>Mode</th>
                    <th>Agent</th>
                    <th class="pe-4 text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($remboursements as $remb)
                <tr>
                    <td class="ps-4">
                        <span class="fw-bold text-success font-monospace small">{{ $remb->reference }}</span>
                    </td>
                    <td class="small">{{ $remb->date_paiement->format('d/m/Y') }}</td>
                    <td>
                        <div class="fw-bold">{{ $remb->pret->membre->nom_complet }}</div>
                        <div class="text-muted font-monospace" style="font-size:0.7rem;">{{ $remb->pret->reference }}</div>
                    </td>
                    <td>
                        <div class="fw-bold text-primary">{{ number_format($remb->montant_paye, 0, ',', ' ') }} FCFA</div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border rounded-pill fw-normal">
                            {{ \App\Models\Remboursement::MODES_PAIEMENT[$remb->mode_paiement] ?? $remb->mode_paiement }}
                        </span>
                    </td>
                    <td class="small text-muted">{{ $remb->agent->name }}</td>
                    <td class="pe-4 text-end">
                        <a href="{{ route('remboursements.show', $remb->id) }}" class="btn btn-sm btn-outline-primary rounded-circle" title="Voir le reçu">
                            <i class="bi bi-receipt"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">Aucun remboursement trouvé.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($remboursements->hasPages())
    <div class="card-footer bg-white border-0 px-4 py-3">
        {{ $remboursements->links() }}
    </div>
    @endif
</div>
@endsection
