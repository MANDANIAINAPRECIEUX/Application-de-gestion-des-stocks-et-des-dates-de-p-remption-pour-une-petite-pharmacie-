<?php

namespace App\Http\Controllers;

use App\Models\Lot;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        $request->merge([
            'numero_lot' => trim((string) $request->input('numero_lot')),
        ]);

        $validated = $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'numero_lot' => [
                'required',
                'string',
                'max:255',
                // Un même numéro de lot ne peut pas être enregistré deux fois
                // pour le même produit et le même fournisseur
                Rule::unique('lots', 'numero_lot')
                    ->where('produit_id', $request->input('produit_id'))
                    ->where('fournisseur_id', $request->input('fournisseur_id')),
            ],
            'quantite' => 'required|integer|min:0',
            'date_peremption' => 'required|date',
        ], [
            'numero_lot.unique' => 'Un lot avec ce numéro existe déjà pour ce produit et ce fournisseur.',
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

        $request->merge([
            'numero_lot' => trim((string) $request->input('numero_lot')),
        ]);

        $validated = $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'numero_lot' => [
                'required',
                'string',
                'max:255',
                Rule::unique('lots', 'numero_lot')
                    ->where('produit_id', $request->input('produit_id'))
                    ->where('fournisseur_id', $request->input('fournisseur_id'))
                    ->ignore($lot->id),
            ],
            'quantite' => 'required|integer|min:0',
            'date_peremption' => 'required|date',
        ], [
            'numero_lot.unique' => 'Un lot avec ce numéro existe déjà pour ce produit et ce fournisseur.',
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
