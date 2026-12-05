<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    public const CLIENT = 'client';
    public const GESTIONNAIRE = 'gestionnaire';
    public const CHAUFFEUR = 'chauffeur';

    protected $fillable = [
        'nom', 'prenom', 'email', 'telephone', 'password',
        'role', 'adresse', 'numPermis', 'disponible',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
        'disponible' => 'boolean',
        'email_verified_at' => 'datetime',
    ];

    // Client : ses commandes
    public function commandes(): HasMany
    {
        return $this->hasMany(Commande::class, 'client_id');
    }

    // Chauffeur : ses livraisons
    public function livraisons(): HasMany
    {
        return $this->hasMany(Livraison::class, 'chauffeur_id');
    }
}