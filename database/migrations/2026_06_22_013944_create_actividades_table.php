<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agenda_anual_id')->constrained('agendas_anuales')->onDelete('cascade');
            $table->foreignId('nomenclatura_id')->constrained('actividad_nomenclaturas')->onDelete('restrict');
            
            // Relación recursiva para sub-actividades (Ej: Juegos Nacionales -> Baloncesto)
            $table->foreignId('actividad_padre_id')->nullable()->constrained('actividades')->onDelete('cascade');
            
            $table->string('titulo', 150);
            $table->text('descripcion')->nullable();
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin');
            
            $table->boolean('requiere_asistencia')->default(false);
            $table->string('estatus_verificacion', 30)->default('Programada'); // 'Programada', 'En Ejecución', 'Verificada', 'Suspendida'
            $table->text('notas_verificacion')->nullable(); 
            
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};