<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asistencia_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asistencia_id')->constrained('asistencias')->onDelete('cascade');
            $table->foreignId('atleta_id')->constrained('atletas')->onDelete('cascade');
            $table->enum('estatus', ['Presente', 'Ausente', 'Justificado'])->default('Ausente');
            $table->string('nota_justificacion')->nullable();
            $table->timestamps();
            
            $table->unique(['asistencia_id', 'atleta_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asistencia_detalles');
    }
};