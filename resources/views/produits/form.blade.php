@extends('layouts.app')

@section('title', isset($produit) ? 'Modifier Produit' : 'Nouveau Produit')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-11">
        <div class="mb-4 d-flex align-items-center">
            <a href="{{ route('produits.index') }}" class="btn btn-outline-secondary btn-sm rounded-circle me-3" style="width:32px;height:32px;line-height:22px;text-align:center;">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h1 class="h4 fw-bold mb-0" style="color:#1F3864;">{{ isset($produit) ? 'Modifier le Produit' : 'Créer un Produit Financier' }}</h1>
        </div>

        <div class="row g-4">
            {{-- Formulaire --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm" style="border-radius:20px;">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ isset($produit) ? route('produits.update', $produit->id) : route('produits.store') }}" method="POST">
                            @csrf
                            @if(isset($produit)) @method('PUT') @endif

                            <div class="row g-4">
                                <div class="col-12 text-center mb-2">
                                    <div class="form-check form-switch d-inline-block p-0">
                                        <input type="hidden" name="is_actif" value="0">
                                        <input class="form-check-input" type="checkbox" name="is_actif" value="1" id="is_actif" {{ old('is_actif', $produit->is_actif ?? true) ? 'checked' : '' }} style="transform: scale(1.6); margin-left: -2em;">
                                        <label class="form-check-label ms-3 fw-bold" for="is_actif">Produit Actif / Ouvert</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="nom" class="form-label fw-bold small text-uppercase">Nom du produit <span class="text-danger">*</span></label>
                                    <input type="text" name="nom" id="nom" class="form-control form-control-lg @error('nom') is-invalid @enderror" value="{{ old('nom', $produit->nom ?? '') }}" required placeholder="Ex: Prêt Scolaire, Commerce Express...">
                                    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label fw-bold small text-uppercase">Description</label>
                                    <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Détails du produit financier...">{{ old('description', $produit->description ?? '') }}</textarea>
                                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="taux_interet" class="form-label fw-bold small text-uppercase">Taux d'intérêt annuel (%) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" name="taux_interet" id="taux_interet" class="form-control @error('taux_interet') is-invalid @enderror" value="{{ old('taux_interet', $produit->taux_interet ?? '') }}" required>
                                        <span class="input-group-text bg-light">%</span>
                                    </div>
                                    @error('taux_interet') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="penalite_retard" class="form-label fw-bold small text-uppercase">Pénalité de retard (%) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" name="penalite_retard" id="penalite_retard" class="form-control @error('penalite_retard') is-invalid @enderror" value="{{ old('penalite_retard', $produit->penalite_retard ?? 5.00) }}" required>
                                        <span class="input-group-text bg-light text-danger">%</span>
                                    </div>
                                    @error('penalite_retard') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-uppercase">Montant Limite (FCFA)</label>
                                    <div class="input-group mb-2">
                                        <span class="input-group-text small">Min</span>
                                        <input type="number" name="montant_min" id="montant_min" class="form-control @error('montant_min') is-invalid @enderror" value="{{ old('montant_min', $produit->montant_min ?? '') }}" required>
                                    </div>
                                    <div class="input-group">
                                        <span class="input-group-text small">Max</span>
                                        <input type="number" name="montant_max" id="montant_max" class="form-control @error('montant_max') is-invalid @enderror" value="{{ old('montant_max', $produit->montant_max ?? '') }}" required>
                                    </div>
                                    @error('montant_max') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-uppercase">Durée Limite (Mois)</label>
                                    <div class="input-group mb-2">
                                        <span class="input-group-text small">Min</span>
                                        <input type="number" name="duree_min" id="duree_min" class="form-control @error('duree_min') is-invalid @enderror" value="{{ old('duree_min', $produit->duree_min ?? '') }}" required>
                                    </div>
                                    <div class="input-group">
                                        <span class="input-group-text small">Max</span>
                                        <input type="number" name="duree_max" id="duree_max" class="form-control @error('duree_max') is-invalid @enderror" value="{{ old('duree_max', $produit->duree_max ?? '') }}" required>
                                    </div>
                                    @error('duree_max') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small text-uppercase">Méthode de calcul d'intérêt <span class="text-danger">*</span></label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="methode_calcul" id="math_lineaire" value="lineaire" {{ old('methode_calcul', $produit->methode_calcul ?? '') == 'lineaire' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="math_lineaire">Linéaire (Dégression du capital)</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="methode_calcul" id="math_degressif" value="degressif" {{ old('methode_calcul', $produit->methode_calcul ?? 'degressif') == 'degressif' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="math_degressif">Dégressif (Mensualité constante)</label>
                                        </div>
                                    </div>
                                    @error('methode_calcul') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="mt-5">
                                <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm rounded-pill">
                                    {{ isset($produit) ? 'Enregistrer les modifications' : 'Créer le produit financier' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Simulateur --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm sticky-top" style="border-radius:20px; top: 90px;">
                    <div class="card-header bg-dark text-white p-4 border-0" style="border-radius:20px 20px 0 0;">
                        <h5 class="fw-bold mb-0 text-center"><i class="bi bi-calculator me-2"></i> Simulateur d'amortissement</h5>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="small fw-bold text-muted">Montant à simuler (FCFA)</label>
                                <input type="number" id="sim_amount" class="form-control form-control-sm" placeholder="Ex: 500000">
                            </div>
                            <div class="col-6">
                                <label class="small fw-bold text-muted">Durée (Mois)</label>
                                <input type="number" id="sim_duration" class="form-control form-control-sm" placeholder="Ex: 12">
                            </div>
                            <div class="col-6">
                                <label class="small fw-bold text-muted">Taux d'intérêt (%)</label>
                                <input type="number" id="sim_rate" class="form-control form-control-sm" placeholder="%">
                            </div>
                            <div class="col-12">
                                <button type="button" onclick="runSimulation()" class="btn btn-outline-dark w-100 fw-bold btn-sm rounded-pill mt-2">
                                    <i class="bi bi-play-circle me-1"></i> Simuler maintenant
                                </button>
                            </div>
                        </div>

                        <div id="sim_results" class="mt-4" style="display:none;">
                            <div class="table-responsive" style="max-height: 350px;">
                                <table class="table table-sm table-hover align-middle border-top">
                                    <thead class="bg-light sticky-top" style="z-index: 10;">
                                        <tr style="font-size: 0.75rem;">
                                            <th>N°</th>
                                            <th>Date</th>
                                            <th>Capital</th>
                                            <th>Intérêt</th>
                                            <th>Total</th>
                                            <th>Restant</th>
                                        </tr>
                                    </thead>
                                    <tbody id="sim_table_body" style="font-size: 0.75rem;"></tbody>
                                    <tfoot class="table-dark">
                                        <tr style="font-size: 0.75rem;">
                                            <th colspan="2">TOTAUX</th>
                                            <th id="total_cap_cell">0</th>
                                            <th id="total_int_cell">0</th>
                                            <th id="total_mens_cell">0</th>
                                            <th>—</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="alert bg-success-subtle text-success p-3 border-0 mt-3 d-flex justify-content-between align-items-center" style="border-radius:12px;">
                                <div class="small fw-bold">Coût total du crédit</div>
                                <div class="fw-bold fs-5" id="sim_total_cost">0 FCFA</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
function runSimulation() {
    const amount = parseFloat(document.getElementById('sim_amount').value);
    const duration = parseInt(document.getElementById('sim_duration').value);
    const rate = parseFloat(document.getElementById('sim_rate').value);
    const methode = document.querySelector('input[name="methode_calcul"]:checked').value;

    if (!amount || !duration || isNaN(rate)) {
        alert('Veuillez remplir tous les champs de simulation.');
        return;
    }

    const tbody = document.getElementById('sim_table_body');
    tbody.innerHTML = '';
    document.getElementById('sim_results').style.display = 'block';

    let remaining = amount;
    const monthlyRate = rate / 12 / 100;
    let totalInt = 0;
    let totalCap = 0;
    let totalMens = 0;

    let startDate = new Date();
    startDate.setMonth(startDate.getMonth() + 1);

    for (let i = 1; i <= duration; i++) {
        let interest, principal, total;

        if (methode === 'degressif') {
            // Formule Mensualité Constante (PMT)
            if (monthlyRate > 0) {
                total = amount * (monthlyRate * Math.pow(1 + monthlyRate, duration)) / (Math.pow(1 + monthlyRate, duration) - 1);
            } else {
                total = amount / duration;
            }
            interest = remaining * monthlyRate;
            principal = total - interest;
        } else {
            // Linéaire (Principal fixe)
            principal = amount / duration;
            interest = remaining * monthlyRate;
            total = principal + interest;
        }

        remaining -= principal;
        if (remaining < 0) remaining = 0;

        totalInt += interest;
        totalCap += principal;
        totalMens += total;

        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${i}</td>
            <td>${startDate.toLocaleDateString()}</td>
            <td>${Math.round(principal).toLocaleString()}</td>
            <td>${Math.round(interest).toLocaleString()}</td>
            <td class="fw-bold">${Math.round(total).toLocaleString()}</td>
            <td>${Math.round(remaining).toLocaleString()}</td>
        `;
        tbody.appendChild(row);
        startDate.setMonth(startDate.getMonth() + 1);
    }

    document.getElementById('total_cap_cell').innerText = Math.round(totalCap).toLocaleString();
    document.getElementById('total_int_cell').innerText = Math.round(totalInt).toLocaleString();
    document.getElementById('total_mens_cell').innerText = Math.round(totalMens).toLocaleString();
    document.getElementById('sim_total_cost').innerText = Math.round(totalMens).toLocaleString() + ' FCFA';
}

// Auto-réglage du taux dans le simulateur quand on change le taux du formulaire
document.getElementById('taux_interet').addEventListener('input', function() {
    document.getElementById('sim_rate').value = this.value;
});

// Initialiser le taux si présent
window.onload = function() {
    document.getElementById('sim_rate').value = document.getElementById('taux_interet').value;
};
</script>
@endsection
@endsection
