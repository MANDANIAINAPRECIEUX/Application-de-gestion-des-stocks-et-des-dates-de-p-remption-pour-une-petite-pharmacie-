<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Fournisseur;
use App\Models\Lot;
use App\Models\MouvementStock;
use App\Services\PrevisionStockService;

class DashboardController extends Controller
{
    /**
     * Afficher les statistiques du tableau de bord
     * + analyse intelligente du stock.
     */
    public function index(PrevisionStockService $previsionService)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. STATISTIQUES GENERALES
        |--------------------------------------------------------------------------
        */

        $totalProduits = Produit::count();

        $totalFournisseurs = Fournisseur::count();

        $totalLots = Lot::count();

        $stockTotal = Lot::sum('quantite');


        /*
        |--------------------------------------------------------------------------
        | 2. STOCK FAIBLE
        |--------------------------------------------------------------------------
        */

        $stockFaible = Lot::with('produit')
            ->whereHas('produit')
            ->get()
            ->filter(function ($lot) {

                return $lot->quantite
                    <= $lot->produit->seuil_minimal;

            })
            ->count();


        /*
        |--------------------------------------------------------------------------
        | 3. LOTS BIENTOT PERIMES
        |--------------------------------------------------------------------------
        */

        $aujourdhui = now()->toDateString();

        $dateLimite = now()
            ->addDays(30)
            ->toDateString();

        $peremptionProche = Lot::whereBetween(
            'date_peremption',
            [
                $aujourdhui,
                $dateLimite
            ]
        )->count();


        /*
        |--------------------------------------------------------------------------
        | 4. LOTS DEJA PERIMES
        |--------------------------------------------------------------------------
        */

        $produitsPerimes = Lot::where(
            'date_peremption',
            '<',
            $aujourdhui
        )->count();


        /*
        |--------------------------------------------------------------------------
        | 5. DERNIERS MOUVEMENTS
        |--------------------------------------------------------------------------
        */

        $derniersMouvements = MouvementStock::with([
            'lot.produit',
            'lot.fournisseur'
        ])
            ->orderBy(
                'date_mouvement',
                'desc'
            )
            ->orderBy(
                'id',
                'desc'
            )
            ->limit(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | 6. ANALYSE INTELLIGENTE
        |--------------------------------------------------------------------------
        */

        $analyseIA =
            $previsionService->analyser();


        /*
        |--------------------------------------------------------------------------
        | 7. REPONSE API
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'statistiques' => [

                'total_produits' =>
                    $totalProduits,

                'total_fournisseurs' =>
                    $totalFournisseurs,

                'total_lots' =>
                    $totalLots,

                'stock_total' =>
                    $stockTotal,

                'stock_faible' =>
                    $stockFaible,

                'peremption_proche' =>
                    $peremptionProche,

                'produits_perimes' =>
                    $produitsPerimes,

            ],

            'derniers_mouvements' =>
                $derniersMouvements,

            /*
            |--------------------------------------------------------------------------
            | Prévisions utilisées par le Dashboard
            |--------------------------------------------------------------------------
            */

            'previsions_rupture' =>
                $analyseIA['previsions'],

            /*
            |--------------------------------------------------------------------------
            | Résumé IA
            |--------------------------------------------------------------------------
            */

            'resume_ia' =>
                $analyseIA['resume'],

        ]);
    }
}
