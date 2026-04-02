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
        // Schema::rename('nombre_actual', 'nombre_nuevo');
        Schema::rename('users', 'usuarios');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertimos el cambio en caso de un rollback
        Schema::rename('usuarios', 'users');
    }
};
