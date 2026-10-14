<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    protected $fillable = [
        'nom',
        'contact',
        'adresse',
    ];

    public function lots()
    {
        return $this->hasMany(Lot::class);
    }
}
