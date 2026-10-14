<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produit extends Model
{
    protected $fillable = [
        'nom',
        'categorie',
        'unite',
        'prix',
        'seuil_minimal',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
    ];

    public function lots(): HasMany
    {
        return $this->hasMany(Lot::class);
    }
}
