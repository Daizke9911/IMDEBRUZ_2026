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
        Schema::create('atleta_morfologicos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('atleta_id')->constrained()->cascadeOnDelete();
            $table->string('tipo_sangre', 3)->nullable();
            $table->enum('lateralidad', ['Diestro', 'Zurdo', 'Ambidiestro'])->nullable();

            $table->string('talla_zapato', 10)->nullable();
            $table->string('talla_mono', 10)->nullable();
            $table->string('talla_franela', 10)->nullable();
            $table->string('talla_short', 10)->nullable();
            $table->string('talla_chaqueta', 10)->nullable();
            
            $table->boolean('alergico_medicamentos')->default(false);
            $table->string('especificacion_alergia')->nullable();
    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atleta_morfologicos');
    }
};
