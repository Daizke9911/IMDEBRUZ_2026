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
        Schema::create('logros', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('atleta_id')->constrained()->cascadeOnDelete();
            $table->foreignId('entrenador_id')->nullable()->constrained()->nullOnDelete(); 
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
