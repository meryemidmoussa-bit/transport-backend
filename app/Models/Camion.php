<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Camion extends Model
{
    protected $fillable = ['immatriculation', 'type', 'capacitePoids', 'capaciteVolume', 'etat'];

    protected $casts = [
        'capacitePoids' => 'float',
        'capaciteVolume' => 'float',
    ];

    public function livraisons(): HasMany
    {
        return $this->hasMany(Livraison::class);
    }

    // estDisponible() du diagramme de classes
    public function estDisponible(): bool
    {
        return $this->etat === 'disponible';
    }
}