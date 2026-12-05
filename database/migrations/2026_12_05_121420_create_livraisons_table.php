<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livraisons', function (Blueprint $table) {
            $table->id();
            // Une commande donne lieu à une seule livraison (replanifiée en cas d'échec)
            $table->foreignId('commande_id')->unique()->constrained('commandes');
            $table->foreignId('camion_id')->constrained('camions');
            $table->foreignId('chauffeur_id')->constrained('users');
            $table->dateTime('dateDepart');
            $table->dateTime('dateArrivee')->nullable();
            $table->string('statut')->default('planifiee'); // planifiee | chargee | en_cours | livree | echec
            $table->unsignedInteger('nbTentatives')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livraisons');
    }
};