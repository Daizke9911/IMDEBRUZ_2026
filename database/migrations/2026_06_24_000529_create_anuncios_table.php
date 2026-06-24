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
        Schema::create('anuncios', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion');
            $table->string('ruta_imagen')->nullable();
            $table->string('tipo')->default('info');
            $table->string('url_accion')->nullable(); 
            $table->boolean('esta_activo')->default(true);
            $table->timestamp('expira_el')->nullable();
            
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anuncios');
    }
};
