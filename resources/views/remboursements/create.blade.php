@extends('layouts.app')

@section('title', 'Nouveau Remboursement')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('remboursements.index') }}" class="btn btn-outline-secondary btn-sm rounded-circle me-3" style="width:32px;height:32px;line-height:22px;">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h1 class="h4 fw-bold mb-0" style="color:#1F3864;">Saisir un Paiement</h1>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius:16px;">
            <div class="card-body p-4">
                <form action="{{ route('remboursements.store') }}" method="POST" id="form-remboursement">
                    @csrf

                    {{-- Sélection du Prêt --}}
                    <div class="mb-4">
                        <label for="pret_id" class="form-label fw-bold small">Sélectionner le Prêt / Membre <span class="text-danger">*</span></label>
                        <select name="pret_id" id="pret_id" class="form-select @error('pret_id') is-invalid @enderror" onchange="this.form.method='GET'; this.form.action='{{ route('remboursements.create') }}'; this.form.submit();">
                            <option value="">— Veuillez choisir un prêt actif —</option>
                            @foreach($prets as $p)
                                <option value="{{ $p->id }}" {{ old('pret_id', $selectedPret?->id) == $p->id ? 'selected' : '' }}>
                                    [{{ $p->reference }}] {{ $p->membre->nom_complet }} — Total: {{ number_format($p->montant_approuve, 0, ',', ' ') }} FCFA
                                </option>
                            @endforeach
                        </select>
                        @error('pret_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    @if($selectedPret)
                    {{-- Récapitulatif du prêt sélectionné --}}
                    <div class="alert bg-light border-0 d-flex justify-content-between align-items-center mb-4 p-3" style="border-radius:12px;">
                        <div>
                            <div class="text-muted small">Solde restant dû</div>
                            <div class="fw-bold fs-4 text-primary">{{ number_format($selectedPret->montant_restant, 0, ',', ' ') }} FCFA</div>
                        </div>
                        <div class="text-end">
                            <div class="text-muted small">Échéances payées</div>
                            <div class="fw-bold">{{ $selectedPret->echeances()->where('statut','paye')->count() }} / {{ $selectedPret->echeances()->count() }}</div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="montant_paye" class="form-label fw-bold small">Montant à payer <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="montant_paye" id="montant_paye" class="form-control @error('montant_paye') is-invalid @enderror" value="{{ old('montant_paye', $montantSuggere) }}" required min="1">
                                <span class="input-group-text bg-light">FCFA</span>
                            </div>
                            <div class="form-text small">Suggéré : {{ number_format($montantSuggere, 0, ',', ' ') }} FCFA</div>
                            @error('montant_paye') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="date_paiement" class="form-label fw-bold small">Date de paiement <span class="text-danger">*</span></label>
                            <input type="date" name="date_paiement" id="date_paiement" class="form-control @error('date_paiement') is-invalid @enderror" value="{{ old('date_paiement', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}">
                            @error('date_paiement') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="mode_paiement" class="form-label fw-bold small">Mode de paiement <span class="text-danger">*</span></label>
                            <select name="mode_paiement" id="mode_paiement" class="form-select @error('mode_paiement') is-invalid @enderror" required>
                                @foreach(\App\Models\Remboursement::MODES_PAIEMENT as $key => $label)
                                    <option value="{{ $key }}" {{ old('mode_paiement') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('mode_paiement') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="reference_ext" class="form-label fw-bold small">Référence externe (N° reçu, transaction...)</label>
                            <input type="text" name="reference_ext" id="reference_ext" class="form-control @error('reference_ext') is-invalid @enderror" value="{{ old('reference_ext') }}" placeholder="Facultatif">
                            @error('reference_ext') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="commentaire" class="form-label fw-bold small">Commentaire / Notes</label>
                            <textarea name="commentaire" id="commentaire" rows="2" class="form-control @error('commentaire') is-invalid @enderror" placeholder="Note facultative sur ce paiement...">{{ old('commentaire') }}</textarea>
                            @error('commentaire') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-top">
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold" onclick="this.form.method='POST'; this.form.action='{{ route('remboursements.store') }}';">
                            Enregistrer le paiement
                        </button>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="bi bi-arrow-up-circle fs-1 text-muted opacity-25 d-block mb-3"></i>
                        <p class="text-muted">Veuillez d'abord sélectionner un prêt pour continuer.</p>
                    </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
