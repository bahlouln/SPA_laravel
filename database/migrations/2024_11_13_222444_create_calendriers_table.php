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
        Schema::create('rendezvous', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idService');
            $table->foreign('idService')->references('idService')->on('services')->onDelete('cascade');

            $table->foreignId('id_personnel');
            $table->foreign('id_personnel')->references('id_personnel')->on('personnels')->onDelete('cascade');

            $table->foreignId('idClient');
            $table->foreign('idClient')->references('idClient')->on('clients')->onDelete('cascade');

            $table->dateTime('date_debut');
            $table->dateTime('date_fin');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rendezvous');
    }
};
