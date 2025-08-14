<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id('idClient'); // Clé primaire
            $table->string('prenom'); // Prénom
            $table->string('nom'); // Nom
            $table->string('telephone'); // Téléphone
            $table->string('email')->unique(); // E-mail
            $table->string('genre'); // Genre
            $table->string('adresse'); // Adresse
            $table->timestamps(); // Champs pour les dates de création et de mise à jour
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
