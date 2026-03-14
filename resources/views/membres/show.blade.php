@extends('layouts.app')

@section('title', 'Membre — '.$membre->nom_complet)

@section('content')

{{-- En-tête avec photo + infos clés --}}
<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
    <a href="{{ route('membres.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle"
       style="width:36px;height:36px;line-height:22px;text-align:center;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div class="flex-grow-1">
        <h1 class="h4 fw-bold mb-0" style="color:#1F3864;">
            <i class="bi bi-person-badge me-2 text-primary"></i>Fiche Membre
        </h1>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('membres.edit', $membre) }}" class="btn btn-warning btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-pencil"></i> Modifier
        </a>
        <form method="POST" action="{{ route('membres.destroy', $membre) }}"
              onsubmit="return confirm('Supprimer ce membre définitivement ?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-trash"></i> Supprimer
            </button>
        </form>
    </div>
</div>

{{-- Header carte membre --}}
<div class="card border-0 shadow-sm mb-4"
     style="border-radius:18px;background:linear-gradient(135deg,#1F3864,#3a7bd5);color:#fff;overflow:hidden;">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-4 flex-wrap">
            {{-- Photo --}}
            @if($membre->photo)
                <img src="{{ Storage::url($membre->photo) }}"
                     alt="{{ $membre->nom_complet }}"
                     class="rounded-circle border border-3 border-white shadow object-fit-cover flex-shrink-0"
                     style="width:90px;height:90px;">
            @else
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0 shadow"
                     style="width:90px;height:90px;font-size:2rem;background:rgba(255,255,255,0.2);border:3px solid rgba(255,255,255,0.4);">
                    {{ strtoupper(substr($membre->prenom,0,1).substr($membre->nom,0,1)) }}
                </div>
            @endif

            {{-- Infos principales --}}
            <div class="flex-grow-1">
                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                    <h2 class="h4 fw-bold mb-0 text-white">{{ $membre->nom_complet }}</h2>
                    @php
                        $statBg = match($membre->statut) {
                            'actif'    => 'success',
                            'suspendu' => 'warning',
                            default    => 'secondary',
                        };
                        $statLabel = match($membre->statut) {
                            'actif'    => 'Actif',
                            'suspendu' => 'Suspendu',
                            'cloture'  => 'Clôturé',
                            default    => $membre->statut,
                        };
                    @endphp
                    <span class="badge bg-{{ $statBg }} px-3 py-1 rounded-pill">{{ $statLabel }}</span>
                </div>
                <div class="small opacity-75">
                    <span class="font-monospace bg-white bg-opacity-10 rounded px-2 py-1 me-2">{{ $membre->numero_membre }}</span>
                    {{ $membre->genre === 'M' ? '♂ Homme' : '♀ Femme' }}
                    @if($membre->date_naissance) &mdash; {{ $membre->date_naissance->age }} ans @endif
                </div>
            </div>

            {{-- Stats rapides --}}
            <div class="d-flex gap-4 flex-wrap text-center">
                <div>
                    <div class="fw-bold fs-4 text-white">{{ $stats['total_prets'] }}</div>
                    <div class="small opacity-75">Total prêts</div>
                </div>
                <div>
                    <div class="fw-bold fs-4 text-white">{{ $stats['prets_actifs'] }}</div>
                    <div class="small opacity-75">Actifs</div>
                </div>
                <div>
                    <div class="fw-bold fs-4 text-white">{{ $stats['prets_soldes'] }}</div>
                    <div class="small opacity-75">Soldés</div>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:0.95rem;">
                        {{ number_format($stats['encours_total'], 0, ',', ' ') }}
                    </div>
                    <div class="small opacity-75">FCFA en cours</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Onglets --}}
<ul class="nav nav-tabs mb-4 border-0" id="membreTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-semibold" id="info-tab"
                data-bs-toggle="tab" data-bs-target="#tab-info"
                type="button" role="tab">
            <i class="bi bi-person-lines-fill me-1"></i> Informations
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-semibold" id="prets-tab"
                data-bs-toggle="tab" data-bs-target="#tab-prets"
                type="button" role="tab">
            <i class="bi bi-cash-coin me-1"></i> Prêts
            @if($stats['total_prets'] > 0)
                <span class="badge bg-primary-subtle text-primary rounded-pill ms-1">{{ $stats['total_prets'] }}</span>
            @endif
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-semibold" id="agent-tab"
                data-bs-toggle="tab" data-bs-target="#tab-agent"
                type="button" role="tab">
            <i class="bi bi-person-gear me-1"></i> Agent
        </button>
    </li>
</ul>

<div class="tab-content" id="membreTabsContent">

    {{-- ═══ Onglet Informations ═══ --}}
    <div class="tab-pane fade show active" id="tab-info" role="tabpanel">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
                    <div class="card-header bg-transparent border-0 pt-3 pb-0 px-4">
                        <h6 class="fw-bold" style="color:#1F3864;">
                            <i class="bi bi-person-vcard me-2 text-primary"></i>Identité
                        </h6>
                    </div>
                    <div class="card-body px-4">
                        @php
                            $rows = [
                                ['Nom',           $membre->nom],
                                ['Prénom',        $membre->prenom],
                                ['Genre',         $membre->genre === 'M' ? '♂ Homme' : '♀ Femme'],
                                ['Date naissance',$membre->date_naissance?->format('d/m/Y') ?? '—'],
                                ['Pièce identité',$membre->piece_identite ?? '—'],
                            ];
                        @endphp
                        <dl class="row mb-0">
                            @foreach($rows as [$label, $val])
                                <dt class="col-5 text-muted fw-normal small py-2 border-bottom">{{ $label }}</dt>
                                <dd class="col-7 fw-semibold py-2 border-bottom mb-0" style="color:#1F3864;">{{ $val }}</dd>
                            @endforeach
                        </dl>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
                    <div class="card-header bg-transparent border-0 pt-3 pb-0 px-4">
                        <h6 class="fw-bold" style="color:#1F3864;">
                            <i class="bi bi-telephone me-2 text-success"></i>Contact
                        </h6>
                    </div>
                    <div class="card-body px-4">
                        <dl class="row mb-0">
                            <dt class="col-5 text-muted fw-normal small py-2 border-bottom">Téléphone</dt>
                            <dd class="col-7 fw-semibold py-2 border-bottom mb-0">
                                <a href="tel:{{ $membre->telephone }}" class="text-decoration-none" style="color:#1F3864;">
                                    {{ $membre->telephone }}
                                </a>
                            </dd>
                            <dt class="col-5 text-muted fw-normal small py-2 border-bottom">Adresse</dt>
                            <dd class="col-7 py-2 border-bottom mb-0">{{ $membre->adresse ?? '—' }}</dd>
                            <dt class="col-5 text-muted fw-normal small py-2 border-bottom">Membre depuis</dt>
                            <dd class="col-7 fw-semibold py-2 border-bottom mb-0" style="color:#1F3864;">
                                {{ $membre->created_at->format('d/m/Y') }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ Onglet Prêts ═══ --}}
    <div class="tab-pane fade" id="tab-prets" role="tabpanel">
        <div class="card border-0 shadow-sm" style="border-radius:14px;overflow:hidden;">
            <div class="card-header bg-transparent border-0 px-4 pt-3 pb-2 d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0" style="color:#1F3864;">
                    <i class="bi bi-cash-stack me-2 text-primary"></i>Historique des prêts
                </h6>
                <a href="{{ url('/prets/create?membre_id='.$membre->id) }}"
                   class="btn btn-sm btn-primary rounded-pill px-3">
                    <i class="bi bi-plus-circle me-1"></i> Nouveau prêt
                </a>
            </div>
            @if($membre->prets->isEmpty())
                <div class="card-body text-center py-5 text-muted">
                    <i class="bi bi-cash-coin fs-1 opacity-25 d-block mb-2"></i>
                    Ce membre n'a pas encore de prêt enregistré.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size:0.875rem;">
                        <thead style="background:#f8faff;">
                            <tr>
                                <th class="fw-semibold ps-4 py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Référence</th>
                                <th class="fw-semibold py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Produit</th>
                                <th class="fw-semibold py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Montant</th>
                                <th class="fw-semibold py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Durée</th>
                                <th class="fw-semibold py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Statut</th>
                                <th class="fw-semibold pe-4 py-3" style="color:#4a5a7a;border-bottom:2px solid #e8edf8;">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($membre->prets as $pret)
                            <tr>
                                <td class="ps-4">
                                    <a href="{{ url('/prets/'.$pret->id) }}"
                                       class="fw-semibold font-monospace text-primary text-decoration-none">
                                        {{ $pret->reference }}
                                    </a>
                                </td>
                                <td class="text-muted">{{ $pret->produit->nom ?? '—' }}</td>
                                <td class="fw-semibold" style="color:#1F3864;">
                                    {{ number_format($pret->montant_approuve ?? $pret->montant_demande, 0, ',', ' ') }}
                                    <span class="text-muted fw-normal" style="font-size:0.72rem;">FCFA</span>
                                </td>
                                <td class="text-muted">{{ $pret->duree_mois }} mois</td>
                                <td>
                                    @php
                                        $b = match($pret->statut) {
                                            'en_attente','annule','rejete' => 'secondary',
                                            'en_instruction','approuve'  => 'info',
                                            'decaisse','en_cours'         => 'primary',
                                            'en_retard'                   => 'danger',
                                            'solde'                       => 'success',
                                            default                       => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $b }}-subtle text-{{ $b }} rounded-pill px-2 py-1">
                                        {{ \App\Models\Pret::STATUTS[$pret->statut] ?? $pret->statut }}
                                    </span>
                                </td>
                                <td class="pe-4 text-muted">{{ $pret->date_demande?->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- ═══ Onglet Agent ═══ --}}
    <div class="tab-pane fade" id="tab-agent" role="tabpanel">
        <div class="card border-0 shadow-sm" style="border-radius:14px;">
            <div class="card-body p-4">
                @if($membre->agent)
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                             style="width:60px;height:60px;font-size:1.4rem;background:linear-gradient(135deg,#3a7bd5,#1F3864);">
                            {{ strtoupper(substr($membre->agent->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-bold fs-5" style="color:#1F3864;">{{ $membre->agent->name }}</div>
                            <span class="badge bg-primary-subtle text-primary rounded-pill">
                                {{ ucfirst($membre->agent->role) }}
                            </span>
                        </div>
                    </div>
                    <dl class="row mb-0">
                        <dt class="col-4 text-muted fw-normal small py-2 border-bottom">Email</dt>
                        <dd class="col-8 fw-semibold py-2 border-bottom mb-0">
                            <a href="mailto:{{ $membre->agent->email }}" class="text-decoration-none" style="color:#1F3864;">
                                {{ $membre->agent->email }}
                            </a>
                        </dd>
                        <dt class="col-4 text-muted fw-normal small py-2 border-bottom">Téléphone</dt>
                        <dd class="col-8 py-2 border-bottom mb-0">{{ $membre->agent->phone ?? '—' }}</dd>
                        <dt class="col-4 text-muted fw-normal small py-2">Statut</dt>
                        <dd class="col-8 py-2 mb-0">
                            <span class="badge {{ $membre->agent->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} rounded-pill">
                                {{ $membre->agent->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </dd>
                    </dl>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-person-x fs-1 opacity-25 d-block mb-2"></i>
                        Aucun agent assigné à ce membre.
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

@endsection
