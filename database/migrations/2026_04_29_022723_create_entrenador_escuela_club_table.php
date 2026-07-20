<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entrenador_escuela_club', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('entrenador_id')->constrained('entrenadores')->cascadeOnDelete();
            $table->foreignId('escuela_club_id')->constrained('escuelas_clubes')->cascadeOnDelete();
            
            // Saber qué hace este entrenador exactamente en este club
            $table->string('rol')->default('Entrenador')->comment('Ej: Entrenador Principal, Asistente, Preparador Físico');
            
            $table->timestamps();
            
            // Evitar duplicados
            $table->unique(['entrenador_id', 'escuela_club_id'], 'ent_esc_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entrenador_escuela_club');
    }
};