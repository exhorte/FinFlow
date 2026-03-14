<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Vérifie que l'utilisateur connecté possède l'un des rôles autorisés.
     *
     * Usage dans les routes :
     *   ->middleware('role:admin')
     *   ->middleware('role:admin,agent')
     *
     * @param  string  ...$roles  Rôles autorisés (variadique)
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Non authentifié → page de connexion
        if (! Auth::check()) {
            return redirect('/login')->with('error', 'Veuillez vous connecter pour accéder à cette page.');
        }

        $user = Auth::user();

        // Pas de restriction de rôle précisée → laisser passer
        if (empty($roles)) {
            return $next($request);
        }

        // Vérifier que le rôle de l'utilisateur est dans la liste autorisée
        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Accès refusé. Vous n\'avez pas les droits nécessaires pour accéder à cette page.');
        }

        return $next($request);
    }
}
