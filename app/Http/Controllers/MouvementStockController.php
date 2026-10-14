<?php

namespace App\Http\Controllers;

use App\Models\Lot;
use App\Models\MouvementStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MouvementStockController extends Controller
{
    /**
     * Afficher tous les mouvements de stock.
     */
    public function index()
    {
        $mouvements = MouvementStock::with([
            'lot.produit',
            'lot.fournisseur'
        ])->get();

        return response()->json($mouvements);
    }

    /**
     * Ajouter un mouvement de stock
     * et mettre automatiquement à jour la quantité du lot.
     */
    public function store(Request $request)
    {
        $request->validate([
            'lot_id' => 'required|exists:lots,id',
            'type' => 'required|in:ENTREE,SORTIE',
            'quantite' => 'required|integer|min:1',
            'date_mouvement' => 'required|date',
        ]);

        $lot = Lot::findOrFail($request->lot_id);

        // Vérifier le stock disponible pour une sortie
        if (
            $request->type === 'SORTIE' &&
            $request->quantite > $lot->quantite
        ) {
            return response()->json([
                'message' => 'Stock insuffisant',
                'stock_disponible' => $lot->quantite,
                'quantite_demandee' => $request->quantite,
            ], 422);
        }

        $mouvement = DB::transaction(function () use ($request, $lot) {

            // Mise à jour de la quantité du lot
            if ($request->type === 'ENTREE') {
                $lot->quantite += $request->quantite;
            } else {
                $lot->quantite -= $request->quantite;
            }

            $lot->save();

            // Création du mouvement
            return MouvementStock::create([
                'lot_id' => $request->lot_id,
                'type' => $request->type,
                'quantite' => $request->quantite,
                'date_mouvement' => $request->date_mouvement,
            ]);
        });

        return response()->json([
            'message' => 'Mouvement enregistré avec succès',
            'mouvement' => $mouvement->load([
                'lot.produit',
                'lot.fournisseur'
            ]),
            'stock_actuel' => $lot->quantite,
        ], 201);
    }

    /**
     * Afficher un mouvement.
     */
    public function show(string $id)
    {
        $mouvement = MouvementStock::with([
            'lot.produit',
            'lot.fournisseur'
        ])->findOrFail($id);

        return response()->json($mouvement);
    }

    /**
     * Modifier un mouvement.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'lot_id' => 'required|exists:lots,id',
            'type' => 'required|in:ENTREE,SORTIE',
            'quantite' => 'required|integer|min:1',
            'date_mouvement' => 'required|date',
        ]);

        $mouvement = MouvementStock::findOrFail($id);

        return DB::transaction(function () use ($request, $mouvement) {

            // Restaurer l'effet de l'ancien mouvement
            $ancienLot = Lot::findOrFail($mouvement->lot_id);

            if ($mouvement->type === 'ENTREE') {
                $ancienLot->quantite -= $mouvement->quantite;
            } else {
                $ancienLot->quantite += $mouvement->quantite;
            }

            $ancienLot->save();

            // Récupérer le nouveau lot
            $nouveauLot = Lot::findOrFail($request->lot_id);

            // Vérifier le stock pour la nouvelle sortie
            if (
                $request->type === 'SORTIE' &&
                $request->quantite > $nouveauLot->quantite
            ) {
                return response()->json([
                    'message' => 'Stock insuffisant',
                    'stock_disponible' => $nouveauLot->quantite,
                    'quantite_demandee' => $request->quantite,
                ], 422);
            }

            // Appliquer le nouveau mouvement
            if ($request->type === 'ENTREE') {
                $nouveauLot->quantite += $request->quantite;
            } else {
                $nouveauLot->quantite -= $request->quantite;
            }

            $nouveauLot->save();

            $mouvement->update([
                'lot_id' => $request->lot_id,
                'type' => $request->type,
                'quantite' => $request->quantite,
                'date_mouvement' => $request->date_mouvement,
            ]);

            return response()->json([
                'message' => 'Mouvement modifié avec succès',
                'mouvement' => $mouvement->load([
                    'lot.produit',
                    'lot.fournisseur'
                ]),
                'stock_actuel' => $nouveauLot->quantite,
            ]);
        });
    }

    /**
     * Supprimer un mouvement
     * et annuler son effet sur le stock.
     */
    public function destroy(string $id)
    {
        $mouvement = MouvementStock::findOrFail($id);

        DB::transaction(function () use ($mouvement) {

            $lot = Lot::findOrFail($mouvement->lot_id);

            // Annuler l'effet du mouvement
            if ($mouvement->type === 'ENTREE') {
                $lot->quantite -= $mouvement->quantite;
            } else {
                $lot->quantite += $mouvement->quantite;
            }

            $lot->save();

            $mouvement->delete();
        });

        return response()->json([
            'message' => 'Mouvement supprimé et stock rétabli avec succès'
        ]);
    }
}
