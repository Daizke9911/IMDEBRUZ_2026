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
        Schema::create('alimentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grupo_id')->constrained('grupos_alimentos')->cascadeOnDelete();
            $table->string('nombre');
            $table->decimal('porcion_sugerida', 8, 2);
            $table->string('unidad_medida', 20); // ej. g, ml, tazas
            $table->string('descripcion_casa')->nullable();
            $table->decimal('kcal_reales', 8, 2);
            $table->decimal('proteinas_reales', 8, 2);
            $table->decimal('carbohidratos_r', 8, 2);
            $table->decimal('grasas_reales', 8, 2);
            $table->decimal('fibra_reales', 8,2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alimentos');
    }
};
