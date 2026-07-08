<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Habilita la extensión para ignorar acentos en PostgreSQL
        DB::statement('CREATE EXTENSION IF NOT EXISTS unaccent;');
    }

    public function down(): void
    {
        DB::statement('DROP EXTENSION IF EXISTS unaccent;');
    }
};