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
        Schema::create('escuelas_clubes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_escuela');
            $table->string('descripcion')->nullable();
            $table->string('direccion');
            $table->enum('estatus', ['activo', 'inactivo', 'suspendido'])->default('activo');
            $table->enum('tipo', ['escuela', 'club', 'organizacion', 'empresa', 'otro'])->default('club');
            $table->date('fecha_fundacion')->nullable();
            $table->string('logo_url')->nullable();

            $table->foreignId('entrenador_id')->constrained('entrenadors')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('disciplina_id')->constrained('disciplinas')->onUpdate('cascade')->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escuelas_clubes');
    }
};
