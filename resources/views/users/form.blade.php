@extends('layouts.app')

@section('title', isset($user) ? 'Modifier Utilisateur' : 'Nouvel Utilisateur')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="mb-4 d-flex align-items-center">
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm rounded-circle me-3" style="width:32px;height:32px;line-height:22px;text-align:center;">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h1 class="h4 fw-bold mb-0" style="color:#1F3864;">{{ isset($user) ? 'Modifier l\'utilisateur' : 'Créer un utilisateur' }}</h1>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-4 p-md-5">
                <form action="{{ isset($user) ? route('users.update', $user->getKey()) : route('users.store') }}" method="POST">
                    @csrf
                    @if(isset($user)) @method('PUT') @endif

                    <div class="row g-4">
                        <div class="col-12">
                            <label for="name" class="form-label fw-bold small text-uppercase">Nom complet <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control form-control-lg @error('name') is-invalid @enderror" value="{{ old('name', $user->name ?? '') }}" required placeholder="Ex: Jean Dupont">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="email" class="form-label fw-bold small text-uppercase">Adresse Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email ?? '') }}" required placeholder="email@exemple.com">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="role" class="form-label fw-bold small text-uppercase">Rôle <span class="text-danger">*</span></label>
                            <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="" disabled selected>Choisir un rôle</option>
                                <option value="admin" {{ old('role', $user->role ?? '') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                                <option value="agent" {{ old('role', $user->role ?? '') == 'agent' ? 'selected' : '' }}>Agent de crédit</option>
                                <option value="membre" {{ old('role', $user->role ?? '') == 'membre' ? 'selected' : '' }}>Membre (Client)</option>
                            </select>
                            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-bold small text-uppercase">Téléphone</label>
                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone ?? '') }}" placeholder="+223 ...">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Mot de passe (Uniquement en création ou si l'on souhaite forcer une modif) --}}
                        @if(!isset($user))
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-bold small text-uppercase">Mot de passe <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-bold small text-uppercase">Confirmation</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                        </div>
                        @else
                        <div class="col-12">
                            <div class="alert bg-light border-0 small text-muted">
                                <i class="bi bi-info-circle me-1 text-primary"></i> Pour changer le mot de passe d'un utilisateur existant, utilisez la fonction <strong>Reset Password</strong> sur la liste des utilisateurs.
                            </div>
                        </div>
                        @endif

                        <div class="col-12 mt-2">
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Compte actif</label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5">
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm rounded-pill">
                            {{ isset($user) ? 'Mettre à jour l\'utilisateur' : 'Créer le compte utilisateur' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
