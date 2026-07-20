<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NacionalidadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('nacionalidades')->insert([
            ['nombre_nacionalidad' => 'v', 'descripcion' => 'Venezolano'],
            ['nombre_nacionalidad' => 'e', 'descripcion' => 'Extranjero'],
        ]);
    }
}
