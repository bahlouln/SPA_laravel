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
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->id('idUtilisateur'); // Clé primaire
            $table->string('Nom'); // Nom de l'utilisateur
            $table->string('Prenom'); // Prénom de l'utilisateur
            $table->string('Username')->unique(); // Nom d'utilisateur unique
            $table->string('Email')->unique(); // Email unique
            $table->string('Téléphone'); // Numéro de téléphone
            $table->string('Password'); // Mot de passe haché
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
