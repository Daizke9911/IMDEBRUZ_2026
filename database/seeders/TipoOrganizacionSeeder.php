<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoOrganizacion;

class TipoOrganizacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['nombre' => 'Club Deportivo', 'descripcion' => 'Club Deportivo'],
            ['nombre' => 'Escuela Deportiva', 'descripcion' => 'Escuela Deportiva'],
            ['nombre' => 'Escuela Educativa', 'descripcion' => 'Escuela Educativa'],
            ['nombre' => 'Empresa / Corporación', 'descripcion' => 'Empresa / Corporación'],
            ['nombre' => 'Organización Comunal', 'descripcion' => 'Organización Comunal'],
            ['nombre' => 'Otro', 'descripcion' => 'Otro'],
        ];

        foreach ($items as $item) {
            TipoOrganizacion::firstOrCreate([
                'nombre' => $item['nombre'],
            ], $item);
        }
    }
}
