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
        DB::table('nacionalidads')->insert([
            ['nombre_nacionalidad' => 'venezolano'],
            ['nombre_nacionalidad' => 'extranjero'],
        ]);
    }
}
