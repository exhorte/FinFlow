@extends('layouts.app')

@section('title', 'Produits Financiers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0" style="color:#1F3864;">
            <i class="bi bi-box-seam me-2 text-primary"></i>Produits Financiers
        </h1>
        <p class="text-muted small mb-0">Gestion des types de crédits et conditions</p>
    </div>
    <a href="{{ route('produits.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Nouveau produit
    </a>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    @foreach($produits as $produit)
    <div class="col">
        <div class="card border-0 shadow-sm h-100 position-relative" style="border-radius:20px; transition: transform 0.2s;">
            <div class="card-body p-4">
                {{-- Statut Badge --}}
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="fw-bold mb-0 text-dark">{{ $produit->nom }}</h5>
                    <form action="{{ route('produits.toggle', $produit->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="border-0 bg-transparent p-0" title="Changer le statut">
                            <span class="badge {{ $produit->is_actif ? 'bg-success' : 'bg-danger' }} rounded-pill" style="cursor: pointer;">
                                {{ $produit->is_actif ? 'Actif' : 'Inactif' }}
                            </span>
                        </button>
                    </form>
                </div>

                <p class="text-muted small mb-4 line-clamp-3" style="min-height: 3.5rem;">
                    {{ $produit->description ?: 'Pas de description.' }}
                </p>

                <div class="bg-light p-3 rounded-4 mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Taux d'intérêt</span>
                        <span class="fw-bold text-primary">{{ $produit->taux_interet }}% <small>/ an</small></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Montant</span>
                        <span class="small fw-semibold">{{ number_format($produit->montant_min, 0, ',', ' ') }} - {{ number_format($produit->montant_max, 0, ',', ' ') }} <small>FCFA</small></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Durée</span>
                        <span class="small fw-semibold">{{ $produit->duree_min }} - {{ $produit->duree_max }} mois</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Calcul</span>
                        <span class="small text-capitalize">{{ $produit->methode_calcul }}</span>
                    </div>
                    <div class="d-flex justify-content-between pt-2 border-top mt-2">
                        <span class="small text-muted">Prêts actifs</span>
                        <span class="badge bg-white text-primary border rounded-pill">{{ $produit->prets_actifs_count ?? 0 }} actif(s)</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        <i class="bi bi-percent me-1"></i> Pénalité: <span class="fw-bold">{{ $produit->penalite_retard }}%</span>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('produits.edit', $produit->id) }}" class="btn btn-sm btn-outline-primary rounded-circle" title="Modifier">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('produits.destroy', $produit->id) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($produits->hasPages())
<div class="mt-5">
    {{ $produits->links() }}
</div>
@endif

<style>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    line-clamp: 3;
    -webkit-box-orient: vertical;  
    overflow: hidden;
}
.card:hover { transform: translateY(-5px); }
</style>
@endsection
