<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users');
            $table->string('description');
            $table->float('poids');
            $table->float('volume');
            $table->string('adresseEnlevement');
            $table->string('adresseLivraison');
            $table->date('dateSouhaitee');
            $table->string('telDestinataire');
            $table->string('statut')->default('en_attente'); // en_attente | validee | annulee
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};