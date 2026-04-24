<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
    public function up(): void
    {
        Schema::create('motivaciones', function (Blueprint $table) {
            $table->id();
            
            // Relación con el usuario (atleta)
            $table->foreignId('persona_id')
      ->constrained('personas')
      ->onDelete('cascade');
            // Nivel de ánimo: 1 (Muy bajo) al 5 (Excelente)
            $table->integer('nivel_animo');

            // Breve descripción de cómo se siente
            $table->text('descripcion')->nullable();

            // Campo para registrar la fecha del entrenamiento si aplica
            $table->date('fecha_registro');

            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('motivaciones');
    }
};
