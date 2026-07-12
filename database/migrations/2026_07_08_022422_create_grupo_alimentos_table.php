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
        Schema::create('grupos_alimentos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->decimal('kcal_promedio', 8, 2);
            $table->decimal('proteinas_promedio', 8, 2);
            $table->decimal('carbohidratos_p', 8, 2);
            $table->decimal('grasas_promedio', 8, 2);
            $table->decimal('fibra_promedio', 8, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grupo_alimentos');
    }
};
