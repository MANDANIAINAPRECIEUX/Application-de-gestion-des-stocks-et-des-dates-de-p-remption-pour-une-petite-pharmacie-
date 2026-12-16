<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        // Retire les espaces inutiles avant de comparer les noms
        $request->merge([
            'nom' => trim((string) $request->input('nom')),
        ]);

        $validated = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('produits', 'nom'),
            ],
            'categorie' => 'required|string|max:255',
            'unite' => 'required|string|max:100',
            'prix' => 'required|numeric|min:0',
            'seuil_minimal' => 'required|integer|min:0',
        ], [
            'nom.unique' => 'Un produit avec ce nom existe déjà.',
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

        $request->merge([
            'nom' => trim((string) $request->input('nom')),
        ]);

        $validated = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:255',
                // Ignore le produit en cours de modification
                Rule::unique('produits', 'nom')->ignore($produit->id),
            ],
            'categorie' => 'required|string|max:255',
            'unite' => 'required|string|max:100',
            'prix' => 'required|numeric|min:0',
            'seuil_minimal' => 'required|integer|min:0',
        ], [
            'nom.unique' => 'Un produit avec ce nom existe déjà.',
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
