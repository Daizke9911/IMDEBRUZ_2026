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
        Schema::table('personas', function (Blueprint $table) {
            $table->dropUnique(['cedula']);
            $table->dropUnique(['correo']);
        });

        DB::statement('CREATE UNIQUE INDEX personas_cedula_unique_active ON personas (cedula) WHERE deleted_at IS NULL;');
        DB::statement('CREATE UNIQUE INDEX personas_correo_unique_active ON personas (correo) WHERE deleted_at IS NULL;');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS personas_cedula_unique_active;');
        DB::statement('DROP INDEX IF EXISTS personas_correo_unique_active;');

        Schema::table('personas', function (Blueprint $table) {
            $table->unique('cedula');
            $table->unique('correo');
        });
    }
};
