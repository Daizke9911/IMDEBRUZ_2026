<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NivelesLogro;
use App\Models\PosicionesLogro;

class LogrosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Catálogo de Niveles (Con colores de TailwindCSS)
        $niveles = [
            ['nombre' => 'Municipal', 'color_hex' => '#94a3b8'],       // slate-400
            ['nombre' => 'Estadal', 'color_hex' => '#3b82f6'],         // blue-500
            ['nombre' => 'Nacional', 'color_hex' => '#10b981'],        // emerald-500
            ['nombre' => 'Internacional', 'color_hex' => '#8b5cf6'],   // violet-500
            ['nombre' => 'Juegos Panamericanos', 'color_hex' => '#f43f5e'], // rose-500
            ['nombre' => 'Ciclo Olímpico', 'color_hex' => '#eab308'],  // yellow-500
        ];

        foreach ($niveles as $nivel) {
            NivelesLogro::firstOrCreate(
                ['nombre' => $nivel['nombre']], 
                $nivel
            );
        }

        // 2. Catálogo de Posiciones (Con Pesos Estadísticos para evaluar a los entrenadores)
        $posiciones = [
            ['nombre' => 'Medalla de Oro', 'peso_estadistico' => 10],
            ['nombre' => 'Medalla de Plata', 'peso_estadistico' => 7],
            ['nombre' => 'Medalla de Bronce', 'peso_estadistico' => 5],
            ['nombre' => 'Récord (Nacional/Internacional)', 'peso_estadistico' => 12],
            ['nombre' => 'Diploma Deportivo', 'peso_estadistico' => 3], // Muy común en deportes de alto rendimiento
            ['nombre' => 'Participación / Selección', 'peso_estadistico' => 1],
        ];

        foreach ($posiciones as $posicion) {
            PosicionesLogro::firstOrCreate(
                ['nombre' => $posicion['nombre']], 
                $posicion
            );
        }

    }
}