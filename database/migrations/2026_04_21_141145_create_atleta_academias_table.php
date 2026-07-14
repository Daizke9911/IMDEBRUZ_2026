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
        Schema::create('atleta_academias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('atleta_id')->constrained('atletas')->cascadeOnDelete();
    
            $table->enum('nivel_academico', ['primaria', 'secundaria', 'bachillerato', 'universidad'])->nullable();
            $table->foreignId('institucion_id')->nullable()->constrained('escuelas_clubes')->nullOnDelete();
            $table->string('grado')->nullable(); //GRADO, SECCION, AÑO
            $table->enum('turno', ['manana', 'tarde', 'integral', 'noche'])->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atleta_academias');
    }
};
