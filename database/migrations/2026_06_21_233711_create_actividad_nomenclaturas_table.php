<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividad_nomenclaturas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique(); // Ej: 'ENT-FIS', 'CMP-NAC'
            $table->string('descripcion', 150);
            $table->string('color_hex', 7)->default('#3b82f6');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividad_nomenclaturas');
    }
};