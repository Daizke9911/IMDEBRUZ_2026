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
        Schema::create('consumos_diarios', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('atleta_id')->constrained('atletas')->cascadeOnDelete();
            
            $table->foreignId('alimento_id')->nullable()->constrained('alimentos')->nullOnDelete();
            
            $table->enum('tipo_comida', ['Desayuno', 'Almuerzo', 'Cena', 'Merienda', 'Snack', 'Hidratación']);
            $table->decimal('cantidad_porciones', 8, 2)->default(1);
            $table->date('fecha_consumo');
            
            $table->decimal('kcal_totales', 8, 2);
            $table->decimal('proteinas_totales', 8, 2);
            $table->decimal('carbohidratos_totales', 8, 2);
            $table->decimal('grasas_totales', 8, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consumos_diarios');
    }
};