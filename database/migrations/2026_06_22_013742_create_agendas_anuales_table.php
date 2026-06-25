<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agendas_anuales', function (Blueprint $table) {
            $table->id();
            $table->integer('anio')->unique(); 
            $table->string('estatus', 20)->default('Borrador'); // 'Borrador', 'Activa', 'Cerrada'

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendas_anuales');
    }
};