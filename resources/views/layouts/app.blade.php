<!DOCTYPE html>
<html lang="fr" class="text-dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — FinFlow</title>
    
    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- Bootstrap 5 CSS CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Bootstrap Icons CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1F3864;
            --sidebar-hover: rgba(255,255,255,0.1);
            --sidebar-active: #2d4e86;
            --primary-finflow: #1F3864;
            --accent-finflow: #FFC107;
            --bg-finflow: #F4F7FE;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-finflow);
            color: #2D3748;
            overflow-x: hidden;
        }

        /* ——— SIDEBAR ——— */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background-color: var(--sidebar-bg);
            color: #fff;
            z-index: 1045;
            transition: transform 0.3s ease;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }

        .sidebar-brand {
            padding: 1.5rem;
            font-size: 1.4rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(0,0,0,0.15);
        }

        .sidebar-nav {
            list-style: none;
            padding: 1rem 0;
            margin: 0;
        }

        .sidebar-item {
            margin: 2px 12px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 15px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .sidebar-link:hover {
            background-color: var(--sidebar-hover);
            color: #fff;
        }

        .sidebar-link.active {
            background-color: var(--sidebar-active);
            color: #fff;
            border-left: 4px solid var(--accent-finflow);
        }

        .sidebar-section {
            padding: 1.5rem 1.5rem 0.5rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.4);
            font-weight: 700;
        }

        /* Submenu */
        .sidebar-submenu {
            background: rgba(0,0,0,0.2);
            border-radius: 8px;
            margin-top: 5px;
            padding: 5px 0;
        }

        /* ——— TOP NAVBAR ——— */
        .top-navbar {
            height: 70px;
            background: #fff;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            z-index: 1040;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            transition: left 0.3s ease;
        }

        /* ——— MAIN CONTENT ——— */
        .main-content {
            margin-left: var(--sidebar-width);
            padding-top: 90px;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
            padding-bottom: 2rem;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* ——— MOBILE ——— */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .top-navbar { left: 0; }
            .main-content { margin-left: 0; }
        }

        /* Utility */
        .bg-cyan { background-color: #00bcd4; }
        .text-cyan { color: #00bcd4; }
    </style>
</head>
<body>

    @php
        $user = auth()->user();
        $prets_en_attente_count = \App\Models\Pret::where('statut', 'en_attente')->count();
    @endphp

    {{-- SIDEBAR (Desktop) --}}
    <aside class="sidebar d-none d-lg-block" id="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-bank2 text-warning"></i>
            <span>FINFLOW</span>
        </div>
        
        <nav>
            <div class="sidebar-section">Menu Principal</div>
            <div class="sidebar-item">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Tableau de Bord</span>
                </a>
            </div>

            <div class="sidebar-item">
                <a href="{{ route('membres.index') }}" class="sidebar-link {{ request()->routeIs('membres.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Membres</span>
                </a>
            </div>

            <div class="sidebar-item">
                <a class="sidebar-link {{ request()->is('prets*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#collapsePrets" role="button" aria-expanded="false">
                    <i class="bi bi-cash-coin"></i>
                    <span>Prêts</span>
                    <i class="bi bi-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ request()->is('prets*') ? 'show' : '' }}" id="collapsePrets">
                    <div class="sidebar-submenu">
                        <a href="{{ route('prets.index') }}" class="sidebar-link py-1 {{ request()->routeIs('prets.index') ? 'text-white' : '' }}">Toutes les demandes</a>
                        <a href="{{ route('prets.create') }}" class="sidebar-link py-1 {{ request()->routeIs('prets.create') ? 'text-white' : '' }}">Nouveau prêt</a>
                        <a href="{{ route('prets.index', ['statut' => 'en_attente']) }}" class="sidebar-link py-1 d-flex justify-content-between">
                            En attente 
                            @if($prets_en_attente_count > 0)
                                <span class="badge bg-danger rounded-pill">{{ $prets_en_attente_count }}</span>
                            @endif
                        </a>
                        <a href="{{ route('prets.index', ['statut' => 'en_retard']) }}" class="sidebar-link py-1">En retard</a>
                    </div>
                </div>
            </div>

            <div class="sidebar-item">
                <a href="{{ route('remboursements.index') }}" class="sidebar-link {{ request()->routeIs('remboursements.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-repeat"></i>
                    <span>Remboursements</span>
                </a>
            </div>

            @if($user && $user->isAdmin())
            <div class="sidebar-section">Administration</div>
            <div class="sidebar-item">
                <a href="{{ route('produits.index') }}" class="sidebar-link {{ request()->routeIs('produits.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Produits</span>
                </a>
            </div>
            <div class="sidebar-item">
                <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i>
                    <span>Utilisateurs</span>
                </a>
            </div>
            <div class="sidebar-item">
                <a href="{{ route('rapports.index') }}" class="sidebar-link {{ request()->routeIs('rapports.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-fill"></i>
                    <span>Rapports</span>
                </a>
            </div>
            @endif
        </nav>
    </aside>

    {{-- OFF CANVAS SIDEBAR (Mobile) --}}
    <div class="offcanvas offcanvas-start bg-finflow border-0" tabindex="-1" id="mobileSidebar" style="background-color: var(--sidebar-bg);">
        <div class="offcanvas-header text-white border-bottom border-white border-opacity-10">
            <h5 class="offcanvas-title fw-bold">FINFLOW</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
             <nav>
                <div class="sidebar-nav">
                    <div class="sidebar-item"><a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2-fill"></i> Table de bord</a></div>
                    <div class="sidebar-item">
                        <a href="{{ route('membres.index') }}" class="sidebar-link {{ request()->routeIs('membres.*') ? 'active' : '' }}">
                            <i class="bi bi-people-fill"></i> Membres
                        </a>
                    </div>
                </div>
             </nav>
        </div>
    </div>

    {{-- TOP NAVBAR --}}
    <header class="top-navbar">
        <div class="d-flex align-items-center">
            <button class="btn btn-light d-lg-none me-3 rounded-circle" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                <i class="bi bi-list fs-4"></i>
            </button>
            <h5 class="mb-0 fw-bold d-none d-md-block text-muted">@yield('title')</h5>
        </div>

        <div class="d-flex align-items-center gap-3">
            {{-- Notification Prêts en attente --}}
            @if($user && $prets_en_attente_count > 0 && $user->isAdmin())
            <a href="{{ route('prets.index', ['statut' => 'en_attente']) }}" class="btn btn-light rounded-circle position-relative">
                <i class="bi bi-bell-fill text-muted"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                    {{ $prets_en_attente_count }}
                </span>
            </a>
            @endif

            {{-- User Info Dropdown Corrected --}}
            @if($user)
            <div class="dropdown">
                <button class="btn dropdown-toggle d-flex align-items-center gap-2" 
                        type="button" 
                        id="userDropdown"
                        data-bs-toggle="dropdown" 
                        aria-expanded="false"
                        style="background: #f8f9fa; border: 1px solid #eee; border-radius: 50px; padding: 5px 15px;">
                    <span style='width:32px;height:32px;border-radius:50%;background:rgba(31,56,100,0.1);display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;color:#1F3864;'>
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                    <div class="text-start d-none d-sm-block">
                        <div class="fw-bold small lh-1 text-dark">{{ $user->name }}</div>
                        <span class="text-muted" style="font-size: 0.7rem; font-weight: 500;">
                            {{ strtoupper($user->role) }}
                        </span>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-2" 
                    aria-labelledby="userDropdown"
                    style="border-radius:12px; min-width:200px; padding: 10px;">
                    <li>
                        <a class="dropdown-item py-2 rounded-3" href="{{ route('profil') }}">
                            <i class="bi bi-person-circle me-2"></i> Mon profil
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 text-danger rounded-3">
                                <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
            @endif
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main class="main-content">
        {{-- Flash Messages --}}
        @if(session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif
        @if(session('error'))
            <x-alert type="error" :message="session('error')" />
        @endif
        @if(session('warning'))
            <x-alert type="warning" :message="session('warning')" />
        @endif

        @yield('content')
    </main>

    {{-- Bootstrap 5 JS Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')
</body>
</html>
