<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('frase_motivacionals', function (Blueprint $table) {
        $table->id();
        $table->text('frase');
        $table->string('autor')->default('Anónimo');
        $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
        $table->boolean('activa')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frase_motivacionals');
    }
};
