<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProduitRequest;
use App\Models\ProduitFinancier;
use Illuminate\Http\Request;

class ProduitFinancierController extends Controller
{
    /**
     * Liste tous les produits + nombre de prêts actifs par produit.
     */
    public function index()
    {
        $produits = ProduitFinancier::withCount(['prets as prets_actifs_count' => function ($query) {
            $query->whereIn('statut', ['en_cours', 'en_retard', 'decaisse']);
        }])->latest()->paginate(10);

        return view('produits.index', compact('produits'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        return view('produits.create');
    }

    /**
     * Enregistre un nouveau produit.
     */
    public function store(ProduitRequest $request)
    {
        ProduitFinancier::create($request->validated());

        return redirect()->route('produits.index')
            ->with('success', 'Produit financier créé avec succès.');
    }

    /**
     * Formulaire d'édition.
     */
    public function edit($id)
    {
        $produit = ProduitFinancier::findOrFail($id);
        return view('produits.edit', compact('produit'));
    }

    /**
     * Met à jour le produit.
     */
    public function update(ProduitRequest $request, $id)
    {
        $produit = ProduitFinancier::findOrFail($id);
        $produit->update($request->validated());

        return redirect()->route('produits.index')
            ->with('success', 'Produit financier mis à jour.');
    }

    /**
     * Supprime le produit si aucun prêt actif n'y est lié.
     */
    public function destroy($id)
    {
        $produit = ProduitFinancier::findOrFail($id);

        if ($produit->prets()->whereIn('statut', ['en_cours', 'en_retard', 'decaisse'])->exists()) {
            return back()->with('error', 'Impossible de supprimer ce produit car il possède des prêts actifs.');
        }

        $produit->delete();

        return redirect()->route('produits.index')
            ->with('success', 'Produit financier supprimé.');
    }

    /**
     * Active/Désactive un produit.
     */
    public function toggle($id)
    {
        $produit = ProduitFinancier::findOrFail($id);
        $produit->is_actif = !$produit->is_actif;
        $produit->save();

        $status = $produit->is_actif ? 'activé' : 'désactivé';
        return back()->with('success', "Le produit \"{$produit->nom}\" a été {$status}.");
    }
}
