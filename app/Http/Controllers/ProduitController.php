<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    /**
     * Afficher la liste des produits.
     */
    public function index()
    {
        $produits = Produit::with('lots')->get();

        return response()->json($produits);
    }

    /**
     * Afficher un produit.
     */
    public function show(string $id)
    {
        $produit = Produit::with('lots')->findOrFail($id);

        return response()->json($produit);
    }

    /**
     * Ajouter un produit.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'categorie' => 'required|string|max:255',
            'unite' => 'required|string|max:100',
            'prix' => 'required|numeric|min:0',
            'seuil_minimal' => 'required|integer|min:0',
        ]);

        $produit = Produit::create($validated);

        return response()->json([
            'message' => 'Produit ajouté avec succès',
            'produit' => $produit,
        ], 201);
    }

    /**
     * Modifier un produit.
     */
    public function update(Request $request, string $id)
    {
        $produit = Produit::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'categorie' => 'required|string|max:255',
            'unite' => 'required|string|max:100',
            'prix' => 'required|numeric|min:0',
            'seuil_minimal' => 'required|integer|min:0',
        ]);

        $produit->update($validated);

        return response()->json([
            'message' => 'Produit modifié avec succès',
            'produit' => $produit,
        ]);
    }

    /**
     * Supprimer un produit.
     */
    public function destroy(string $id)
    {
        $produit = Produit::findOrFail($id);

        $produit->delete();

        return response()->json([
            'message' => 'Produit supprimé avec succès',
        ]);
    }
}
