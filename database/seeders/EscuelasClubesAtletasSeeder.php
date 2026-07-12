<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;
use App\Models\EscuelasClubes;
use App\Models\TipoOrganizacion;
use App\Models\Persona;
use App\Models\Atleta;
use App\Models\Disciplina;
use App\Models\Nacionalidad;
use App\Models\Genero;

class EscuelasClubesAtletasSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('es_VE');

        DB::transaction(function () use ($faker) {
            
            // 1. Aseguramos que existan diferentes Tipos de Organización
            $nombresTipos = [
                'Club Deportivo', 
                'Escuela Educativa', 
                'Academia Especializada', 
                'Liga Deportiva', 
                'Asociación Civil'
            ];
            
            $tipoIds = [];
            foreach ($nombresTipos as $nombre) {
                $tipo = TipoOrganizacion::firstOrCreate(
                    ['nombre' => $nombre],
                    ['descripcion' => "Clasificación para $nombre"]
                );
                $tipoIds[] = $tipo->id;
            }

            $clubs = [];

            // 2. Crear 15 clubes/escuelas variando el tipo de organización
            for ($i = 1; $i <= 15; $i++) {
                $tipoRandomId = $faker->randomElement($tipoIds);
                $tipoModel = TipoOrganizacion::find($tipoRandomId);
                
                // Generamos un nombre realista adaptado al tipo de organización
                $prefijo = 'Club';
                if ($tipoModel->nombre === 'Escuela Educativa') $prefijo = 'U.E.';
                elseif ($tipoModel->nombre === 'Academia Especializada') $prefijo = 'Academia';
                elseif ($tipoModel->nombre === 'Liga Deportiva') $prefijo = 'Liga';

                $clubs[] = EscuelasClubes::create([
                    'nombre_escuela' => $prefijo . ' ' . $faker->lastName . ' ' . $i,
                    'tipo_organizacion_id' => $tipoRandomId,
                    'direccion' => $faker->address,
                    'telefono_contacto' => '04' . $faker->numerify('12#######'),
                    'correo_contacto' => "contacto{$i}@" . $faker->safeEmailDomain,
                    'fecha_fundacion' => Carbon::now()->subYears($faker->numberBetween(1, 20))->format('Y-m-d'),
                    'club_legal' => $faker->boolean(70), // 70% de probabilidad de ser legal
                    'estatus' => $faker->randomElement(['activo', 'activo', 'inactivo']), // Mayor probabilidad de ser activo
                ]);
            }

            // Datos base para los atletas
            $disciplinaIds = Disciplina::pluck('id')->toArray();
            $nacionalidadId = Nacionalidad::first()->id ?? 1;
            $generoIds = Genero::pluck('id')->toArray();

            // 3. Crear 30 atletas y vincularlos aleatoriamente
            for ($j = 1; $j <= 30; $j++) {
                
                // Generar Persona primero con datos realistas
                $persona = Persona::create([
                    'nombre' => $faker->firstName,
                    'apellido' => $faker->lastName,
                    'cedula' => $faker->unique()->numerify('2#######'),
                    'nacionalidad_id' => $nacionalidadId,
                    'fecha_nacimiento' => Carbon::now()->subYears($faker->numberBetween(10, 25))->format('Y-m-d'),
                    'genero_id' => !empty($generoIds) ? $faker->randomElement($generoIds) : 1,
                ]);

                // Generar el Atleta
                $atleta = Atleta::create([
                    'persona_id' => $persona->id,
                ]);

                // Vincular con un club aleatorio
                $randomClub = $faker->randomElement($clubs);
                $atleta->escuelasClubes()->attach($randomClub->id);

                // Asignar entre 1 y 2 disciplinas aleatorias
                if (!empty($disciplinaIds)) {
                    $atleta->disciplinas()->attach($faker->randomElements($disciplinaIds, rand(1, 2)));
                }
            }
        });
    }
}