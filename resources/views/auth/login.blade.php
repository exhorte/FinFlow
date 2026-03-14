@extends('layouts.auth')

@section('title', 'Connexion')

@section('content')

    {{-- Titre de section --}}
    <h2 class="text-center mb-1" style="font-size:1.2rem; font-weight:700; color:#1F3864;">
        Connexion à votre espace
    </h2>
    <p class="text-center text-muted mb-4" style="font-size:0.83rem;">
        Entrez vos identifiants pour accéder au tableau de bord
    </p>

    {{-- Alerte erreurs globales --}}
    @if($errors->any())
        <div class="alert alert-danger d-flex align-items-start gap-2 py-2 mb-3 border-0 rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill flex-shrink-0 mt-1"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Formulaire de connexion --}}
    <form method="POST" action="{{ route('login.submit') }}" novalidate>
        @csrf

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label">
                Adresse e-mail
            </label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-envelope-fill text-primary"></i>
                </span>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="admin@finflow.com"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    autofocus
                    required
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Mot de passe --}}
        <div class="mb-3">
            <label for="password" class="form-label">
                Mot de passe
            </label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-lock-fill text-primary"></i>
                </span>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="••••••••"
                    autocomplete="current-password"
                    required
                >
                {{-- Toggle visibilité --}}
                <button
                    type="button"
                    class="input-group-text bg-white border-start-0"
                    id="togglePassword"
                    title="Afficher / masquer le mot de passe"
                    style="cursor:pointer; border-radius:0 10px 10px 0; border:1.5px solid #dde3ef;"
                >
                    <i class="bi bi-eye text-muted" id="eyeIcon"></i>
                </button>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Se souvenir de moi --}}
        <div class="mb-4 d-flex align-items-center justify-content-between">
            <div class="form-check">
                <input
                    class="form-check-input"
                    type="checkbox"
                    id="remember"
                    name="remember"
                    {{ old('remember') ? 'checked' : '' }}
                >
                <label class="form-check-label text-muted" for="remember" style="font-size:0.85rem;">
                    Se souvenir de moi
                </label>
            </div>
        </div>

        {{-- Bouton de connexion --}}
        <button
            type="submit"
            id="btn-connexion"
            class="btn-auth w-100 d-flex align-items-center justify-content-center gap-2"
        >
            <i class="bi bi-box-arrow-in-right fs-5"></i>
            Se connecter
        </button>
    </form>

@endsection

@section('scripts')
<script>
    // Toggle affichage mot de passe
    (function () {
        const btn     = document.getElementById('togglePassword');
        const input   = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (btn && input && eyeIcon) {
            btn.addEventListener('click', function () {
                const isPassword = input.type === 'password';
                input.type       = isPassword ? 'text' : 'password';
                eyeIcon.className = isPassword ? 'bi bi-eye-slash text-primary' : 'bi bi-eye text-muted';
            });
        }

        // Animation de chargement sur le bouton submit
        const form   = document.querySelector('form');
        const btnSub = document.getElementById('btn-connexion');
        if (form && btnSub) {
            form.addEventListener('submit', function () {
                btnSub.disabled = true;
                btnSub.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Connexion…';
            });
        }
    })();
</script>
@endsection
