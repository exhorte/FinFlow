@extends('layouts.app')

@section('title', 'Gestion des Utilisateurs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0" style="color:#1F3864;">
            <i class="bi bi-people me-2 text-primary"></i>Utilisateurs du système
        </h1>
        <p class="text-muted small mb-0">Comptes admin, agents de crédit et accès membres</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
        <i class="bi bi-person-plus me-1"></i> Nouvel utilisateur
    </a>
</div>

{{-- Filtres par Rôle (Tabs) --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:15px;">
    <div class="card-body p-0">
        <ul class="nav nav-pills nav-fill p-2 bg-light" style="border-radius:15px;">
            <li class="nav-item">
                <a class="nav-link {{ !request('role') ? 'active fw-bold' : '' }}" href="{{ route('users.index') }}">
                    Tous <span class="badge ms-1 {{ !request('role') ? 'bg-white text-primary' : 'bg-secondary' }}">{{ \App\Models\User::count() }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('role') == 'admin' ? 'active fw-bold' : '' }}" href="{{ route('users.index', ['role' => 'admin']) }}">
                    Administrateurs
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('role') == 'agent' ? 'active fw-bold' : '' }}" href="{{ route('users.index', ['role' => 'agent']) }}">
                    Agents
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('role') == 'membre' ? 'active fw-bold' : '' }}" href="{{ route('users.index', ['role' => 'membre']) }}">
                    Membres
                </a>
            </li>
        </ul>
    </div>
</div>

{{-- Tableau des Utilisateurs --}}
<div class="card border-0 shadow-sm" style="border-radius:20px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 border-0 text-uppercase small fw-bold text-muted py-3">Utilisateur</th>
                        <th class="border-0 text-uppercase small fw-bold text-muted py-3">Rôle</th>
                        <th class="border-0 text-uppercase small fw-bold text-muted py-3">Téléphone</th>
                        <th class="border-0 text-uppercase small fw-bold text-muted py-3">Statut</th>
                        <th class="border-0 text-uppercase small fw-bold text-muted py-3 text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center">
                        @php
                            $avatarColor = match($user->role) {
                                'admin' => '#dc3545',
                                'agent' => '#0d6efd',
                                'membre' => '#198754',
                                default => '#6c757d'
                            };
                        @endphp
                        <div class="avatar-circle me-3" style="width:40px;height:40px;font-size:1rem; background-color: {{ $avatarColor }};">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $user->name }}</div>
                                    <div class="text-muted small">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @php
                                $badgeClass = [
                                    'admin' => 'bg-danger-subtle text-danger border-danger',
                                    'agent' => 'bg-primary-subtle text-primary border-primary',
                                    'membre' => 'bg-success-subtle text-success border-success'
                                ][$user->role] ?? 'bg-secondary-subtle text-secondary';
                            @endphp
                            <span class="badge border {{ $badgeClass }} rounded-pill px-3 py-2 text-capitalize">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td>{{ $user->phone ?: '—' }}</td>
                        <td>
                            @if($user->is_active)
                                <span class="badge bg-success rounded-pill px-2">Actif</span>
                            @else
                                <span class="badge bg-danger rounded-pill px-2">Inactif</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:12px;">
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('users.edit', $user->getKey()) }}">
                                            <i class="bi bi-pencil text-primary"></i> Modifier
                                        </a>
                                    </li>
                                    <li>
                                        <form action="{{ route('users.toggle', $user->getKey()) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="dropdown-item d-flex align-items-center gap-2">
                                                @if($user->is_active)
                                                    <i class="bi bi-person-x text-danger"></i> Désactiver
                                                @else
                                                    <i class="bi bi-person-check text-success"></i> Activer
                                                @endif
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <form action="{{ route('users.reset-password', $user->getKey()) }}" method="POST" onsubmit="return confirm('Générer un nouveau mot de passe pour cet utilisateur ?')">
                                            @csrf
                                            <button type="submit" class="dropdown-item d-flex align-items-center gap-2">
                                                <i class="bi bi-key text-warning"></i> Reset Password
                                            </button>
                                        </form>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('users.destroy', $user->getKey()) }}" method="POST" onsubmit="return confirm('Supprimer cet utilisateur définitivement ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger">
                                                <i class="bi bi-trash"></i> Supprimer
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted italic">
                            Aucun utilisateur trouvé.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection
