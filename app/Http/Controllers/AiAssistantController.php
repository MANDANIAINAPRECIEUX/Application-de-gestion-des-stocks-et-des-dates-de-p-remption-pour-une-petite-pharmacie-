<?php

namespace App\Http\Controllers;

use App\Models\Lot;
use App\Models\MouvementStock;
use App\Models\Produit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Throwable;

class AiAssistantController extends Controller
{
    /**
     * Analyse les questions à partir des données réellement enregistrées
     * dans PostgreSQL. Les réponses sont renvoyées en HTML car le popup
     * du tableau de bord affiche déjà le champ answer comme du HTML.
     */
    public function analyser(Request $request)
    {
        $questionOriginale = trim((string) $request->input('question', ''));

        if ($questionOriginale === '') {
            return response()->json([
                'success' => false,
                'message' => 'Veuillez saisir une question.',
            ], 422);
        }

        try {
            $question = $this->normaliser($questionOriginale);
            $aujourdhui = now()->startOfDay();
            $dateDebut = now()->subDays(30)->startOfDay();
            $dateLimite = now()->addDays(30)->endOfDay();

            // Chargement des produits et de leurs lots depuis PostgreSQL.
            $produits = Produit::with('lots')->get();
            $analyses = [];

            foreach ($produits as $produit) {
                $stockActuel = (float) $produit->lots->sum('quantite');

                $sorties30Jours = (float) MouvementStock::query()
                    ->where('type', 'SORTIE')
                    ->where('date_mouvement', '>=', $dateDebut)
                    ->whereHas('lot', function ($query) use ($produit) {
                        $query->where('produit_id', $produit->id);
                    })
                    ->sum('quantite');

                $consommationMoyenne = round($sorties30Jours / 30, 2);
                $joursRestants = $consommationMoyenne > 0
                    ? round($stockActuel / $consommationMoyenne, 1)
                    : null;
                $seuilMinimal = (float) ($produit->seuil_minimal ?? 0);

                if ($stockActuel <= 0 || ($joursRestants !== null && $joursRestants <= 3)) {
                    $niveauRisque = 'CRITIQUE';
                } elseif ($joursRestants !== null && $joursRestants <= 7) {
                    $niveauRisque = 'ELEVE';
                } elseif ($joursRestants !== null && $joursRestants <= 15) {
                    $niveauRisque = 'MOYEN';
                } elseif ($stockActuel <= $seuilMinimal) {
                    $niveauRisque = 'ELEVE';
                } else {
                    $niveauRisque = 'FAIBLE';
                }

                if ($consommationMoyenne > 0) {
                    $stockCible = (int) ceil($consommationMoyenne * 30);
                    $quantiteCommande = max(0, $stockCible - (int) $stockActuel);
                } elseif ($stockActuel <= $seuilMinimal) {
                    $stockCible = (int) ceil($seuilMinimal * 2);
                    $quantiteCommande = max(0, $stockCible - (int) $stockActuel);
                } else {
                    $quantiteCommande = 0;
                }

                $analyses[] = [
                    'produit_id' => $produit->id,
                    'produit' => (string) $produit->nom,
                    'stock_actuel' => $stockActuel,
                    'seuil_minimal' => $seuilMinimal,
                    'sorties_30_jours' => $sorties30Jours,
                    'consommation_moyenne' => $consommationMoyenne,
                    'jours_restants' => $joursRestants,
                    'niveau_risque' => $niveauRisque,
                    'quantite_commande' => $quantiteCommande,
                ];
            }

            $answer = $this->construireReponse(
                $question,
                $questionOriginale,
                $analyses,
                $aujourdhui,
                $dateLimite
            );

            return response()->json([
                'success' => true,
                'answer' => $answer,
                'source' => 'PostgreSQL',
                'periode_analyse' => '30 derniers jours',
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue pendant l’analyse des données. Vérifiez la connexion à la base de données et les journaux Laravel.',
            ], 500);
        }
    }

    private function construireReponse(
        string $question,
        string $questionOriginale,
        array $analyses,
        Carbon $aujourdhui,
        Carbon $dateLimite
    ): string {
        $stats = [
            'total_produits' => count($analyses),
            'produits_en_stock' => count(array_filter($analyses, fn ($p) => $p['stock_actuel'] > 0)),
            'produits_sans_stock' => count(array_filter($analyses, fn ($p) => $p['stock_actuel'] <= 0)),
            'stock_total' => array_sum(array_column($analyses, 'stock_actuel')),
            'stock_faible' => count(array_filter($analyses, fn ($p) => $p['stock_actuel'] <= $p['seuil_minimal'])),
            'critique' => count(array_filter($analyses, fn ($p) => $p['niveau_risque'] === 'CRITIQUE')),
            'eleve' => count(array_filter($analyses, fn ($p) => $p['niveau_risque'] === 'ELEVE')),
        ];

        $produitQuestionne = $this->trouverProduit($question, $analyses);

        // 1. Compter les produits et les unités en stock.
        if (
            str_contains($question, 'combien') &&
            (str_contains($question, 'produit') || str_contains($question, 'medicament')) &&
            (str_contains($question, 'stock') || str_contains($question, 'base') || str_contains($question, 'total'))
        ) {
            return '<strong>État actuel des produits en stock :</strong><br><br>'
                . '💊 Nombre total de produits enregistrés : <strong>' . $this->nombre($stats['total_produits']) . '</strong><br>'
                . '📦 Produits ayant un stock disponible : <strong>' . $this->nombre($stats['produits_en_stock']) . '</strong><br>'
                . '🚫 Produits sans stock : <strong>' . $this->nombre($stats['produits_sans_stock']) . '</strong><br>'
                . '🧮 Quantité totale en stock (toutes unités confondues) : <strong>' . $this->nombre($stats['stock_total']) . '</strong>.';
        }

        if (
            str_contains($question, 'nombre total de produit') ||
            str_contains($question, 'combien de produit') ||
            str_contains($question, 'combien de medicament') ||
            str_contains($question, 'total des produit')
        ) {
            return 'Votre base PostgreSQL contient <strong>' . $this->nombre($stats['total_produits'])
                . '</strong> produit(s). Parmi eux, <strong>' . $this->nombre($stats['produits_en_stock'])
                . '</strong> ont un stock disponible et <strong>' . $this->nombre($stats['produits_sans_stock'])
                . '</strong> n’ont actuellement aucun stock. La quantité cumulée est de <strong>'
                . $this->nombre($stats['stock_total']) . '</strong> unité(s).';
        }

        // 2. Question portant explicitement sur un produit connu.
        if (str_contains($question, 'pourquoi') && (str_contains($question, 'critique') || $produitQuestionne)) {
            if (!$produitQuestionne) {
                return $this->reponseAideProduit();
            }
            return $this->expliquerProduit($produitQuestionne);
        }

        // 3. Sorties / produits les plus vendus.
        if (
            str_contains($question, 'sortie') || str_contains($question, 'sorties') ||
            str_contains($question, 'vendu') || str_contains($question, 'vente') ||
            str_contains($question, 'consomm')
        ) {
            if ($produitQuestionne) {
                return $this->reponseSortiesProduit($produitQuestionne);
            }

            $tries = $analyses;
            usort($tries, fn ($a, $b) => $b['sorties_30_jours'] <=> $a['sorties_30_jours']);
            $avecSorties = array_values(array_filter($tries, fn ($p) => $p['sorties_30_jours'] > 0));

            if (!$avecSorties) {
                return '<strong>Aucune sortie de stock n’a été enregistrée durant les 30 derniers jours.</strong>';
            }

            return '<strong>Produits ayant enregistré le plus de sorties durant les 30 derniers jours :</strong><br><br>'
                . collect(array_slice($avecSorties, 0, 10))->map(function ($p, $index) {
                    return ($index + 1) . '. 📦 <strong>' . $this->e($p['produit']) . '</strong> — '
                        . $this->nombre($p['sorties_30_jours']) . ' unité(s) sortie(s).';
                })->implode('<br>');
        }

        // 4. Jours de stock restants.
        if (str_contains($question, 'jour') && (str_contains($question, 'stock') || str_contains($question, 'reste') || str_contains($question, 'rupture'))) {
            if ($produitQuestionne) {
                return $this->reponseJoursStock($produitQuestionne);
            }

            $avecConsommation = array_values(array_filter($analyses, fn ($p) => $p['jours_restants'] !== null));
            usort($avecConsommation, fn ($a, $b) => $a['jours_restants'] <=> $b['jours_restants']);
            if (!$avecConsommation) {
                return 'Je ne peux pas estimer les jours de stock, car aucune sortie n’a été enregistrée durant les 30 derniers jours.';
            }
            return '<strong>Estimations des jours de stock restants :</strong><br><br>'
                . collect(array_slice($avecConsommation, 0, 10))->map(fn ($p) => '⏳ <strong>'
                    . $this->e($p['produit']) . '</strong> : environ ' . $this->nombre($p['jours_restants']) . ' jour(s).')
                    ->implode('<br>');
        }

        // 5. Commandes et réapprovisionnement.
        if (
            str_contains($question, 'commander') || str_contains($question, 'commande') ||
            str_contains($question, 'priorite') || str_contains($question, 'prioritaire') ||
            str_contains($question, 'reappro') || str_contains($question, 'approvisionnement') ||
            str_contains($question, 'acheter')
        ) {
            $aCommander = array_values(array_filter($analyses, fn ($p) =>
                $p['quantite_commande'] > 0 || $p['stock_actuel'] <= $p['seuil_minimal']
            ));
            $ordre = ['CRITIQUE' => 1, 'ELEVE' => 2, 'MOYEN' => 3, 'FAIBLE' => 4];
            usort($aCommander, function ($a, $b) use ($ordre) {
                $comparaison = ($ordre[$a['niveau_risque']] ?? 99) <=> ($ordre[$b['niveau_risque']] ?? 99);
                if ($comparaison !== 0) return $comparaison;
                return ($a['jours_restants'] ?? PHP_FLOAT_MAX) <=> ($b['jours_restants'] ?? PHP_FLOAT_MAX);
            });

            if (!$aCommander) {
                return '<strong>Aucun produit ne nécessite actuellement une commande prioritaire.</strong><br><br>'
                    . 'Les stocks sont supérieurs aux seuils minimaux et les calculs ne signalent pas de besoin de réapprovisionnement.';
            }

            if (str_contains($question, 'produits') || str_contains($question, 'quels') || str_contains($question, 'liste')) {
                return '<strong>Produits à examiner pour le réapprovisionnement :</strong><br><br>'
                    . collect(array_slice($aCommander, 0, 10))->map(function ($p, $index) {
                        return ($index + 1) . '. 📦 <strong>' . $this->e($p['produit']) . '</strong> — stock : '
                            . $this->nombre($p['stock_actuel']) . ' — seuil : ' . $this->nombre($p['seuil_minimal'])
                            . ' — risque : <strong>' . $this->e($p['niveau_risque']) . '</strong> — quantité indicative à commander : <strong>'
                            . $this->nombre($p['quantite_commande']) . '</strong> unité(s).';
                    })->implode('<br><br>');
            }

            $p = $produitQuestionne ?: $aCommander[0];
            return '📦 Produit à examiner en priorité : <strong>' . $this->e($p['produit']) . '</strong><br><br>'
                . '⚠️ Niveau de risque : <strong>' . $this->e($p['niveau_risque']) . '</strong><br>'
                . '📦 Stock actuel : <strong>' . $this->nombre($p['stock_actuel']) . '</strong><br>'
                . '🎯 Seuil minimal : <strong>' . $this->nombre($p['seuil_minimal']) . '</strong><br>'
                . '📊 Sorties sur 30 jours : <strong>' . $this->nombre($p['sorties_30_jours']) . '</strong><br>'
                . '⏳ Jours de stock estimés : <strong>' . $this->jours($p['jours_restants']) . '</strong><br>'
                . '🛒 Quantité indicative à commander : <strong>' . $this->nombre($p['quantite_commande']) . '</strong> unité(s).';
        }

        // 6. Péremption : les données viennent des lots PostgreSQL.
        if (str_contains($question, 'perime') || str_contains($question, 'peremption') || str_contains($question, 'expire') || str_contains($question, 'expiration')) {
            $lotsProches = Lot::with('produit')
                ->whereBetween('date_peremption', [$aujourdhui->toDateString(), $dateLimite->toDateString()])
                ->orderBy('date_peremption')->get();
            $lotsPerimes = Lot::with('produit')
                ->where('date_peremption', '<', $aujourdhui->toDateString())
                ->orderBy('date_peremption')->get();

            if ($lotsProches->isEmpty() && $lotsPerimes->isEmpty()) {
                return '✅ Aucun lot bientôt périmé ou déjà périmé n’est détecté dans les données actuelles.';
            }

            $response = '⏳ <strong>' . $lotsProches->count() . '</strong> lot(s) arrivent à péremption dans les 30 prochains jours.<br>'
                . '❌ <strong>' . $lotsPerimes->count() . '</strong> lot(s) sont déjà périmés.<br><br>';

            if ($lotsProches->isNotEmpty()) {
                $response .= '<strong>Prochaines péremptions :</strong><br>';
                $response .= $lotsProches->take(10)->map(fn ($lot) => '⏳ <strong>'
                    . $this->e($lot->produit?->nom ?? 'Produit inconnu') . '</strong> — lot '
                    . $this->e($lot->numero_lot ?? 'N/A') . ' — '
                    . $this->e(optional($lot->date_peremption)->format('d/m/Y') ?? 'N/A')
                    . ' — quantité : ' . $this->nombre($lot->quantite))->implode('<br>');
            }
            if ($lotsPerimes->isNotEmpty()) {
                $response .= '<br><br><strong>Lots déjà périmés :</strong><br>';
                $response .= $lotsPerimes->take(10)->map(fn ($lot) => '❌ <strong>'
                    . $this->e($lot->produit?->nom ?? 'Produit inconnu') . '</strong> — lot '
                    . $this->e($lot->numero_lot ?? 'N/A') . ' — '
                    . $this->e(optional($lot->date_peremption)->format('d/m/Y') ?? 'N/A')
                    . ' — quantité : ' . $this->nombre($lot->quantite))->implode('<br>');
            }
            return $response;
        }

        // 7. Ruptures et risques de stock.
        if (str_contains($question, 'rupture') || str_contains($question, 'critique') || str_contains($question, 'stock faible') || str_contains($question, 'manque')) {
            if ($produitQuestionne) {
                return $this->expliquerProduit($produitQuestionne);
            }
            $risques = array_values(array_filter($analyses, fn ($p) => in_array($p['niveau_risque'], ['CRITIQUE', 'ELEVE', 'MOYEN'], true)));
            $ordre = ['CRITIQUE' => 1, 'ELEVE' => 2, 'MOYEN' => 3];
            usort($risques, fn ($a, $b) => ($ordre[$a['niveau_risque']] ?? 99) <=> ($ordre[$b['niveau_risque']] ?? 99));
            if (!$risques) {
                return '✅ Aucun produit ne présente actuellement un risque CRITIQUE, ÉLEVÉ ou MOYEN selon les données disponibles.';
            }
            return '<strong>' . count($risques) . '</strong> produit(s) présentent un risque de rupture :<br><br>'
                . collect($risques)->map(fn ($p) => ($p['niveau_risque'] === 'CRITIQUE' ? '🚨' : '⚠️')
                    . ' <strong>' . $this->e($p['produit']) . '</strong> — risque <strong>' . $this->e($p['niveau_risque'])
                    . '</strong>, stock : <strong>' . $this->nombre($p['stock_actuel']) . '</strong>, estimation : <strong>'
                    . $this->jours($p['jours_restants']) . '</strong>.')->implode('<br><br>');
        }

        // 8. Résumé général du stock.
        if (str_contains($question, 'resume') || str_contains($question, 'situation') || str_contains($question, 'tableau de bord') || str_contains($question, 'etat du stock')) {
            return 'Voici le résumé actuel des données PostgreSQL :<br><br>'
                . '💊 Produits enregistrés : <strong>' . $this->nombre($stats['total_produits']) . '</strong><br>'
                . '📦 Produits avec stock disponible : <strong>' . $this->nombre($stats['produits_en_stock']) . '</strong><br>'
                . '🧮 Quantité totale en stock : <strong>' . $this->nombre($stats['stock_total']) . '</strong> unité(s)<br>'
                . '⚠️ Produits au seuil minimal ou en dessous : <strong>' . $this->nombre($stats['stock_faible']) . '</strong><br>'
                . '🚨 Produits à risque critique : <strong>' . $this->nombre($stats['critique']) . '</strong><br>'
                . '⚠️ Produits à risque élevé : <strong>' . $this->nombre($stats['eleve']) . '</strong><br><br>'
                . 'L’analyse de consommation utilise les sorties enregistrées durant les 30 derniers jours.';
        }

        // 9. Réponse liée au produit cité dans la question.
        if ($produitQuestionne) {
            return $this->reponseProduit($produitQuestionne);
        }

        // 10. Aide seulement si aucune intention n'a été reconnue.
        return 'Je n’ai pas reconnu précisément cette question. Je peux analyser les données actuelles de PostgreSQL.<br><br>'
            . '<strong>Essayez par exemple :</strong><br>'
            . '• Donne-moi le nombre total de produits en stock.<br>'
            . '• Résume-moi la situation actuelle du stock.<br>'
            . '• Quel produit dois-je commander en priorité ?<br>'
            . '• Quels produits ont le plus de sorties ?<br>'
            . '• Quels produits sont bientôt périmés ?<br>'
            . '• Quels lots sont déjà périmés ?<br>'
            . '• Combien de jours de stock reste-t-il pour le Paracétamol ?';
    }

    private function trouverProduit(string $question, array $analyses): ?array
    {
        // D'abord le nom complet normalisé, puis un rapprochement plus souple.
        foreach ($analyses as $analyse) {
            $nom = $this->normaliser($analyse['produit']);
            if ($nom !== '' && str_contains($question, $nom)) {
                return $analyse;
            }
        }

        foreach ($analyses as $analyse) {
            $nom = $this->normaliser($analyse['produit']);
            if ($nom !== '' && mb_strlen($nom) >= 4 && str_contains($nom, $question)) {
                return $analyse;
            }
        }

        return null;
    }

    private function expliquerProduit(array $produit): string
    {
        $raisons = [];
        if ($produit['stock_actuel'] <= 0) {
            $raisons[] = 'le stock actuel est à zéro';
        }
        if ($produit['stock_actuel'] <= $produit['seuil_minimal']) {
            $raisons[] = 'le stock actuel (' . $this->nombre($produit['stock_actuel'])
                . ') est inférieur ou égal au seuil minimal (' . $this->nombre($produit['seuil_minimal']) . ')';
        }
        if ($produit['jours_restants'] !== null && $produit['jours_restants'] <= 3) {
            $raisons[] = 'au rythme actuel, il reste environ ' . $this->nombre($produit['jours_restants']) . ' jour(s) de stock';
        }
        if (!$raisons) {
            $raisons[] = 'son niveau de risque est calculé à partir du stock actuel et de la consommation récente';
        }

        return '🔎 <strong>' . $this->e($produit['produit']) . '</strong> est classé <strong>'
            . $this->e($produit['niveau_risque']) . '</strong> pour les raisons suivantes :<br><br>• '
            . implode('<br>• ', array_map([$this, 'e'], $raisons)) . '<br><br>'
            . '📦 Stock actuel : <strong>' . $this->nombre($produit['stock_actuel']) . '</strong><br>'
            . '🎯 Seuil minimal : <strong>' . $this->nombre($produit['seuil_minimal']) . '</strong><br>'
            . '📊 Sorties sur 30 jours : <strong>' . $this->nombre($produit['sorties_30_jours']) . '</strong><br>'
            . '📈 Consommation moyenne : <strong>' . $this->nombre($produit['consommation_moyenne']) . '</strong> unité(s)/jour<br>'
            . '⏳ Jours estimés restants : <strong>' . $this->jours($produit['jours_restants']) . '</strong>';
    }

    private function reponseProduit(array $produit): string
    {
        return 'Voici les données actuelles de <strong>' . $this->e($produit['produit']) . '</strong> :<br><br>'
            . '📦 Stock actuel : <strong>' . $this->nombre($produit['stock_actuel']) . '</strong><br>'
            . '🎯 Seuil minimal : <strong>' . $this->nombre($produit['seuil_minimal']) . '</strong><br>'
            . '📊 Sorties sur 30 jours : <strong>' . $this->nombre($produit['sorties_30_jours']) . '</strong><br>'
            . '📈 Consommation moyenne : <strong>' . $this->nombre($produit['consommation_moyenne']) . '</strong> unité(s)/jour<br>'
            . '⏳ Jours estimés restants : <strong>' . $this->jours($produit['jours_restants']) . '</strong><br>'
            . '⚠️ Niveau de risque : <strong>' . $this->e($produit['niveau_risque']) . '</strong><br>'
            . '🛒 Quantité indicative à commander : <strong>' . $this->nombre($produit['quantite_commande']) . '</strong> unité(s).';
    }

    private function reponseJoursStock(array $produit): string
    {
        if ($produit['jours_restants'] === null) {
            return 'Pour <strong>' . $this->e($produit['produit'])
                . '</strong>, je ne peux pas calculer les jours de stock restants, car aucune sortie n’a été enregistrée durant les 30 derniers jours.';
        }
        return '⏳ Pour <strong>' . $this->e($produit['produit']) . '</strong>, il reste environ <strong>'
            . $this->nombre($produit['jours_restants']) . ' jour(s)</strong> de stock au rythme moyen des 30 derniers jours.<br><br>'
            . 'Stock actuel : <strong>' . $this->nombre($produit['stock_actuel']) . '</strong><br>'
            . 'Consommation moyenne : <strong>' . $this->nombre($produit['consommation_moyenne']) . '</strong> unité(s)/jour.';
    }

    private function reponseSortiesProduit(array $produit): string
    {
        return '📊 Pour <strong>' . $this->e($produit['produit']) . '</strong>, <strong>'
            . $this->nombre($produit['sorties_30_jours']) . '</strong> unité(s) ont été sorties durant les 30 derniers jours.<br><br>'
            . 'Consommation moyenne : <strong>' . $this->nombre($produit['consommation_moyenne']) . '</strong> unité(s)/jour.';
    }

    private function reponseAideProduit(): string
    {
        return 'Pour expliquer pourquoi un produit est critique, indiquez son nom, par exemple : '
            . '<strong>Pourquoi le Paracétamol est-il critique ?</strong>';
    }

    private function normaliser(string $value): string
    {
        $value = mb_strtolower(trim($value), 'UTF-8');
        $value = strtr($value, [
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'í' => 'i',
            'ô' => 'o', 'ö' => 'o', 'ó' => 'o',
            'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ú' => 'u',
            'ç' => 'c', 'ÿ' => 'y',
        ]);
        $value = preg_replace('/[^a-z0-9\s\-]/u', ' ', $value) ?? $value;
        return trim(preg_replace('/\s+/u', ' ', $value) ?? $value);
    }

    private function e($value): string
    {
        return e((string) ($value ?? ''));
    }

    private function nombre($value): string
    {
        $number = (float) ($value ?? 0);
        if (floor($number) == $number) {
            return number_format($number, 0, ',', ' ');
        }
        return number_format($number, 1, ',', ' ');
    }

    private function jours($value): string
    {
        return $value === null ? 'données insuffisantes' : $this->nombre($value) . ' jour(s)';
    }
}
