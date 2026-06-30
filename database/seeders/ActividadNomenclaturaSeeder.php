<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ActividadNomenclatura;

class ActividadNomenclaturaSeeder extends Seeder
{
    public function run(): void
    {
        $nomenclaturas = [
            [
                'codigo' => 'ENT-FIS',
                'descripcion' => 'Entrenamiento Físico General',
                'color_hex' => '#3b82f6', // blue-500
            ],
            [
                'codigo' => 'ENT-TAC',
                'descripcion' => 'Entrenamiento Táctico / Técnico',
                'color_hex' => '#10b981', // emerald-500
            ],
            [
                'codigo' => 'CMP-NAC',
                'descripcion' => 'Competición Nacional',
                'color_hex' => '#f59e0b', // amber-500
            ],
            [
                'codigo' => 'CMP-REG',
                'descripcion' => 'Competición Regional / Estadal',
                'color_hex' => '#8b5cf6', // purple-500
            ],
            [
                'codigo' => 'MED-RUT',
                'descripcion' => 'Chequeo Médico y Fisioterapia',
                'color_hex' => '#ef4444', // red-500
            ],
            [
                'codigo' => 'LOG-REU',
                'descripcion' => 'Reunión Logística / Técnica',
                'color_hex' => '#64748b', // slate-500
            ],
            [
                'codigo' => 'TAL-TRA',
                'descripcion' => 'Taller',
                'color_hex' => '#0ea5e9', // sky-500
            ],
            [
                'codigo' => 'MAS-GEN',
                'descripcion' => 'Masificación',
                'color_hex' => '#14b8a6', // teal-500
            ],
            [
                'codigo' => 'EVT-CAS',
                'descripcion' => 'Evento Casual',
                'color_hex' => '#f97316', // orange-500
            ],
        ];

        foreach ($nomenclaturas as $nomenclatura) {
            ActividadNomenclatura::updateOrCreate(
                ['codigo' => $nomenclatura['codigo']],
                $nomenclatura
            );
        }
    }
}