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
        Schema::create('services', function (Blueprint $table) {
            $table->id('idService');
            $table->string('nomS');
            $table->unsignedBigInteger('idCatServ');
            $table->foreign('idCatServ')
            ->references('idCatServ')
            ->on('categorie_services')
            ->onDelete('cascade');
            
            $table->decimal('prix', 8, 2); // Prix avec deux décimales
            $table->string('color');
            $table->integer('heure')->nullable();
            $table->integer('minutes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
