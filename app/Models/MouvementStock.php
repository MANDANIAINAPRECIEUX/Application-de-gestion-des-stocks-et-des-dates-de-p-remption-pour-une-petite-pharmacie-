<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MouvementStock extends Model
{
    protected $fillable = [
        'lot_id',
        'type',
        'quantite',
        'date_mouvement',
    ];

    protected $casts = [
        'date_mouvement' => 'date',
    ];

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }
}
