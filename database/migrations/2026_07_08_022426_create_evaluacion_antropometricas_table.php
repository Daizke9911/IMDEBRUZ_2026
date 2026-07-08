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
        Schema::create('evaluaciones_antropometricas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('atleta_id')->constrained('atletas')->cascadeOnDelete();
            $table->decimal('peso_kg', 5, 2);
            $table->decimal('estatura_cm', 5, 2);
            $table->decimal('pliegue_tricipital', 5, 2)->nullable();
            $table->decimal('pliegue_subescapular', 5, 2)->nullable();
            $table->decimal('pliegue_supraespinal', 5, 2)->nullable();
            $table->decimal('pliegue_abdominal', 5, 2)->nullable();
            $table->decimal('porcentaje_grasa', 5, 2)->nullable();
            $table->decimal('porcentaje_musculo', 5, 2)->nullable();
            $table->date('fecha_evaluacion');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluacion_antropometricas');
    }
};
