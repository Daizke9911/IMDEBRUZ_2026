<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_fisico_pruebas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_fisico_id')->constrained('planes_fisicos')->onDelete('cascade');
            $table->string('nombre_prueba');
            $table->string('unidad_medida')->nullable(); // Ej: repeticiones, segundos, metros
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_fisico_pruebas');
    }
};
