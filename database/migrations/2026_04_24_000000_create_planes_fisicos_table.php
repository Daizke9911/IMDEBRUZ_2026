<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Crea la tabla planes_fisicos con sus relaciones y restricciones de negocio.
     */
    public function up(): void
    {
        Schema::create('planes_fisicos', function (Blueprint $table) {
            $table->id();

            // Regla de Integridad Relacional: Todo plan debe tener un Entrenador.

            $table->foreignId('entrenador_id')
                  ->constrained('entrenadores')
                  ->onDelete('cascade');

            $table->foreignId('atleta_id')
                  ->constrained('atletas')
                  ->onDelete('cascade');

            $table->string('nombre_plan');
            $table->text('descripcion')->nullable();
            $table->text('objetivos')->nullable();

            // Regla de Temporalidad Lógica: fecha_fin siempre > fecha_inicio (validada en backend)
            $table->date('fecha_inicio');
            $table->date('fecha_fin');

            $table->enum('estado', ['activo', 'inactivo', 'completado', 'finalizado'])->default('activo');
            $table->text('observaciones')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planes_fisicos');
    }
};
