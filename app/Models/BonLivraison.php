<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BonLivraison extends Model
{
    protected $table = 'bon_livraisons';

    protected $fillable = ['livraison_id', 'numero', 'dateEmission', 'signe', 'observations'];

    protected $casts = [
        'dateEmission' => 'datetime',
        'signe' => 'boolean',
    ];

    public function livraison(): BelongsTo
    {
        return $this->belongsTo(Livraison::class);
    }

    // signer() du diagramme de classes
    public function signer(): void
    {
        abort_if($this->signe, 422, 'Bon déjà signé');
        $this->update(['signe' => true]);
    }
}