@extends('layouts.app')

@section('title', 'Nouvelle Demande de Prêt')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('prets.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle"
       style="width:36px;height:36px;line-height:22px;text-align:center;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="h4 fw-bold mb-0" style="color:#1F3864;">
            <i class="bi bi-file-earmark-plus me-2 text-primary"></i>Nouvelle Demande de Prêt
        </h1>
        <p class="text-muted small mb-0">Remplissez le formulaire pour soumettre une demande</p>
    </div>
</div>

<form method="POST" action="{{ route('prets.store') }}" novalidate id="form-pret">
    @csrf

    <div class="row g-4">

        {{-- ── Colonne principale ────────────────────────────────── --}}
        <div class="col-lg-8">

            {{-- Section : Membre --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
                <div class="card-header bg-transparent border-0 pt-3 pb-0 px-4">
                    <h6 class="fw-bold" style="color:#1F3864;">
                        <i class="bi bi-person-check me-2 text-primary"></i>Membre demandeur
                    </h6>
                </div>
                <div class="card-body px-4 pb-4">
                    {{-- Recherche en temps réel --}}
                    <div class="mb-2">
                        <input type="text" id="membre-search" class="form-control"
                               placeholder="🔍  Filtrer les membres par nom, prénom ou numéro…"
                               autocomplete="off">
                    </div>
                    <select id="membre_id" name="membre_id"
                            class="form-select @error('membre_id') is-invalid @enderror"
                            size="5" required>
                        <option value="">— Sélectionnez un membre —</option>
                        @foreach($membres as $membre)
                            <option value="{{ $membre->id }}"
                                    data-text="{{ strtolower($membre->nom.' '.$membre->prenom.' '.$membre->numero_membre) }}"
                                    {{ (old('membre_id', $membreId) == $membre->id) ? 'selected' : '' }}>
                                [{{ $membre->numero_membre }}] {{ $membre->prenom }} {{ $membre->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('membre_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Section : Produit --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
                <div class="card-header bg-transparent border-0 pt-3 pb-0 px-4">
                    <h6 class="fw-bold" style="color:#1F3864;">
                        <i class="bi bi-box-seam me-2 text-success"></i>Produit financier
                    </h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <select id="produit_id" name="produit_id"
                            class="form-select @error('produit_id') is-invalid @enderror" required>
                        <option value="">— Sélectionnez un produit —</option>
                        @foreach($produits as $produit)
                            <option value="{{ $produit->id }}"
                                    data-taux="{{ $produit->taux_interet }}"
                                    data-min="{{ $produit->montant_min }}"
                                    data-max="{{ $produit->montant_max }}"
                                    data-duree-min="{{ $produit->duree_min_mois }}"
                                    data-duree-max="{{ $produit->duree_max_mois }}"
                                    data-methode="{{ $produit->methode_calcul }}"
                                    {{ old('produit_id') == $produit->id ? 'selected' : '' }}>
                                {{ $produit->nom }} — {{ $produit->taux_interet }}% / an
                            </option>
                        @endforeach
                    </select>
                    @error('produit_id') <div class="invalid-feedback">{{ $message }}</div> @enderror

                    {{-- Fiche produit dynamique --}}
                    <div id="produit-info" class="mt-3 p-3 rounded-3 d-none" style="background:#f0f7ff;border:1px solid #c8dfff;">
                        <div class="row g-2 text-center">
                            <div class="col-4">
                                <div class="text-muted small">Taux annuel</div>
                                <div class="fw-bold text-primary" id="info-taux">—</div>
                            </div>
                            <div class="col-4">
                                <div class="text-muted small">Fourchette montant</div>
                                <div class="fw-bold" id="info-montant" style="color:#1F3864;font-size:0.82rem;">—</div>
                            </div>
                            <div class="col-4">
                                <div class="text-muted small">Durée</div>
                                <div class="fw-bold" id="info-duree" style="color:#1F3864;">—</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section : Montant & Durée --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
                <div class="card-header bg-transparent border-0 pt-3 pb-0 px-4">
                    <h6 class="fw-bold" style="color:#1F3864;">
                        <i class="bi bi-calculator me-2 text-warning"></i>Paramètres du prêt
                    </h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="montant_demande" class="form-label fw-semibold">
                                Montant demandé (FCFA) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" id="montant_demande" name="montant_demande"
                                       class="form-control @error('montant_demande') is-invalid @enderror"
                                       value="{{ old('montant_demande') }}"
                                       placeholder="Ex : 500000" min="1000" step="1000"
                                       required oninput="calculerSimulation()">
                                <span class="input-group-text">FCFA</span>
                                @error('montant_demande') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="duree_mois" class="form-label fw-semibold">
                                Durée <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" id="duree_mois" name="duree_mois"
                                       class="form-control @error('duree_mois') is-invalid @enderror"
                                       value="{{ old('duree_mois') }}"
                                       placeholder="Ex : 12" min="1" max="60"
                                       required oninput="calculerSimulation()">
                                <span class="input-group-text">mois</span>
                                @error('duree_mois') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="motif" class="form-label fw-semibold">Motif de la demande</label>
                            <textarea id="motif" name="motif" rows="3"
                                      class="form-control @error('motif') is-invalid @enderror"
                                      placeholder="Décrivez l'objet du prêt…">{{ old('motif') }}</textarea>
                            @error('motif') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Boutons --}}
            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('prets.index') }}" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-x-circle me-1"></i> Annuler
                </a>
                <button type="submit" id="btn-submit" class="btn btn-primary px-5 fw-semibold">
                    <i class="bi bi-send me-1"></i> Soumettre la demande
                </button>
            </div>

        </div>

        {{-- ── Colonne simulateur ──────────────────────────────────── --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="border-radius:14px;top:80px;">
                <div class="card-header border-0 pt-3 pb-2 px-4"
                     style="background:linear-gradient(135deg,#1F3864,#3a7bd5);border-radius:14px 14px 0 0;">
                    <h6 class="fw-bold mb-0 text-white">
                        <i class="bi bi-graph-up me-2"></i>Simulateur de mensualité
                    </h6>
                    <p class="text-white-50 small mb-0">Mise à jour en temps réel</p>
                </div>
                <div class="card-body p-4">

                    {{-- Résultat mensualité --}}
                    <div class="text-center mb-4">
                        <div class="text-muted small mb-1">Mensualité estimée</div>
                        <div id="sim-mensualite" class="fw-bold" style="font-size:2.2rem;color:#1F3864;">—</div>
                        <div class="text-muted small">FCFA / mois</div>
                    </div>

                    <hr class="my-3">

                    {{-- Détails --}}
                    <dl class="row mb-0" style="font-size:0.85rem;">
                        <dt class="col-7 text-muted fw-normal">Montant total remboursé</dt>
                        <dd class="col-5 fw-semibold text-end mb-2" id="sim-total">—</dd>

                        <dt class="col-7 text-muted fw-normal">Dont intérêts</dt>
                        <dd class="col-5 fw-semibold text-end text-danger mb-2" id="sim-interets">—</dd>

                        <dt class="col-7 text-muted fw-normal">Taux annuel</dt>
                        <dd class="col-5 fw-semibold text-end mb-2" id="sim-taux">—</dd>

                        <dt class="col-7 text-muted fw-normal">Méthode</dt>
                        <dd class="col-5 fw-semibold text-end mb-0" id="sim-methode">—</dd>
                    </dl>

                    <div id="sim-warning" class="alert alert-warning small mt-3 mb-0 d-none py-2">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        <span id="sim-warning-msg"></span>
                    </div>

                    <div class="text-muted mt-3 text-center" style="font-size:0.72rem;">
                        <i class="bi bi-info-circle me-1"></i>
                        Simulation basée sur la méthode dégressive.<br>
                        Le montant final peut varier légèrement.
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /row -->
</form>

@endsection

@section('scripts')
<script>
(function () {
    'use strict';

    // ── Filtre membre searchable ──────────────────────────────────────
    const searchInput = document.getElementById('membre-search');
    const membreSelect = document.getElementById('membre_id');

    if (searchInput && membreSelect) {
        searchInput.addEventListener('input', function () {
            const term = this.value.toLowerCase().trim();
            Array.from(membreSelect.options).forEach(opt => {
                if (!opt.value) return; // ignorer placeholder
                const text = (opt.dataset.text || opt.text).toLowerCase();
                opt.hidden = term.length > 0 && !text.includes(term);
            });
        });
    }

    // ── Info produit sélectionné ──────────────────────────────────────
    const produitSelect = document.getElementById('produit_id');
    const produitInfo   = document.getElementById('produit-info');

    if (produitSelect) {
        produitSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (!opt.value) {
                if (produitInfo) produitInfo.classList.add('d-none');
                return;
            }

            const taux     = parseFloat(opt.dataset.taux || 0);
            const min      = parseFloat(opt.dataset.min  || 0);
            const max      = parseFloat(opt.dataset.max  || 0);
            const durMin   = opt.dataset.dureeMin || 1;
            const durMax   = opt.dataset.dureeMax || 60;

            document.getElementById('info-taux').textContent    = taux + ' %';
            document.getElementById('info-montant').textContent =
                formatFCFA(min) + ' → ' + formatFCFA(max);
            document.getElementById('info-duree').textContent   =
                durMin + ' – ' + durMax + ' mois';

            // Contraintes sur les champs
            const champMontant = document.getElementById('montant_demande');
            const champDuree   = document.getElementById('duree_mois');
            if (champMontant) { champMontant.min = min; champMontant.max = max; }
            if (champDuree)   { champDuree.min = durMin; champDuree.max = durMax; }

            if (produitInfo) produitInfo.classList.remove('d-none');

            calculerSimulation();
        });

        // Déclencher si un produit était déjà sélectionné (old())
        if (produitSelect.value) produitSelect.dispatchEvent(new Event('change'));
    }

    // ── Simulateur mensualité (formule dégressive) ────────────────────
    window.calculerSimulation = function () {
        const montant  = parseFloat(document.getElementById('montant_demande')?.value) || 0;
        const duree    = parseInt(document.getElementById('duree_mois')?.value)   || 0;
        const opt      = produitSelect?.options[produitSelect.selectedIndex];
        const taux     = opt ? parseFloat(opt.dataset.taux || 0) : 0;

        const elMens    = document.getElementById('sim-mensualite');
        const elTotal   = document.getElementById('sim-total');
        const elInt     = document.getElementById('sim-interets');
        const elTaux    = document.getElementById('sim-taux');
        const elMeth    = document.getElementById('sim-methode');
        const warning   = document.getElementById('sim-warning');
        const warnMsg   = document.getElementById('sim-warning-msg');

        if (!montant || !duree || !taux || montant <= 0 || duree <= 0) {
            if (elMens) elMens.textContent = '—';
            if (elTotal) elTotal.textContent = '—';
            if (elInt) elInt.textContent = '—';
            if (warning) warning.classList.add('d-none');
            return;
        }

        //  Formule mensualité constante (annuité dégressive)
        //  M = C × r / (1 − (1+r)^−n)
        const r       = taux / 12 / 100;
        const mensual = montant * r / (1 - Math.pow(1 + r, -duree));
        const total   = mensual * duree;
        const interets = total - montant;

        if (elMens)  elMens.textContent  = formatFCFA(Math.round(mensual));
        if (elTotal) elTotal.textContent = formatFCFA(Math.round(total)) + ' FCFA';
        if (elInt)   elInt.textContent   = formatFCFA(Math.round(interets)) + ' FCFA';
        if (elTaux)  elTaux.textContent  = taux + ' %';
        if (elMeth)  elMeth.textContent  = opt?.dataset.methode || 'Dégressif';

        // Avertissement si hors fourchette
        if (opt) {
            const min = parseFloat(opt.dataset.min || 0);
            const max = parseFloat(opt.dataset.max || 0);
            const durMin = parseInt(opt.dataset.dureeMin || 1);
            const durMax = parseInt(opt.dataset.dureeMax || 60);

            let msgs = [];
            if (montant < min) msgs.push('Montant inférieur au minimum (' + formatFCFA(min) + ' FCFA).');
            if (montant > max) msgs.push('Montant supérieur au maximum (' + formatFCFA(max) + ' FCFA).');
            if (duree < durMin) msgs.push('Durée inférieure au minimum (' + durMin + ' mois).');
            if (duree > durMax) msgs.push('Durée supérieure au maximum (' + durMax + ' mois).');

            if (msgs.length && warning && warnMsg) {
                warnMsg.textContent = msgs.join(' ');
                warning.classList.remove('d-none');
            } else if (warning) {
                warning.classList.add('d-none');
            }
        }
    };

    function formatFCFA(n) {
        return n.toLocaleString('fr-FR');
    }

    // Spinner submit
    document.getElementById('form-pret')?.addEventListener('submit', function () {
        const btn = document.getElementById('btn-submit');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Envoi…';
        }
    });

})();
</script>
@endsection
