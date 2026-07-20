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
        // 1. CREACIÓN DE LA TABLA PRINCIPAL DE LOGROS
        Schema::create('logros', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_logro', 20)->default('individual');
            
            $table->foreignId('escuela_club_id')->nullable()->constrained('escuelas_clubes')->onDelete('set null');
            $table->foreignId('disciplina_id')->nullable()->constrained('disciplinas')->onDelete('set null');
            $table->foreignId('entrenador_id')->nullable()->constrained('entrenadores')->nullOnDelete(); 
            $table->foreignId('actividad_id')->nullable()->constrained('actividades')->nullOnDelete();

            $table->foreignId('nivel_logro_id')->constrained('niveles_logro')->restrictOnDelete();
            $table->foreignId('posicion_logro_id')->constrained('posiciones_logro')->restrictOnDelete();
            
            $table->string('titulo')->nullable();
            $table->text('descripcion')->nullable();
            $table->date('fecha_obtencion');
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logros');
    }
};