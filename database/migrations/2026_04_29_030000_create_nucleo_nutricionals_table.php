<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Crea la tabla nucleo_nutricionals con sus relaciones y restricciones de negocio.
     */
    public function up(): void
    {
        Schema::create('nucleo_nutricionals', function (Blueprint $table) {
            $table->id();

            // Regla de Integridad Relacional: Todo plan nutricional debe tener un Atleta y un Entrenador.
            $table->foreignId('atleta_id')
                  ->constrained('atletas')
                  ->onDelete('cascade');

            $table->foreignId('entrenador_id')
                  ->constrained('entrenadors')
                  ->onDelete('cascade');

            $table->string('titulo_plan');

            // Regla de Negocio: El tipo de dieta debe ser uno de los valores permitidos.
            $table->enum('tipo_dieta', ['Déficit Calórico', 'Mantenimiento', 'Superávit Calórico'])
                  ->default('Mantenimiento');

            // Regla de Negocio: Las calorías deben ser > 1000 (validado en backend).
            $table->unsignedInteger('calorias_diarias');

            // Regla de Temporalidad Lógica: fecha_fin >= fecha_inicio (validada en backend).
            $table->date('fecha_inicio');
            $table->date('fecha_fin');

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
        Schema::dropIfExists('nucleo_nutricionals');
    }
};
