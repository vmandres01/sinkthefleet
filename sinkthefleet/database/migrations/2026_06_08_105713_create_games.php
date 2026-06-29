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
        Schema::create('games', function (Blueprint $table) {
            $table->id('game_id');
            $table->unsignedBigInteger('jugador_1');
            $table->unsignedBigInteger('jugador_2')->nullable(); 
            $table->unsignedBigInteger('turno_actual');
            $table->timestamps();
            $table->foreign('jugador_1')->references('gamers_id')->on('gamers');
            $table->foreign('jugador_2')->references('gamers_id')->on('gamers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};

