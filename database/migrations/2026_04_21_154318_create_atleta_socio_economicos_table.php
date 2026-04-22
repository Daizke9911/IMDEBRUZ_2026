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
        Schema::create('atleta_socio_economicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('atleta_id')->constrained()->cascadeOnDelete();
    
            $table->integer('numero_hermanos')->default(0);
            $table->enum('condicion_vivienda', ['propia', 'alquilada', 'prestada', 'otro']);
            $table->enum('material_vivienda', ['concreto/ladrillo/tabique', 'madera/lámina/otros']);
            
            $table->decimal('ingreso_familiar_mensual', 10, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atleta_socio_economicos');
    }
};
