<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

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
            $table->string('cedula')->nullable()->unique();
            $table->foreignId('nacionalidad_id')->nullable()->constrained('nacionalidades')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('correo')->unique()->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('lugar_nacimiento')->nullable();
            $table->foreignId('genero_id')->nullable()->constrained('generos')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('comunidad_id')->nullable()->constrained('comunidades')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('direccion')->nullable();
            $table->string('foto_perfil')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('personas', function (Blueprint $table) {
            $table->dropUnique(['cedula']);
            $table->dropUnique(['correo']);
        });

        DB::statement('CREATE UNIQUE INDEX personas_cedula_unique_active ON personas (cedula) WHERE deleted_at IS NULL;');
        DB::statement('CREATE UNIQUE INDEX personas_correo_unique_active ON personas (correo) WHERE deleted_at IS NULL;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
