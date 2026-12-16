<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Contraintes d'unicité en base (filet de sécurité en plus de la validation).
 *
 * Commande pour créer le fichier :
 *   php artisan make:migration add_unique_constraints_to_produits_and_lots
 * puis colle ce contenu dedans et lance : php artisan migrate
 *
 * ATTENTION : la migration échoue s'il existe déjà des doublons.
 * Vérifie d'abord avec :
 *   SELECT nom, COUNT(*) FROM produits GROUP BY nom HAVING COUNT(*) > 1;
 *   SELECT produit_id, fournisseur_id, numero_lot, COUNT(*)
 *     FROM lots GROUP BY produit_id, fournisseur_id, numero_lot HAVING COUNT(*) > 1;
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            $table->unique('nom', 'produits_nom_unique');
        });

        Schema::table('lots', function (Blueprint $table) {
            $table->unique(
                ['produit_id', 'fournisseur_id', 'numero_lot'],
                'lots_produit_fournisseur_numero_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            $table->dropUnique('produits_nom_unique');
        });

        Schema::table('lots', function (Blueprint $table) {
            $table->dropUnique('lots_produit_fournisseur_numero_unique');
        });
    }
};
