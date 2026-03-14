<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ══════════════════════════════════════════
    //  AFFICHAGE DU FORMULAIRE DE CONNEXION
    // ══════════════════════════════════════════

    /**
     * Affiche la page de connexion.
     * Redirige vers le tableau de bord si déjà connecté.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        return view('auth.login');
    }

    // ══════════════════════════════════════════
    //  TRAITEMENT DE LA CONNEXION
    // ══════════════════════════════════════════

    /**
     * Traite la soumission du formulaire de connexion.
     */
    public function login(Request $request)
    {
        // Validation des champs
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'L\'adresse e-mail est obligatoire.',
            'email.email'       => 'Veuillez saisir une adresse e-mail valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        // Tentative d'authentification
        if (Auth::attempt($credentials, $remember)) {

            // Vérifier que le compte est actif
            if (! Auth::user()->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Votre compte a été désactivé. Contactez l\'administrateur.',
                ])->withInput($request->only('email'));
            }

            // Régénérer la session pour éviter la fixation de session
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        // Échec de l'authentification
        return back()
            ->withErrors(['email' => 'Identifiants incorrects. Vérifiez votre e-mail et mot de passe.'])
            ->withInput($request->only('email'));
    }

    // ══════════════════════════════════════════
    //  DÉCONNEXION
    // ══════════════════════════════════════════

    /**
     * Déconnecte l'utilisateur et invalide la session.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Vous avez été déconnecté avec succès.');
    }
}
