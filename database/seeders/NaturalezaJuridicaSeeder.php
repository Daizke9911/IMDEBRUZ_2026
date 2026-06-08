<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NaturalezaJuridica;

class NaturalezaJuridicaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['nombre' => 'publico', 'descripcion' => 'Si una organización es de naturaleza jurídica pública, significa que está constituida y regulada por el Estado o por entidades gubernamentales.'],
            ['nombre' => 'privado', 'descripcion' => 'Si una organización es de naturaleza jurídica privada, significa que está constituida y regulada por particulares o entidades no gubernamentales.'],
            ['nombre' => 'mixto',   'descripcion' => 'Si una organización es de naturaleza jurídica mixta, significa que combina características tanto de organizaciones públicas como privadas.'],
        ];

        foreach ($items as $item) {
            NaturalezaJuridica::firstOrCreate([
                'nombre' => $item['nombre'],
            ], $item);
        }
    }
}
