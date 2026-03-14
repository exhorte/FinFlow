@extends('layouts.app')

@section('title', 'Membres')

@section('content')

{{-- En-tête --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-0" style="color:#1F3864;">
            <i class="bi bi-people-fill me-2 text-primary"></i>Membres
        </h1>
        <p class="text-muted small mb-0">Gestion des membres de la coopérative</p>
    </div>
    <a href="{{ route('membres.create') }}"
       class="btn btn-primary d-flex align-items-center gap-2 rounded-pill px-4">
        <i class="bi bi-person-plus-fill"></i> Nouveau membre
    </a>
</div>

{{-- Barre de recherche + filtre statut --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('membres.index') }}" id="form-search">
            <div class="row g-2 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control border-start-0 ps-0"
                               placeholder="Rechercher par nom, prénom, téléphone ou numéro…"
                               value="{{ request('search') }}"
                               autocomplete="off">
                        @if(request('search'))
                            <a href="{{ route('membres.index', request()->except('search','page')) }}"
                               class="btn btn-outline-secondary border-start-0">
                                <i class="bi bi-x"></i>
                            </a>
                        @endif
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="statut" class="form-select" onchange="this.form.submit()">
                        <option value="">— Tous les statuts —</option>
                        <option value="actif"    {{ request('statut') === 'actif'    ? 'selected' : '' }}>Actif</option>
                        <option value="suspendu" {{ request('statut') === 'suspendu' ? 'selected' : '' }}>Suspendu</option>
                        <option value="cloture"  {{ request('statut') === 'cloture'  ? 'selected' : '' }}>Clôturé</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Filtrer
                    </button>
                    @if(request()->hasAny(['search','statut']))
                        <a href="{{ route('membres.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Tableau des membres --}}
<div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">
    <div class="card-header bg-transparent border-0 px-4 pt-3 pb-2 d-flex align-items-center justify-content-between">
        <span class="text-muted small">
            <strong class="text-dark">{{ $membres->total() }}</strong> membre(s) trouvé(s)
        </span>
        <span class="text-muted small">
            Page {{ $membres->currentPage() }} / {{ $membres->lastPage() }}
        </span>
    </div>

    @if($membres->isEmpty())
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-people fs-1 opacity-25 d-block mb-3"></i>
            <p class="mb-0 fw-semibold">Aucun membre trouvé.</p>
            <p class="small">Modifiez vos critères de recherche ou
                <a href="{{ route('membres.create') }}">ajoutez un membre</a>.
            </p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:0.875rem;">
                <thead style="background:#f8faff;">
                    <tr>
                        <th class="fw-semibold ps-4 py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Membre</th>
                        <th class="fw-semibold py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Numéro</th>
                        <th class="fw-semibold py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Téléphone</th>
                        <th class="fw-semibold py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Statut</th>
                        <th class="fw-semibold py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Agent</th>
                        <th class="fw-semibold pe-4 py-3 text-end" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($membres as $membre)
                    <tr>
                        {{-- Photo + Nom --}}
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                @if($membre->photo)
                                    <img src="{{ Storage::url($membre->photo) }}"
                                         alt="{{ $membre->nom_complet }}"
                                         class="rounded-circle border border-2 border-white shadow-sm object-fit-cover"
                                         style="width:46px;height:46px;">
                                @else
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm flex-shrink-0"
                                         style="width:46px;height:46px;font-size:1rem;background:linear-gradient(135deg,#3a7bd5,#1F3864);">
                                        {{ strtoupper(substr($membre->prenom, 0, 1) . substr($membre->nom, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <a href="{{ route('membres.show', $membre) }}"
                                       class="fw-semibold text-decoration-none d-block"
                                       style="color:#1F3864;">
                                        {{ $membre->nom_complet }}
                                    </a>
                                    <span class="text-muted" style="font-size:0.75rem;">
                                        {{ $membre->genre === 'M' ? '♂ Homme' : '♀ Femme' }}
                                        @if($membre->date_naissance)
                                            &mdash; {{ $membre->date_naissance->age }} ans
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </td>

                        {{-- Numéro membre --}}
                        <td>
                            <span class="font-monospace badge bg-light text-secondary border px-2 py-1" style="font-size:0.78rem;">
                                {{ $membre->numero_membre }}
                            </span>
                        </td>

                        {{-- Téléphone --}}
                        <td>
                            <a href="tel:{{ $membre->telephone }}" class="text-decoration-none text-dark">
                                <i class="bi bi-telephone me-1 text-muted" style="font-size:0.75rem;"></i>
                                {{ $membre->telephone }}
                            </a>
                        </td>

                        {{-- Statut --}}
                        <td>
                            @php
                                $badge = match($membre->statut) {
                                    'actif'    => 'success',
                                    'suspendu' => 'warning',
                                    'cloture'  => 'secondary',
                                    default    => 'secondary',
                                };
                                $label = match($membre->statut) {
                                    'actif'    => 'Actif',
                                    'suspendu' => 'Suspendu',
                                    'cloture'  => 'Clôturé',
                                    default    => $membre->statut,
                                };
                            @endphp
                            <span class="badge bg-{{ $badge }}-subtle text-{{ $badge }} rounded-pill px-3 py-1 fw-semibold">
                                <i class="bi bi-circle-fill me-1" style="font-size:0.45rem;vertical-align:middle;"></i>
                                {{ $label }}
                            </span>
                        </td>

                        {{-- Agent --}}
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0"
                                     style="width:24px;height:24px;font-size:0.65rem;background:#6b7a99;">
                                    {{ strtoupper(substr($membre->agent->name ?? 'A', 0, 1)) }}
                                </div>
                                <span class="text-muted" style="font-size:0.82rem;">
                                    {{ $membre->agent->name ?? '—' }}
                                </span>
                            </div>
                        </td>

                        {{-- Actions --}}
                        <td class="pe-4 text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('membres.show', $membre) }}"
                                   class="btn btn-sm btn-outline-primary rounded-circle"
                                   title="Voir" style="width:32px;height:32px;padding:0;line-height:32px;text-align:center;">
                                    <i class="bi bi-eye" style="font-size:0.8rem;"></i>
                                </a>
                                <a href="{{ route('membres.edit', $membre) }}"
                                   class="btn btn-sm btn-outline-warning rounded-circle"
                                   title="Modifier" style="width:32px;height:32px;padding:0;line-height:32px;text-align:center;">
                                    <i class="bi bi-pencil" style="font-size:0.8rem;"></i>
                                </a>
                                <form method="POST" action="{{ route('membres.destroy', $membre) }}"
                                      onsubmit="return confirm('Supprimer ce membre ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger rounded-circle"
                                            title="Supprimer" style="width:32px;height:32px;padding:0;line-height:30px;text-align:center;">
                                        <i class="bi bi-trash" style="font-size:0.8rem;"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($membres->hasPages())
            <div class="card-footer bg-transparent border-0 px-4 py-3">
                {{ $membres->links('pagination::bootstrap-5') }}
            </div>
        @endif
    @endif
</div>

@endsection
