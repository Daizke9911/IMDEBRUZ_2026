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
        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellido');
            $table->string('cedula')->unique();
            $table->foreignId('nacionalidad_id')->constrained('nacionalidads')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('correo')->unique();
            $table->date('fecha_nacimiento')->nullable();
            $table->foreignId('genero_id')->constrained('generos')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('prefijo_id')->constrained('prefijos')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('telefono')->nullable();
            $table->string('direccion')->nullable();
            $table->string('foto_perfil')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
