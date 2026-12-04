<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Classe Utilisateur (+ Client, Gestionnaire, Chauffeur) du diagramme de classes.
// Une seule table "users" avec une colonne "role".
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->string('nom')->after('id');
            $table->string('prenom')->after('nom');
            $table->string('telephone')->nullable();
            $table->string('role')->default('client'); // client | gestionnaire | chauffeur
            $table->string('adresse')->nullable();     // Client
            $table->string('numPermis')->nullable();   // Chauffeur
            $table->boolean('disponible')->default(true); // Chauffeur
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nom', 'prenom', 'telephone', 'role', 'adresse', 'numPermis', 'disponible']);
            $table->string('name')->default('');
        });
    }
};