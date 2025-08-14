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
        Schema::create('personnels', function (Blueprint $table) {
            $table->id('id_personnel');
            $table->string('nom');
            $table->string('prenom');
            $table->unsignedBigInteger('idService'); // Relation avec la table 'services'
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('telephone', 15)->nullable();
            $table->timestamps();

            // Définition de la clé étrangère
            $table->foreign('idService')->references('idService')->on('services')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnels');
    }
};
