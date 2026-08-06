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
        Schema::create('reporte_animos', function (Blueprint $table) {
            $table->id();
            
            // Relación con la tabla personas
            $table->foreignId('persona_id')
                  ->constrained('personas')
                  ->onDelete('cascade');
            
            // Campos unificados de ánimo y motivación
            $table->integer('nivel_animo');                 // Del 1 al 5 como lo tenías en motivaciones[cite: 1]
            $table->integer('nivel_id')->nullable();             // Opcional si la app usa IDs específicos[cite: 2]
            $table->string('nivel_label')->nullable();       // Etiqueta descriptiva del nivel[cite: 2]
            
            // Descripciones y comentarios unificados
            $table->text('descripcion')->nullable();         // Viene de motivaciones[cite: 1]
            $table->text('comentario')->nullable();          // Viene de reporte_animos[cite: 2]
            
            // Fechas y origen
            $table->date('fecha_registro')->nullable();      // Fecha del reporte o entrenamiento[cite: 1]
            $table->enum('origen', ['web', 'app'])->default('web'); // Clave para saber de dónde viene
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reporte_animos');
    }
};