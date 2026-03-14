@extends('layouts.app')

@section('title', 'Nouveau Membre')

@section('content')

{{-- En-tête --}}
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('membres.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle"
       style="width:36px;height:36px;line-height:22px;text-align:center;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="h4 fw-bold mb-0" style="color:#1F3864;">
            <i class="bi bi-person-plus-fill me-2 text-primary"></i>Nouveau Membre
        </h1>
        <p class="text-muted small mb-0">Remplissez le formulaire pour enregistrer un nouveau membre</p>
    </div>
</div>

<form method="POST" action="{{ route('membres.store') }}" enctype="multipart/form-data" novalidate id="form-membre">
    @csrf

    <div class="row g-4">

        {{-- Colonne gauche : Photo upload --}}
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm sticky-top" style="border-radius:14px;top:80px;">
                <div class="card-body p-4 text-center">
                    <h6 class="fw-bold mb-3" style="color:#1F3864;">Photo du membre</h6>

                    {{-- Prévisualisation --}}
                    <div class="position-relative d-inline-block mb-3">
                        <div id="photo-preview-wrapper"
                             class="rounded-circle overflow-hidden border border-3 border-primary-subtle mx-auto d-flex align-items-center justify-content-center"
                             style="width:120px;height:120px;background:#e8f0fe;cursor:pointer;"
                             onclick="document.getElementById('photo').click()">
                            <img id="photo-preview"
                                 src=""
                                 alt="Aperçu"
                                 class="w-100 h-100 object-fit-cover d-none">
                            <div id="photo-placeholder">
                                <i class="bi bi-person-fill text-primary" style="font-size:3rem;"></i>
                            </div>
                        </div>
                        <button type="button"
                                class="btn btn-sm btn-primary rounded-circle position-absolute bottom-0 end-0"
                                onclick="document.getElementById('photo').click()"
                                style="width:32px;height:32px;padding:0;">
                            <i class="bi bi-camera-fill" style="font-size:0.75rem;"></i>
                        </button>
                    </div>

                    <input type="file"
                           name="photo"
                           id="photo"
                           accept="image/jpeg,image/png"
                           class="d-none @error('photo') is-invalid @enderror"
                           onchange="previewPhoto(this)">
                    <div class="text-muted small">JPEG ou PNG · Max 2 Mo</div>
                    @error('photo')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    <button type="button"
                            class="btn btn-sm btn-outline-secondary mt-2 w-100"
                            onclick="document.getElementById('photo').click()">
                        <i class="bi bi-upload me-1"></i> Choisir une photo
                    </button>
                </div>
            </div>
        </div>

        {{-- Colonne droite : Formulaire --}}
        <div class="col-lg-9">

            {{-- ═══ Section Identité ═══ --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
                <div class="card-header bg-transparent border-0 pt-3 pb-0 px-4">
                    <h6 class="fw-bold" style="color:#1F3864;">
                        <i class="bi bi-person-vcard me-2 text-primary"></i>Identité
                    </h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nom" class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                            <input type="text" id="nom" name="nom"
                                   class="form-control @error('nom') is-invalid @enderror"
                                   value="{{ old('nom') }}" placeholder="Ex : KOUASSI" required>
                            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="prenom" class="form-label fw-semibold">Prénom <span class="text-danger">*</span></label>
                            <input type="text" id="prenom" name="prenom"
                                   class="form-control @error('prenom') is-invalid @enderror"
                                   value="{{ old('prenom') }}" placeholder="Ex : Jean-Baptiste" required>
                            @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Genre <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3 mt-1">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="genre"
                                           id="genre_m" value="M"
                                           {{ old('genre', 'M') === 'M' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="genre_m">
                                        <i class="bi bi-gender-male text-primary"></i> Homme
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="genre"
                                           id="genre_f" value="F"
                                           {{ old('genre') === 'F' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="genre_f">
                                        <i class="bi bi-gender-female text-danger"></i> Femme
                                    </label>
                                </div>
                            </div>
                            @error('genre') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="date_naissance" class="form-label fw-semibold">Date de naissance</label>
                            <input type="date" id="date_naissance" name="date_naissance"
                                   class="form-control @error('date_naissance') is-invalid @enderror"
                                   value="{{ old('date_naissance') }}"
                                   max="{{ now()->subYears(1)->format('Y-m-d') }}">
                            @error('date_naissance') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="piece_identite" class="form-label fw-semibold">Pièce d'identité</label>
                            <input type="text" id="piece_identite" name="piece_identite"
                                   class="form-control @error('piece_identite') is-invalid @enderror"
                                   value="{{ old('piece_identite') }}" placeholder="N° CNI / Passeport">
                            @error('piece_identite') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══ Section Contact ═══ --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
                <div class="card-header bg-transparent border-0 pt-3 pb-0 px-4">
                    <h6 class="fw-bold" style="color:#1F3864;">
                        <i class="bi bi-telephone me-2 text-success"></i>Contact & Localisation
                    </h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="telephone" class="form-label fw-semibold">Téléphone <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone-fill text-success"></i></span>
                                <input type="tel" id="telephone" name="telephone"
                                       class="form-control @error('telephone') is-invalid @enderror"
                                       value="{{ old('telephone') }}" placeholder="+225 07 00 00 00 00" required>
                                @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="adresse" class="form-label fw-semibold">Adresse</label>
                            <textarea id="adresse" name="adresse" rows="2"
                                      class="form-control @error('adresse') is-invalid @enderror"
                                      placeholder="Quartier, commune, ville…">{{ old('adresse') }}</textarea>
                            @error('adresse') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══ Section Attribution ═══ --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
                <div class="card-header bg-transparent border-0 pt-3 pb-0 px-4">
                    <h6 class="fw-bold" style="color:#1F3864;">
                        <i class="bi bi-person-gear me-2 text-warning"></i>Attribution & Statut
                    </h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="agent_id" class="form-label fw-semibold">Agent responsable <span class="text-danger">*</span></label>
                            <select id="agent_id" name="agent_id"
                                    class="form-select @error('agent_id') is-invalid @enderror" required>
                                <option value="">— Sélectionner un agent —</option>
                                @foreach($agents as $agent)
                                    <option value="{{ $agent->id }}"
                                            {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
                                        {{ $agent->name }}
                                        ({{ ucfirst($agent->role) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('agent_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="statut" class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
                            <select id="statut" name="statut"
                                    class="form-select @error('statut') is-invalid @enderror" required>
                                <option value="actif"    {{ old('statut','actif') === 'actif'    ? 'selected' : '' }}>✅ Actif</option>
                                <option value="suspendu" {{ old('statut') === 'suspendu' ? 'selected' : '' }}>⚠️ Suspendu</option>
                                <option value="cloture"  {{ old('statut') === 'cloture'  ? 'selected' : '' }}>🔒 Clôturé</option>
                            </select>
                            @error('statut') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Boutons --}}
            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('membres.index') }}" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-x-circle me-1"></i> Annuler
                </a>
                <button type="submit" id="btn-submit" class="btn btn-primary px-5 fw-semibold">
                    <i class="bi bi-check-circle me-1"></i> Enregistrer
                </button>
            </div>

        </div>
    </div>
</form>

@endsection

@section('scripts')
<script>
function previewPhoto(input) {
    const preview     = document.getElementById('photo-preview');
    const placeholder = document.getElementById('photo-placeholder');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.classList.remove('d-none');
            placeholder.classList.add('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Spinner bouton submit
document.getElementById('form-membre').addEventListener('submit', function () {
    const btn = document.getElementById('btn-submit');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Enregistrement…';
});
</script>
@endsection
