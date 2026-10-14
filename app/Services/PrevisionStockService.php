<?php

namespace App\Services;

use App\Models\Produit;
use App\Models\MouvementStock;
use Carbon\Carbon;

class PrevisionStockService
{
    /**
     * Analyse intelligente du stock.
     *
     * Analyse les sorties des 30 derniers jours
     * afin d'estimer le risque de rupture.
     */
    public function analyser()
    {
        $dateDebutAnalyse = Carbon::now()
            ->subDays(30)
            ->startOfDay();

        $produits = Produit::with('lots')->get();

        $previsions = [];

        foreach ($produits as $produit) {

            /*
            |--------------------------------------------------------------------------
            | 1. STOCK ACTUEL
            |--------------------------------------------------------------------------
            |
            | On additionne les quantités présentes dans les lots.
            |
            */

            $stockActuel = $produit->lots->sum('quantite');


            /*
            |--------------------------------------------------------------------------
            | 2. SORTIES DES 30 DERNIERS JOURS
            |--------------------------------------------------------------------------
            */

            $sorties = MouvementStock::whereHas(
                'lot',
                function ($query) use ($produit) {

                    $query->where(
                        'produit_id',
                        $produit->id
                    );

                }
            )
                ->where('type', 'SORTIE')
                ->where(
                    'date_mouvement',
                    '>=',
                    $dateDebutAnalyse
                )
                ->sum('quantite');


            /*
            |--------------------------------------------------------------------------
            | 3. CONSOMMATION MOYENNE PAR JOUR
            |--------------------------------------------------------------------------
            */

            $consommationMoyenne = round(
                $sorties / 30,
                2
            );


            /*
            |--------------------------------------------------------------------------
            | 4. NOMBRE DE JOURS AVANT RUPTURE
            |--------------------------------------------------------------------------
            */

            if ($consommationMoyenne > 0) {

                $joursRestants = round(
                    $stockActuel / $consommationMoyenne,
                    1
                );

            } else {

                $joursRestants = null;
            }


            /*
            |--------------------------------------------------------------------------
            | 5. NIVEAU DE RISQUE
            |--------------------------------------------------------------------------
            */

            if ($stockActuel <= 0) {

                $niveauRisque = 'CRITIQUE';

            } elseif (
                $joursRestants !== null &&
                $joursRestants <= 3
            ) {

                $niveauRisque = 'CRITIQUE';

            } elseif (
                $joursRestants !== null &&
                $joursRestants <= 7
            ) {

                $niveauRisque = 'ELEVE';

            } elseif (
                $joursRestants !== null &&
                $joursRestants <= 15
            ) {

                $niveauRisque = 'MOYEN';

            } elseif (
                $stockActuel <= $produit->seuil_minimal
            ) {

                $niveauRisque = 'ELEVE';

            } else {

                $niveauRisque = 'FAIBLE';
            }


            /*
            |--------------------------------------------------------------------------
            | 6. QUANTITE RECOMMANDEE
            |--------------------------------------------------------------------------
            |
            | Objectif :
            | conserver environ 30 jours de consommation.
            |
            */

            if ($consommationMoyenne > 0) {

                $stockCible = ceil(
                    $consommationMoyenne * 30
                );

                $quantiteCommande = max(
                    0,
                    $stockCible - $stockActuel
                );

            } else {

                $quantiteCommande = 0;
            }


            /*
            |--------------------------------------------------------------------------
            | 7. PRODUITS A AFFICHER
            |--------------------------------------------------------------------------
            |
            | On affiche :
            | - les produits ayant une consommation récente
            | - les produits sous le seuil minimal
            |
            */

            if (
                $sorties > 0 ||
                $stockActuel <= $produit->seuil_minimal
            ) {

                $previsions[] = [

                    'produit_id' =>
                        $produit->id,

                    'produit' =>
                        $produit->nom,

                    'categorie' =>
                        $produit->categorie,

                    'unite' =>
                        $produit->unite,

                    'stock_actuel' =>
                        $stockActuel,

                    'seuil_minimal' =>
                        $produit->seuil_minimal,

                    'sorties_30_jours' =>
                        $sorties,

                    'consommation_moyenne' =>
                        $consommationMoyenne,

                    'jours_restants' =>
                        $joursRestants,

                    'niveau_risque' =>
                        $niveauRisque,

                    'quantite_commande' =>
                        $quantiteCommande,
                ];
            }
        }


        /*
        |--------------------------------------------------------------------------
        | 8. TRI DES RISQUES
        |--------------------------------------------------------------------------
        */

        $ordreRisque = [

            'CRITIQUE' => 1,

            'ELEVE' => 2,

            'MOYEN' => 3,

            'FAIBLE' => 4,

        ];


        usort(
            $previsions,
            function ($a, $b) use ($ordreRisque) {

                $risqueA =
                    $ordreRisque[$a['niveau_risque']]
                    ?? 99;

                $risqueB =
                    $ordreRisque[$b['niveau_risque']]
                    ?? 99;

                if ($risqueA !== $risqueB) {

                    return $risqueA <=> $risqueB;
                }


                /*
                |--------------------------------------------------------------------------
                | Si le risque est identique,
                | on place les ruptures les plus proches en premier.
                |--------------------------------------------------------------------------
                */

                $joursA =
                    $a['jours_restants'] ?? PHP_FLOAT_MAX;

                $joursB =
                    $b['jours_restants'] ?? PHP_FLOAT_MAX;

                return $joursA <=> $joursB;
            }
        );


        /*
        |--------------------------------------------------------------------------
        | 9. STATISTIQUES DE L'ANALYSE
        |--------------------------------------------------------------------------
        */

        $resume = [

            'total' =>
                count($previsions),

            'critique' =>
                collect($previsions)
                    ->where('niveau_risque', 'CRITIQUE')
                    ->count(),

            'eleve' =>
                collect($previsions)
                    ->where('niveau_risque', 'ELEVE')
                    ->count(),

            'moyen' =>
                collect($previsions)
                    ->where('niveau_risque', 'MOYEN')
                    ->count(),

            'faible' =>
                collect($previsions)
                    ->where('niveau_risque', 'FAIBLE')
                    ->count(),

            'quantite_totale_a_commander' =>
                collect($previsions)
                    ->sum('quantite_commande'),
        ];


        return [

            'resume' =>
                $resume,

            'previsions' =>
                $previsions,
        ];
    }
}
