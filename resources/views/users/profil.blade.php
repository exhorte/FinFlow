@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-10">
        <h1 class="h4 fw-bold mb-4" style="color:#1F3864;">Mon Profil</h1>

        <div class="row g-4">
            {{-- Infos de base (Carte de gauche) --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius:20px;">
                    <div class="card-body p-4 text-center">
                        <div class="avatar-circle mx-auto mb-3" style="width:100px;height:100px;font-size:2.5rem; background-color: #1F3864;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                        <p class="text-muted mb-3">{{ $user->email }}</p>
                        
                        <span class="badge bg-primary-subtle text-primary border border-primary rounded-pill px-4 py-2 text-capitalize fs-6">
                            {{ $user->role }}
                        </span>

                        <hr class="my-4 op-1">

                        <div class="text-start">
                            <div class="mb-3">
                                <label class="small text-muted text-uppercase fw-bold">Compte créé le</label>
                                <div class="fw-semibold">{{ $user->created_at->format('d/m/Y') }}</div>
                            </div>
                            <div class="mb-0">
                                <label class="small text-muted text-uppercase fw-bold">Statut</label>
                                <div><span class="badge bg-success">Actif</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Formulaires (Droite) --}}
            <div class="col-lg-8">
                {{-- Modifier Infos --}}
                <div class="card border-0 shadow-sm mb-4" style="border-radius:20px;">
                    <div class="card-header bg-white p-4 border-0">
                        <h5 class="fw-bold mb-0">Informations personnelles</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <form action="{{ route('profil.update') }}" method="POST">
                            @csrf @method('PUT')
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">NOM COMPLET</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">TÉLÉPHONE</label>
                                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}">
                                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold">EMAIL (Non modifiable)</label>
                                    <input type="email" class="form-control bg-light" value="{{ $user->email }}" disabled>
                                </div>
                                <div class="col-12 mt-4 text-end">
                                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                                        Mettre à jour mes infos
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Modifier Mot de Passe --}}
                <div class="card border-0 shadow-sm" style="border-radius:20px;">
                    <div class="card-header bg-white p-4 border-0">
                        <h5 class="fw-bold mb-0 text-danger">Changer mon mot de passe</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <form action="{{ route('profil.update') }}" method="POST">
                            @csrf @method('PUT')
                            {{-- On repasse les champs name/phone pour la validation si nécessaire, 
                                 mais le controller est déjà prêt à ne pas les toucher si inchangés --}}
                            <input type="hidden" name="name" value="{{ $user->name }}">
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-danger">ANCIEN MOT DE PASSE</label>
                                    <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="••••••••">
                                    @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">NOUVEAU MOT DE PASSE</label>
                                    <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" placeholder="Min 8 caractères">
                                    @error('new_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">CONFIRMATION</label>
                                    <input type="password" name="new_password_confirmation" class="form-control" placeholder="••••••••">
                                </div>
                                <div class="col-12 mt-4 text-end">
                                    <button type="submit" class="btn btn-outline-danger rounded-pill px-4 fw-bold">
                                        Changer le mot de passe
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
