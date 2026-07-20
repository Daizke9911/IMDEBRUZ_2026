<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('escuelas_clubes', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('tipo_organizacion_id')->nullable()->constrained('tipo_organizaciones')->onUpdate('cascade')->nullOnDelete();
            $table->foreignId('naturaleza_juridica_id')->nullable()->constrained('naturaleza_juridicas')->onUpdate('cascade')->nullOnDelete();
            
            $table->string('nombre_escuela');
            $table->string('identificador_legal')->nullable()->comment('RIF o Código DEA');
            $table->string('descripcion')->nullable();
            
            $table->foreignId('instalacion_id')->nullable()->constrained('instalaciones')->onUpdate('cascade')->nullOnDelete();
            $table->string('direccion')->nullable();
            
            $table->string('telefono_contacto')->nullable();
            $table->string('correo_contacto')->nullable();
            $table->string('logo_url')->nullable();
            $table->date('fecha_fundacion')->nullable();
            
            $table->foreignId('encargado_id')->nullable()->constrained('entrenadores')->onUpdate('cascade')->nullOnDelete();

            $table->string('club_legal')->nullable()->default(false)->comment('Indica si el club tiene personalidad jurídica legalmente constituida');

            $table->enum('estatus', ['activo', 'inactivo', 'suspendido'])->default('activo');
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('escuelas_clubes');
    }
};