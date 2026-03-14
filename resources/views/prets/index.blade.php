@extends('layouts.app')

@section('title', 'Prêts')

@section('content')

{{-- En-tête --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-0" style="color:#1F3864;">
            <i class="bi bi-cash-coin me-2 text-primary"></i>Gestion des Prêts
        </h1>
        <p class="text-muted small mb-0">Suivi de toutes les demandes et prêts en cours</p>
    </div>
    <a href="{{ route('prets.create') }}" class="btn btn-primary rounded-pill px-4 d-flex align-items-center gap-2">
        <i class="bi bi-plus-circle-fill"></i> Nouvelle demande
    </a>
</div>

{{-- ── Statistiques rapides ─────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 text-center py-3" style="border-radius:12px;">
            <div class="fw-bold fs-3" style="color:#1F3864;">{{ number_format($stats['total']) }}</div>
            <div class="text-muted small">Total prêts</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 text-center py-3" style="border-radius:12px;">
            <div class="fw-bold fs-5" style="color:#0a7bc4;">
                {{ number_format($stats['portefeuille'], 0, ',', ' ') }}
                <span style="font-size:0.7rem;color:#6b7a99;">FCFA</span>
            </div>
            <div class="text-muted small">Portefeuille actif</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 text-center py-3" style="border-radius:12px;border-left:4px solid #ffc107 !important;">
            <div class="fw-bold fs-3 text-warning">{{ number_format($stats['en_attente']) }}</div>
            <div class="text-muted small">En attente</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 text-center py-3" style="border-radius:12px;border-left:4px solid #dc3545 !important;">
            <div class="fw-bold fs-3 text-danger">{{ number_format($stats['en_retard']) }}</div>
            <div class="text-muted small">En retard</div>
        </div>
    </div>
</div>

{{-- ── Filtres ──────────────────────────────────────────────────────────── --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('prets.index') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1">Recherche membre</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Nom, prénom, numéro…"
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Statut</label>
                    <select name="statut" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        @foreach(\App\Models\Pret::STATUTS as $key => $label)
                            <option value="{{ $key }}" {{ request('statut') === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Du</label>
                    <input type="date" name="date_debut" class="form-control form-control-sm"
                           value="{{ request('date_debut') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Au</label>
                    <input type="date" name="date_fin" class="form-control form-control-sm"
                           value="{{ request('date_fin') }}">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Filtrer
                    </button>
                    @if(request()->hasAny(['search','statut','date_debut','date_fin']))
                        <a href="{{ route('prets.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ── Tableau des prêts ────────────────────────────────────────────────── --}}
<div class="card border-0 shadow-sm" style="border-radius:14px;overflow:hidden;">
    <div class="card-header bg-transparent border-0 px-4 pt-3 pb-2 d-flex justify-content-between align-items-center">
        <span class="text-muted small">
            <strong class="text-dark">{{ $prets->total() }}</strong> prêt(s) trouvé(s)
        </span>
        <span class="text-muted small">Page {{ $prets->currentPage() }}/{{ $prets->lastPage() }}</span>
    </div>

    @if($prets->isEmpty())
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-cash-coin fs-1 opacity-25 d-block mb-2"></i>
            Aucun prêt trouvé.
        </div>
    @else
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size:0.85rem;">
            <thead style="background:#f8faff;">
                <tr>
                    <th class="fw-semibold ps-4 py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Référence</th>
                    <th class="fw-semibold py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Membre</th>
                    <th class="fw-semibold py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Produit</th>
                    <th class="fw-semibold py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Montant</th>
                    <th class="fw-semibold py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Durée</th>
                    <th class="fw-semibold py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Statut</th>
                    <th class="fw-semibold py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;min-width:130px;">Progression</th>
                    <th class="fw-semibold pe-4 py-3 text-end" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prets as $pret)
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
                    $progression = (int) $pret->progression;
                    $progressColor = $progression >= 75 ? 'success' : ($progression >= 40 ? 'primary' : 'warning');
                @endphp
                <tr>
                    <td class="ps-4">
                        <a href="{{ route('prets.show', $pret) }}"
                           class="fw-semibold font-monospace text-primary text-decoration-none">
                            {{ $pret->reference }}
                        </a>
                        <div class="text-muted" style="font-size:0.72rem;">
                            {{ $pret->date_demande?->format('d/m/Y') }}
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('membres.show', $pret->membre_id) }}" class="text-decoration-none text-dark">
                            <div class="fw-semibold">{{ $pret->membre?->nom_complet }}</div>
                            <div class="text-muted font-monospace" style="font-size:0.72rem;">
                                {{ $pret->membre?->numero_membre }}
                            </div>
                        </a>
                    </td>
                    <td class="text-muted">{{ $pret->produit?->nom }}</td>
                    <td>
                        <div class="fw-semibold" style="color:#1F3864;">
                            {{ number_format($pret->montant_approuve ?? $pret->montant_demande, 0, ',', ' ') }}
                        </div>
                        <div class="text-muted" style="font-size:0.72rem;">FCFA</div>
                    </td>
                    <td class="text-muted">{{ $pret->duree_mois }} mois</td>
                    <td>
                        <span class="badge bg-{{ $badgeClass }}-subtle text-{{ $badgeClass }} rounded-pill px-2 py-1">
                            {{ \App\Models\Pret::STATUTS[$pret->statut] ?? $pret->statut }}
                        </span>
                    </td>
                    <td>
                        @if(in_array($pret->statut, ['en_cours','en_retard','solde','decaisse']))
                            <div class="progress" style="height:6px;border-radius:4px;">
                                <div class="progress-bar bg-{{ $progressColor }}"
                                     style="width:{{ $progression }}%;"
                                     title="{{ $progression }}%"></div>
                            </div>
                            <div class="text-muted" style="font-size:0.7rem;margin-top:2px;">{{ $progression }}%</div>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="pe-4 text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('prets.show', $pret) }}"
                               class="btn btn-sm btn-outline-primary rounded-circle"
                               title="Voir" style="width:30px;height:30px;padding:0;line-height:28px;text-align:center;">
                                <i class="bi bi-eye" style="font-size:0.75rem;"></i>
                            </a>
                            @if(in_array($pret->statut,['en_attente','rejete','annule']))
                            <form method="POST" action="{{ route('prets.destroy',$pret) }}"
                                  onsubmit="return confirm('Supprimer ce prêt ?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger rounded-circle"
                                        title="Supprimer" style="width:30px;height:30px;padding:0;line-height:28px;text-align:center;">
                                    <i class="bi bi-trash" style="font-size:0.75rem;"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($prets->hasPages())
        <div class="card-footer bg-transparent border-0 px-4 py-3">
            {{ $prets->links('pagination::bootstrap-5') }}
        </div>
    @endif
    @endif
</div>

@endsection
