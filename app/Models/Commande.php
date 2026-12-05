<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Commande extends Model
{
    public const EN_ATTENTE = 'en_attente';
    public const VALIDEE = 'validee';
    public const ANNULEE = 'annulee';

    protected $fillable = [
        'client_id', 'description', 'poids', 'volume',
        'adresseEnlevement', 'adresseLivraison', 'dateSouhaitee',
        'telDestinataire', 'statut',
    ];

    protected $casts = [
        'poids' => 'float',
        'volume' => 'float',
        'dateSouhaitee' => 'date:Y-m-d',
    ];

    // Le frontend lit "livraison_id" directement dans la commande
    protected $appends = ['livraison_id'];
    protected $hidden = ['livraison'];

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function livraison(): HasOne
    {
        return $this->hasOne(Livraison::class);
    }

    public function getLivraisonIdAttribute(): ?int
    {
        return $this->relationLoaded('livraison')
            ? $this->livraison?->id
            : $this->livraison()->value('id');
    }

    // valider() / annuler() du diagramme de classes
    public function valider(): void
    {
        abort_if($this->statut !== self::EN_ATTENTE, 422, 'Seule une commande en attente peut être validée');
        $this->update(['statut' => self::VALIDEE]);
    }

    public function annuler(): void
    {
        abort_if($this->statut !== self::EN_ATTENTE, 422, 'Seule une commande en attente peut être annulée');
        $this->update(['statut' => self::ANNULEE]);
    }
}