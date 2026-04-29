<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CargoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('cargos')->insertOrIgnore([
            ['nombre_cargo' => 'presidente/a', 'descripcion' => 'Responsable de la dirección general y toma de decisiones.'],
            ['nombre_cargo' => 'secretario/a', 'descripcion' => 'Encargado/a de la documentación, actas y comunicación interna.'],
            ['nombre_cargo' => 'promotor/ra', 'descripcion' => 'Responsable de la difusión y captación de miembros.'],
            ['nombre_cargo' => 'tesorero/a', 'descripcion' => 'Gestor/a de los fondos y la contabilidad.'],
            ['nombre_cargo' => 'coordinador/a', 'descripcion' => 'Organiza actividades y coordina al equipo.'],
            ['nombre_cargo' => 'vocal', 'descripcion' => 'Miembro con funciones de apoyo y representación.'],
        ]);
    }
}
