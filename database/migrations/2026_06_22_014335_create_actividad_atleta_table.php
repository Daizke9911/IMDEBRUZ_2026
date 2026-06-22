<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividad_atleta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actividad_id')->constrained('actividades')->onDelete('cascade');
            $table->foreignId('atleta_id')->constrained('atletas')->onDelete('cascade');
            
            $table->string('estatus', 20)->default('Pendiente'); // 'Pendiente', 'Presente', 'Ausente', 'Justificado'
            $table->string('nota_asistencia', 255)->nullable(); 
            
            $table->timestamps();
            
            // Integridad para PostgreSQL: Evita duplicar el pase de lista de un mismo atleta
            $table->unique(['actividad_id', 'atleta_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividad_atleta');
    }
};