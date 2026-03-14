<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FinFlow — Système de microfinance moderne pour gérer les membres, prêts et remboursements avec efficacité.">
    <title>FinFlow — Système de Microfinance</title>

    {{-- Bootstrap 5 CSS CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    {{-- Bootstrap Icons CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        :root {
            --blue-dark:  #0d1f4a;
            --blue-mid:   #1a3a72;
            --blue-light: #3a7bd5;
            --accent:     #4a9df8;
            --gold:       #f0c040;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            scroll-behavior: smooth;
            background: #f0f4fb;
            color: #1a2a4a;
        }

        /* ══════════════ NAVBAR ══════════════ */
        .public-navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 64px;
            background: rgba(13, 31, 74, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            padding: 0 2rem;
            z-index: 1000;
        }

        .public-navbar .brand {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: 1px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .public-navbar .brand-icon { color: var(--accent); font-size: 1.7rem; }
        .public-navbar .brand span { color: var(--accent); }

        .public-navbar .nav-cta {
            margin-left: auto;
            background: linear-gradient(135deg, var(--blue-light), var(--accent));
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 0.45rem 1.3rem;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            box-shadow: 0 4px 14px rgba(74, 157, 248, 0.4);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .public-navbar .nav-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(74, 157, 248, 0.55);
            color: #fff;
        }

        /* ══════════════ HERO ══════════════ */
        .hero-section {
            min-height: 100vh;
            padding-top: 64px;
            background: linear-gradient(150deg, var(--blue-dark) 0%, var(--blue-mid) 45%, #1e4f9a 75%, #2a62b8 100%);
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        /* Animated decorative circles */
        .hero-blob {
            position: absolute;
            border-radius: 50%;
            opacity: 0.06;
            animation: float 8s ease-in-out infinite;
        }
        .hero-blob-1 { width: 700px; height: 700px; background: #fff; top: -200px; right: -200px; animation-delay: 0s; }
        .hero-blob-2 { width: 450px; height: 450px; background: var(--accent); bottom: -100px; left: -100px; animation-delay: 2s; }
        .hero-blob-3 { width: 250px; height: 250px; background: var(--gold); top: 50%; left: 40%; animation-delay: 4s; opacity: 0.04; }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50%       { transform: translateY(-25px) scale(1.03); }
        }

        .hero-content {
            position: relative;
            z-index: 5;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(74, 157, 248, 0.18);
            border: 1px solid rgba(74, 157, 248, 0.35);
            color: var(--accent);
            border-radius: 50px;
            padding: 0.35rem 1rem;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 1.5rem;
            animation: fadeInDown 0.5s ease both;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-15px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .hero-title {
            font-size: clamp(2.4rem, 5vw, 3.8rem);
            font-weight: 900;
            color: #fff;
            line-height: 1.1;
            margin-bottom: 1.25rem;
            animation: fadeInDown 0.6s 0.1s ease both;
        }

        .hero-title .highlight {
            background: linear-gradient(90deg, var(--accent), var(--gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-description {
            font-size: 1.08rem;
            color: rgba(255,255,255,0.72);
            line-height: 1.75;
            margin-bottom: 2.25rem;
            max-width: 520px;
            animation: fadeInDown 0.6s 0.2s ease both;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            animation: fadeInDown 0.6s 0.3s ease both;
        }

        .btn-hero-primary {
            background: linear-gradient(135deg, var(--blue-light), var(--accent));
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 0.85rem 2rem;
            font-size: 1rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            box-shadow: 0 6px 24px rgba(74, 157, 248, 0.5);
            transition: transform 0.25s, box-shadow 0.25s;
        }

        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(74, 157, 248, 0.65);
            color: #fff;
        }

        .btn-hero-outline {
            color: rgba(255,255,255,0.85);
            border: 1.5px solid rgba(255,255,255,0.3);
            border-radius: 50px;
            padding: 0.85rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(6px);
            transition: background 0.2s, border-color 0.2s, transform 0.2s;
        }

        .btn-hero-outline:hover {
            background: rgba(255,255,255,0.14);
            border-color: rgba(255,255,255,0.5);
            color: #fff;
            transform: translateY(-2px);
        }

        /* ——— Hero stats ——— */
        .hero-stats {
            margin-top: 3.5rem;
            display: flex;
            gap: 2.5rem;
            flex-wrap: wrap;
            animation: fadeInDown 0.6s 0.4s ease both;
        }

        .hero-stat { color: rgba(255,255,255,0.85); }
        .hero-stat .stat-value {
            font-size: 1.9rem;
            font-weight: 800;
            color: #fff;
            line-height: 1;
        }
        .hero-stat .stat-label {
            font-size: 0.78rem;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: 0.2rem;
        }

        /* ——— Hero visual (right side) ——— */
        .hero-visual {
            position: relative;
            z-index: 5;
            animation: fadeInDown 0.7s 0.35s ease both;
        }

        .hero-card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            transition: transform 0.3s;
        }

        .hero-card:hover { transform: translateY(-4px); }

        .hero-card .card-label {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.75rem;
        }

        .hero-card .card-amount {
            font-size: 1.7rem;
            font-weight: 800;
            color: #fff;
        }

        .hero-card .card-sub {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.55);
            margin-top: 0.25rem;
        }

        .progress-custom {
            height: 6px;
            border-radius: 3px;
            background: rgba(255,255,255,0.1);
            margin-top: 1rem;
        }

        .progress-custom .progress-bar {
            border-radius: 3px;
            background: linear-gradient(90deg, var(--blue-light), var(--accent));
        }

        /* ══════════════ FEATURES ══════════════ */
        .features-section {
            padding: 5rem 0;
            background: #f0f4fb;
        }

        .section-badge {
            display: inline-block;
            background: linear-gradient(135deg, #e8f0fe, #c8d8fc);
            color: var(--blue-mid);
            border-radius: 50px;
            padding: 0.3rem 1rem;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 0.85rem;
        }

        .section-title {
            font-size: clamp(1.7rem, 3vw, 2.4rem);
            font-weight: 800;
            color: var(--blue-dark);
            line-height: 1.2;
        }

        .feature-card {
            background: #fff;
            border-radius: 18px;
            padding: 2rem 1.6rem;
            box-shadow: 0 4px 20px rgba(30, 60, 120, 0.07);
            border: 1px solid #e8edf8;
            height: 100%;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 36px rgba(30, 60, 120, 0.13);
        }

        .feature-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.25rem;
        }

        .feature-card h5 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--blue-dark);
            margin-bottom: 0.6rem;
        }

        .feature-card p {
            font-size: 0.87rem;
            color: #5a6a8a;
            line-height: 1.65;
            margin: 0;
        }

        /* ══════════════ CTA SECTION ══════════════ */
        .cta-section {
            background: linear-gradient(135deg, var(--blue-dark), var(--blue-mid), #2a62b8);
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
            top: -150px; right: -100px;
        }

        .cta-section::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
            bottom: -100px; left: -80px;
        }

        /* ══════════════ FOOTER ══════════════ */
        .public-footer {
            background: var(--blue-dark);
            color: rgba(255,255,255,0.5);
            padding: 2rem;
            text-align: center;
            font-size: 0.83rem;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

        .public-footer strong { color: rgba(255,255,255,0.85); }
    </style>
</head>
<body>

    {{-- ══════════════ NAVBAR ══════════════ --}}
    <nav class="public-navbar">
        <a href="{{ url('/') }}" class="brand" aria-label="FinFlow accueil">
            <i class="bi bi-bank brand-icon"></i>
            Fin<span>Flow</span>
        </a>
        <a href="{{ route('login') }}" class="nav-cta" id="cta-nav-login">
            <i class="bi bi-box-arrow-in-right"></i> Se connecter
        </a>
    </nav>

    {{-- ══════════════ HERO ══════════════ --}}
    <section class="hero-section" id="accueil">
        <div class="hero-blob hero-blob-1"></div>
        <div class="hero-blob hero-blob-2"></div>
        <div class="hero-blob hero-blob-3"></div>

        <div class="container">
            <div class="row align-items-center g-5">

                {{-- Left — Text --}}
                <div class="col-lg-6 hero-content">
                    <div class="hero-badge">
                        <i class="bi bi-award-fill"></i>
                        Plateforme de Microfinance
                    </div>

                    <h1 class="hero-title">
                        Gérez votre<br>
                        institution avec<br>
                        <span class="highlight">FinFlow</span>
                    </h1>

                    <p class="hero-description">
                        FinFlow est un système intégré de microfinance conçu pour simplifier la gestion
                        des membres, des prêts, des remboursements et des rapports financiers —
                        le tout dans une interface intuitive et sécurisée.
                    </p>

                    <div class="hero-actions">
                        <a href="{{ route('login') }}" class="btn-hero-primary" id="cta-hero-login">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Se connecter
                        </a>
                        <a href="#fonctionnalites" class="btn-hero-outline">
                            <i class="bi bi-grid-3x3-gap"></i>
                            Fonctionnalités
                        </a>
                    </div>

                    <div class="hero-stats">
                        <div class="hero-stat">
                            <div class="stat-value">100%</div>
                            <div class="stat-label">Sécurisé</div>
                        </div>
                        <div class="hero-stat">
                            <div class="stat-value">∞</div>
                            <div class="stat-label">Membres</div>
                        </div>
                        <div class="hero-stat">
                            <div class="stat-value">24/7</div>
                            <div class="stat-label">Disponible</div>
                        </div>
                    </div>
                </div>

                {{-- Right — Dashboard preview cards --}}
                <div class="col-lg-6 hero-visual">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="hero-card">
                                <div class="card-label"><i class="bi bi-cash-coin me-1"></i> Portefeuille de Prêts</div>
                                <div class="card-amount">24 850 000 FCFA</div>
                                <div class="card-sub">↑ 12,4% ce mois</div>
                                <div class="progress-custom">
                                    <div class="progress-bar" style="width: 72%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="hero-card">
                                <div class="card-label"><i class="bi bi-people-fill me-1"></i> Membres</div>
                                <div class="card-amount">1 248</div>
                                <div class="card-sub">Actifs ce mois</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="hero-card">
                                <div class="card-label"><i class="bi bi-arrow-repeat me-1"></i> Remb.</div>
                                <div class="card-amount">98,3%</div>
                                <div class="card-sub">Taux de remb.</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ══════════════ FONCTIONNALITÉS ══════════════ --}}
    <section class="features-section" id="fonctionnalites">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-badge">Fonctionnalités</span>
                <h2 class="section-title">Tout ce dont vous avez besoin</h2>
                <p class="text-muted mt-2" style="max-width:520px; margin: 0 auto; font-size:0.95rem;">
                    FinFlow regroupe tous les outils essentiels à la gestion d'une institution de microfinance.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon" style="background:#e8f0fe;">
                            <i class="bi bi-people-fill text-primary fs-4"></i>
                        </div>
                        <h5>Gestion des Membres</h5>
                        <p>Enregistrez et gérez facilement tous vos membres avec leur profil complet, statut et historique.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon" style="background:#e8fef0;">
                            <i class="bi bi-cash-coin" style="color:#1a9c5b; font-size:1.5rem;"></i>
                        </div>
                        <h5>Gestion des Prêts</h5>
                        <p>Créez, approuvez et suivez les demandes de prêts avec calcul automatique des intérêts.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon" style="background:#fff8e8;">
                            <i class="bi bi-arrow-repeat" style="color:#c27c00; font-size:1.5rem;"></i>
                        </div>
                        <h5>Remboursements</h5>
                        <p>Enregistrez les remboursements, générez les échéanciers et suivez les paiements en temps réel.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon" style="background:#fee8f5;">
                            <i class="bi bi-box-seam-fill" style="color:#b01a77; font-size:1.5rem;"></i>
                        </div>
                        <h5>Produits Financiers</h5>
                        <p>Configurez différents produits de prêts avec des taux et conditions personnalisables.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon" style="background:#e8f8fe;">
                            <i class="bi bi-bar-chart-fill" style="color:#0a7bc4; font-size:1.5rem;"></i>
                        </div>
                        <h5>Rapports & Analyses</h5>
                        <p>Générez des rapports financiers détaillés et des tableaux de bord pour vos décisions.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon" style="background:#f0e8fe;">
                            <i class="bi bi-shield-lock-fill" style="color:#6b2fd9; font-size:1.5rem;"></i>
                        </div>
                        <h5>Sécurité & Rôles</h5>
                        <p>Gérez les accès utilisateurs avec des rôles et permissions précis pour protéger vos données.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════ CTA ══════════════ --}}
    <section class="cta-section">
        <div class="container text-center" style="position:relative; z-index:5;">
            <h2 style="font-size:clamp(1.8rem,3.5vw,2.8rem); font-weight:800; color:#fff; margin-bottom:1rem;">
                Prêt à démarrer ?
            </h2>
            <p style="color:rgba(255,255,255,0.65); font-size:1rem; max-width:480px; margin:0 auto 2rem;">
                Accédez dès maintenant à votre espace de gestion FinFlow et pilotez votre institution avec efficacité.
            </p>
            <a href="{{ route('login') }}" class="btn-hero-primary d-inline-flex" style="font-size:1.05rem;" id="cta-footer-login">
                <i class="bi bi-box-arrow-in-right"></i>
                Se connecter maintenant
            </a>
        </div>
    </section>

    {{-- ══════════════ FOOTER ══════════════ --}}
    <footer class="public-footer">
        <p class="mb-0">
            <i class="bi bi-bank me-1"></i>
            <strong>FinFlow</strong> &copy; 2025 &mdash; Système de Microfinance.
            Tous droits réservés.
        </p>
    </footer>

    {{-- Bootstrap 5 JS Bundle CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmhN4rRQbbRHVzomJ5sPcgY50Yku" crossorigin="anonymous"></script>

    <script>
        // Smooth scroll pour les ancres internes
        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>
