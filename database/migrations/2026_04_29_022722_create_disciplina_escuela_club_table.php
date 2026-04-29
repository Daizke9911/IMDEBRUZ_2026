<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disciplina_escuela_club', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('disciplina_id')->constrained('disciplinas')->cascadeOnDelete();
            $table->foreignId('escuela_club_id')->constrained('escuelas_clubes')->cascadeOnDelete();
            
            // Opcional: Podrías saber en qué categoría específica dan esa disciplina
            $table->string('categoria_edades')->nullable()->comment('Ej: Sub-10, Sub-12, Libre');
            
            $table->timestamps();
            
            // Evitar duplicados exactos
            $table->unique(['disciplina_id', 'escuela_club_id'], 'disc_esc_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disciplina_escuela_club');
    }
};