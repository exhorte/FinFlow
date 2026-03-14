<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Connexion') — FinFlow</title>

    {{-- Bootstrap 5 CSS CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    {{-- Bootstrap Icons CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(145deg, #0d1f4a 0%, #1a3a72 40%, #2a5aaa 75%, #3a7bd5 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        /* Decorative background shapes */
        body::before,
        body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            opacity: 0.07;
        }
        body::before {
            width: 500px;
            height: 500px;
            background: #fff;
            top: -150px;
            right: -150px;
        }
        body::after {
            width: 350px;
            height: 350px;
            background: #fff;
            bottom: -100px;
            left: -100px;
        }

        /* ——— AUTH CARD ——— */
        .auth-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35), 0 6px 20px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 420px;
            padding: 2.5rem 2.25rem 2rem;
            position: relative;
            z-index: 10;
            animation: slideUp 0.4s ease both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ——— BRAND ——— */
        .auth-brand {
            text-align: center;
            margin-bottom: 2rem;
        }

        .auth-brand .brand-icon-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 68px;
            height: 68px;
            border-radius: 18px;
            background: linear-gradient(135deg, #1a3a72, #3a7bd5);
            box-shadow: 0 8px 24px rgba(58, 123, 213, 0.45);
            margin-bottom: 1rem;
        }

        .auth-brand .brand-icon-wrap i {
            font-size: 2rem;
            color: #fff;
        }

        .auth-brand .brand-name {
            font-size: 2rem;
            font-weight: 800;
            color: #1a3a72;
            letter-spacing: 1px;
            line-height: 1;
        }

        .auth-brand .brand-name span {
            color: #3a7bd5;
        }

        .auth-brand .brand-tagline {
            font-size: 0.82rem;
            color: #6b7a99;
            margin-top: 0.35rem;
            letter-spacing: 0.5px;
        }

        .auth-divider {
            height: 1px;
            background: linear-gradient(to right, transparent, #dde3ef, transparent);
            margin: 0 0 1.75rem;
        }

        /* ——— FORM FIELDS ——— */
        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #3a4a6b;
        }

        .form-control {
            border-radius: 10px;
            border: 1.5px solid #dde3ef;
            padding: 0.6rem 0.9rem;
            font-size: 0.92rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            border-color: #3a7bd5;
            box-shadow: 0 0 0 3px rgba(58, 123, 213, 0.15);
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            background: #f0f3f8;
            border: 1.5px solid #dde3ef;
            color: #6b7a99;
        }

        .input-group .form-control { border-radius: 0 10px 10px 0; }

        .btn-auth {
            background: linear-gradient(135deg, #1a3a72, #3a7bd5);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 0.7rem 1.5rem;
            font-size: 0.95rem;
            font-weight: 600;
            width: 100%;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 15px rgba(58, 123, 213, 0.4);
            transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
        }

        .btn-auth:hover {
            opacity: 0.92;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(58, 123, 213, 0.5);
            color: #fff;
        }

        .btn-auth:active {
            transform: translateY(0);
        }

        /* ——— FOOTER ——— */
        .auth-footer-text {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.78rem;
            color: rgba(255,255,255,0.55);
            position: relative;
            z-index: 10;
        }
    </style>
</head>
<body>

    <div class="auth-card">
        {{-- Brand / Logo --}}
        <div class="auth-brand">
            <div class="brand-icon-wrap">
                <i class="bi bi-bank"></i>
            </div>
            <div class="brand-name">Fin<span>Flow</span></div>
            <div class="brand-tagline">Système de Microfinance</div>
        </div>

        <div class="auth-divider"></div>

        {{-- Flash Messages --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-3 py-2 border-0 rounded-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-3 py-2 border-0 rounded-3" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        {{-- Page Content --}}
        @yield('content')
    </div>

    <p class="auth-footer-text">
        <i class="bi bi-bank me-1"></i> FinFlow &copy; 2025 &mdash; Système de Microfinance
    </p>

    {{-- Bootstrap 5 JS Bundle CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmhN4rRQbbRHVzomJ5sPcgY50Yku" crossorigin="anonymous"></script>

    @yield('scripts')
</body>
</html>
