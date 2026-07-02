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
        Schema::create('posiciones_logro', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->integer('peso_estadistico')->default(0); // Ej: Oro=3, Plata=2, Bronce=1
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posiciones_logros');
    }
};
