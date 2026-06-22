<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividad_disciplina', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actividad_id')->constrained('actividades')->onDelete('cascade');
            $table->foreignId('disciplina_id')->constrained('disciplinas')->onDelete('cascade');
            $table->timestamps();
            
            // Integridad para PostgreSQL: Evita asignar la misma disciplina dos veces a una actividad
            $table->unique(['actividad_id', 'disciplina_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividad_disciplina');
    }
};