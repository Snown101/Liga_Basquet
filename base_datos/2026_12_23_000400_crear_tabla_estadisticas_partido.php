<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estadisticas_partido', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partido_id')->constrained('partidos')->cascadeOnDelete();
            $table->foreignId('jugador_id')->constrained('jugadores')->cascadeOnDelete();
            $table->unsignedSmallInteger('puntos')->default(0);
            $table->unsignedSmallInteger('rebotes')->default(0);
            $table->unsignedSmallInteger('asistencias')->default(0);
            $table->timestamps();
            $table->unique(['partido_id', 'jugador_id']);
            $table->index(['jugador_id', 'partido_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estadisticas_partido');
    }
};
