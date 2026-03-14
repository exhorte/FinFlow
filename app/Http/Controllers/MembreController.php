<?php

namespace App\Http\Controllers;

use App\Http\Requests\MembreRequest;
use App\Models\Membre;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MembreController extends Controller
{
    // ══════════════════════════════════════════
    //  INDEX — Liste paginée + recherche + filtre
    // ══════════════════════════════════════════

    public function index(Request $request)
    {
        $query = Membre::with('agent')->latest();

        // Recherche full-text sur plusieurs colonnes
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%")
                  ->orWhere('numero_membre', 'like', "%{$search}%");
            });
        }

        // Filtre par statut
        if ($statut = $request->get('statut')) {
            $query->where('statut', $statut);
        }

        $membres = $query->paginate(15)->withQueryString();

        return view('membres.index', compact('membres'));
    }

    // ══════════════════════════════════════════
    //  CREATE — Formulaire de création
    // ══════════════════════════════════════════

    public function create()
    {
        $agents = User::whereIn('role', ['agent', 'admin'])
                      ->where('is_active', true)
                      ->orderBy('name')
                      ->get();

        return view('membres.create', compact('agents'));
    }

    // ══════════════════════════════════════════
    //  STORE — Sauvegarde du nouveau membre
    // ══════════════════════════════════════════

    public function store(MembreRequest $request)
    {
        $data = $request->validated();

        // Upload de la photo
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('membres', 'public');
        }

        Membre::create($data);

        return redirect()->route('membres.index')
            ->with('success', 'Membre créé avec succès.');
    }

    // ══════════════════════════════════════════
    //  SHOW — Détail d'un membre
    // ══════════════════════════════════════════

    public function show(Membre $membre)
    {
        $membre->load(['agent', 'user', 'prets.produit']);

        $stats = [
            'total_prets'   => $membre->prets->count(),
            'prets_actifs'  => $membre->prets
                ->whereIn('statut', ['decaisse', 'en_cours', 'en_retard'])
                ->count(),
            'prets_soldes'  => $membre->prets
                ->where('statut', 'solde')
                ->count(),
            'encours_total' => $membre->prets
                ->whereIn('statut', ['decaisse', 'en_cours', 'en_retard'])
                ->sum('montant_approuve'),
        ];

        return view('membres.show', compact('membre', 'stats'));
    }

    // ══════════════════════════════════════════
    //  EDIT — Formulaire d'édition
    // ══════════════════════════════════════════

    public function edit(Membre $membre)
    {
        $agents = User::whereIn('role', ['agent', 'admin'])
                      ->where('is_active', true)
                      ->orderBy('name')
                      ->get();

        return view('membres.edit', compact('membre', 'agents'));
    }

    // ══════════════════════════════════════════
    //  UPDATE — Mise à jour du membre
    // ══════════════════════════════════════════

    public function update(MembreRequest $request, Membre $membre)
    {
        $data = $request->validated();

        // Traitement de la nouvelle photo
        if ($request->hasFile('photo')) {
            // Suppression de l'ancienne photo
            if ($membre->photo) {
                Storage::disk('public')->delete($membre->photo);
            }
            $data['photo'] = $request->file('photo')
                ->store('membres', 'public');
        } else {
            unset($data['photo']); // Conserver la photo existante
        }

        $membre->update($data);

        return redirect()->route('membres.show', $membre)
            ->with('success', 'Membre mis à jour avec succès.');
    }

    // ══════════════════════════════════════════
    //  DESTROY — Suppression du membre
    // ══════════════════════════════════════════

    public function destroy(Membre $membre)
    {
        // Vérification prêts actifs
        $pretsActifs = $membre->prets()
            ->whereIn('statut', ['decaisse', 'en_cours', 'en_retard', 'approuve'])
            ->count();

        if ($pretsActifs > 0) {
            return back()->with(
                'error',
                "Impossible de supprimer ce membre : il possède {$pretsActifs} prêt(s) actif(s)."
            );
        }

        // Suppression de la photo
        if ($membre->photo) {
            Storage::disk('public')->delete($membre->photo);
        }

        $membre->delete();

        return redirect()->route('membres.index')
            ->with('success', 'Membre supprimé avec succès.');
    }
}
