<?php

namespace Database\Seeders;

use App\Models\Prefijo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PrefijoSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Prefijo::insert([
            [
                'nombre_operadora' => 'Digitel',
                'codigo_operadora' => '0412'],
            [
                'nombre_operadora' => 'Digitel',
                'codigo_operadora' => '0422'],
            [
                'nombre_operadora' => 'Movistar',
                'codigo_operadora' => '0414'],
            [
                'nombre_operadora' => 'Movistar',
                'codigo_operadora' => '0424'],
            [
                'nombre_operadora' => 'Movilnet',
                'codigo_operadora' => '0416'],
            [
                'nombre_operadora' => 'Movilnet',
                'codigo_operadora' => '0426'],
        ]);
    }
}
