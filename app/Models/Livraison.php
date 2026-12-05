<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Log;

class Livraison extends Model
{
    protected $table = 'livraisons';

    protected $fillable = [
        'commande_id', 'camion_id', 'chauffeur_id',
        'dateDepart', 'dateArrivee', 'statut', 'nbTentatives',
    ];

    protected $casts = [
        'dateDepart' => 'datetime',
        'dateArrivee' => 'datetime',
        'nbTentatives' => 'integer',
    ];

    // Transitions autorisées pour le chauffeur
    public const TRANSITIONS = [
        'planifiee' => ['chargee'],
        'chargee' => ['en_cours', 'echec'],
        'en_cours' => ['livree', 'echec'],
    ];

    public function commande(): BelongsTo
    {
        return $this->belongsTo(Commande::class);
    }

    public function camion(): BelongsTo
    {
        return $this->belongsTo(Camion::class);
    }

    public function chauffeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'chauffeur_id');
    }

    public function bon(): HasOne
    {
        return $this->hasOne(BonLivraison::class);
    }

    public function suivis(): HasMany
    {
        return $this->hasMany(Suivi::class)->orderBy('dateHeure')->orderBy('id');
    }

    // Affecter les ressources (camion + chauffeur)
    public function occuperRessources(): void
    {
        $this->camion()->update(['etat' => 'en_service']);
        $this->chauffeur()->update(['disponible' => false]);
    }

    public function libererRessources(): void
    {
        $this->camion()->update(['etat' => 'disponible']);
        $this->chauffeur()->update(['disponible' => true]);
    }

    public function ajouterSuivi(string $statut, ?string $motif = null): Suivi
    {
        return $this->suivis()->create([
            'statut' => $statut,
            'dateHeure' => now(),
            'motif' => $motif,
        ]);
    }

    // changerStatut() + signalerEchec() du diagramme de classes
    public function changerStatut(string $statut, ?string $motif = null): void
    {
        $autorises = self::TRANSITIONS[$this->statut] ?? [];
        abort_unless(
            in_array($statut, $autorises, true),
            422,
            "Transition impossible : {$this->statut} → {$statut}"
        );

        $this->statut = $statut;

        if ($statut === 'livree') {
            $this->dateArrivee = now();
        }
        if ($statut === 'echec') {
            $this->nbTentatives++;
        }
        $this->save();

        if (in_array($statut, ['livree', 'echec'], true)) {
            $this->libererRessources();
        }

        $this->ajouterSuivi($statut, $motif);
        $this->notifier($statut, $motif);
    }

    // notifier() : « Recevoir notifications » (écrit dans storage/logs/laravel.log)
    public function notifier(string $statut, ?string $motif = null): void
    {
        $clientId = $this->commande?->client_id;
        Log::info("Notification client #{$clientId} : livraison #{$this->id} → {$statut}" . ($motif ? " ({$motif})" : ''));
    }
}