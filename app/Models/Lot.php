<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lot extends Model
{
    protected $fillable = [
        'produit_id',
        'fournisseur_id',
        'numero_lot',
        'quantite',
        'date_peremption',
    ];

    protected $casts = [
        'date_peremption' => 'date',
    ];

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function mouvementsStocks(): HasMany
    {
        return $this->hasMany(MouvementStock::class);
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }
}
