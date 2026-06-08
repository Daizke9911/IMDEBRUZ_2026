<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Instalaciones;

class InstalacionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'nombre_instalacion' => 'Polideportivo Municipal',
                'descripcion' => 'Polideportivo con varias canchas y gimnasio',
                'comunidad_id' => 1,
                'direccion' => 'Av. Principal 123'
            ],
            [
                'nombre_instalacion' => 'Gimnasio Central',
                'descripcion' => 'Gimnasio techado para entrenamientos',
                'comunidad_id' => 1,
                'direccion' => 'Calle Falsa 456'
            ],
            [
                'nombre_instalacion' => 'Cancha Sintética La Paz',
                'descripcion' => 'Cancha sintética para fútbol',
                'comunidad_id' => 2,
                'direccion' => 'Pje. Las Flores 12'
            ],
            [
                'nombre_instalacion' => 'Piscina Olímpica',
                'descripcion' => 'Piscina con medidas olímpicas y gradas',
                'comunidad_id' => 2,
                'direccion' => 'Av. del Río 78'
            ],
            [
                'nombre_instalacion' => 'Centro Deportivo Barrio Norte',
                'descripcion' => 'Centro deportivo comunitario',
                'comunidad_id' => 3,
                'direccion' => 'Jr. Los Sauces 34'
            ],
            [
                'nombre_instalacion' => 'Estadio Municipal',
                'descripcion' => 'Estadio principal de la ciudad',
                'comunidad_id' => 3,
                'direccion' => 'Av. Estadio s/n'
            ],
            [
                'nombre_instalacion' => 'Coliseo Cubierto',
                'descripcion' => 'Coliseo para deportes cubiertos y eventos',
                'comunidad_id' => 4,
                'direccion' => 'Plaza Mayor 5'
            ],
            [
                'nombre_instalacion' => 'Complejo Deportivo Sur',
                'descripcion' => 'Complejo multiusos en el sector sur',
                'comunidad_id' => 4,
                'direccion' => 'Av. Sur 210'
            ],
            [
                'nombre_instalacion' => 'Unidad Deportiva Este',
                'descripcion' => 'Área deportiva con canchas y pistas',
                'comunidad_id' => 5,
                'direccion' => 'Calle Comercio 99'
            ],
            [
                'nombre_instalacion' => 'Playón Deportivo Centro',
                'descripcion' => 'Playón abierto para múltiples deportes',
                'comunidad_id' => 5,
                'direccion' => 'Pl. Central 1'
            ],
        ];

        foreach ($items as $item) {
            Instalaciones::firstOrCreate([
                'nombre_instalacion' => $item['nombre_instalacion'],
            ], $item);
        }
    }
}
