<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Suivi extends Model
{
    public $timestamps = false;

    protected $fillable = ['livraison_id', 'statut', 'dateHeure', 'motif'];

    protected $casts = ['dateHeure' => 'datetime'];

    public function livraison(): BelongsTo
    {
        return $this->belongsTo(Livraison::class);
    }
}