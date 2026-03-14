<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès Refusé - FinFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8f9fc; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .error-card { max-width: 500px; padding: 3rem; text-align: center; background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .error-icon { font-size: 5rem; color: #dc3545; margin-bottom: 1.5rem; }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon"><i class="bi bi-shield-lock-fill"></i></div>
        <h1 class="fw-bold mb-3" style="color:#1F3864;">Accès Refusé</h1>
        <p class="text-muted mb-4">Désolé, vous n'avez pas les permissions nécessaires pour accéder à cette page.</p>
        <a href="{{ url('/dashboard') }}" class="btn btn-primary rounded-pill px-5 shadow-sm">
            <i class="bi bi-house-door me-1"></i> Retour au Tableau de Bord
        </a>
    </div>
</body>
</html>
