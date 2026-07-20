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
        Schema::create('club_verificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('escuela_club_id')->constrained('escuelas_clubes')->cascadeOnDelete();
            $table->date('fecha_visita');
            $table->foreignId('comunidad_id')->nullable()->constrained('comunidades')->nullOnDelete();
            $table->foreignId('disciplina_id')->nullable()->constrained('disciplinas')->nullOnDelete();
            $table->text('observaciones')->nullable();
            $table->string('visitador_nombre');
            $table->string('representante_club_nombre')->nullable();
            $table->foreignId('registrado_por_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('club_verificaciones');
    }
};
