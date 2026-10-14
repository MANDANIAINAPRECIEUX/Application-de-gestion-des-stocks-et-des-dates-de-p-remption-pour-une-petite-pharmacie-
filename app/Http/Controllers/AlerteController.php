<?php

namespace App\Http\Controllers;

use App\Models\Lot;
use Carbon\Carbon;

class AlerteController extends Controller
{
    /**
     * Afficher toutes les alertes de stock et de péremption.
     */
    public function index()
    {
        $alertes = [];

        /*
        |--------------------------------------------------------------------------
        | 1. Alerte stock faible
        |--------------------------------------------------------------------------
        */

        $lotsStockFaible = Lot::with(['produit', 'fournisseur'])
            ->whereHas('produit')
            ->get()
            ->filter(function ($lot) {
                return $lot->quantite <= $lot->produit->seuil_minimal;
            });

        foreach ($lotsStockFaible as $lot) {
            $alertes[] = [
                'type' => 'STOCK_FAIBLE',
                'niveau' => 'WARNING',

                'message' => 'Stock faible pour le produit ' . $lot->produit->nom,

                'lot_id' => $lot->id,
                'produit_id' => $lot->produit->id,
                'produit' => $lot->produit->nom,

                'fournisseur_id' => $lot->fournisseur?->id,
                'fournisseur' => $lot->fournisseur?->nom,

                'numero_lot' => $lot->numero_lot,
                'quantite_actuelle' => $lot->quantite,
                'seuil_minimal' => $lot->produit->seuil_minimal,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Alertes de péremption
        |--------------------------------------------------------------------------
        */

        $aujourdhui = Carbon::today();

        // Alerte pour les 30 prochains jours
        $dateLimite = $aujourdhui->copy()->addDays(30);

        $lots = Lot::with(['produit', 'fournisseur'])
            ->whereHas('produit')
            ->get();

        foreach ($lots as $lot) {

            /*
            |--------------------------------------------------------------------------
            | Vérification de la date de péremption
            |--------------------------------------------------------------------------
            */

            $datePeremption = Carbon::parse($lot->date_peremption);

            /*
            |--------------------------------------------------------------------------
            | 2.1 Produit déjà périmé
            |--------------------------------------------------------------------------
            */

            if ($datePeremption->lt($aujourdhui)) {

                $joursDepuisPeremption = $datePeremption->diffInDays(
                    $aujourdhui
                );

                $alertes[] = [
                    'type' => 'PRODUIT_PERIME',
                    'niveau' => 'DANGER',

                    'message' => 'Le lot ' . $lot->numero_lot . ' est déjà périmé',

                    'lot_id' => $lot->id,
                    'produit_id' => $lot->produit->id,
                    'produit' => $lot->produit->nom,

                    'fournisseur_id' => $lot->fournisseur?->id,
                    'fournisseur' => $lot->fournisseur?->nom,

                    'numero_lot' => $lot->numero_lot,
                    'date_peremption' => $datePeremption->format('Y-m-d'),

                    'jours_depuis_peremption' => $joursDepuisPeremption,
                ];

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | 2.2 Péremption proche
            |--------------------------------------------------------------------------
            */

            if ($datePeremption->lte($dateLimite)) {

                $joursRestants = $aujourdhui->diffInDays(
                    $datePeremption,
                    false
                );

                $alertes[] = [
                    'type' => 'PEREMPTION_PROCHE',
                    'niveau' => 'WARNING',

                    'message' => 'Le lot ' . $lot->numero_lot . ' arrive bientôt à expiration',

                    'lot_id' => $lot->id,
                    'produit_id' => $lot->produit->id,
                    'produit' => $lot->produit->nom,

                    'fournisseur_id' => $lot->fournisseur?->id,
                    'fournisseur' => $lot->fournisseur?->nom,

                    'numero_lot' => $lot->numero_lot,
                    'date_peremption' => $datePeremption->format('Y-m-d'),

                    'jours_restants' => $joursRestants,
                ];
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Réponse API
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'total_alertes' => count($alertes),
            'alertes' => $alertes,
        ]);
    }
}
