<?php

namespace App\Http\Controllers;

use App\Models\Lot;
use Illuminate\Http\Request;

class LotController extends Controller
{
    /**
     * Afficher tous les lots.
     */
    public function index()
    {
        $lots = Lot::with(['produit', 'fournisseur'])->get();

        return response()->json($lots);
    }

    /**
     * Ajouter un lot.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'numero_lot' => 'required|string|max:255',
            'quantite' => 'required|integer|min:0',
            'date_peremption' => 'required|date',
        ]);

        $lot = Lot::create($validated);

        return response()->json(
            $lot->load(['produit', 'fournisseur']),
            201
        );
    }

    /**
     * Afficher un lot.
     */
    public function show(string $id)
    {
        $lot = Lot::with(['produit', 'fournisseur'])->findOrFail($id);

        return response()->json($lot);
    }

    /**
     * Modifier un lot.
     */
    public function update(Request $request, string $id)
    {
        $lot = Lot::findOrFail($id);

        $validated = $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'numero_lot' => 'required|string|max:255',
            'quantite' => 'required|integer|min:0',
            'date_peremption' => 'required|date',
        ]);

        $lot->update($validated);

        return response()->json(
            $lot->load(['produit', 'fournisseur'])
        );
    }

    /**
     * Supprimer un lot.
     */
    public function destroy(string $id)
    {
        $lot = Lot::findOrFail($id);

        $lot->delete();

        return response()->json([
            'message' => 'Lot supprimé avec succès'
        ]);
    }
}
