<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Faker\Factory as Faker;

use App\Models\Persona;
use App\Models\Atleta;
use App\Models\AtletaAcademia;
use App\Models\AtletaMorfologico;
use App\Models\Disciplina;
use App\Models\EscuelasClubes;
use App\Models\TipoOrganizacion;
use App\Models\Genero;
use App\Models\Nacionalidad;

class AtletaPruebaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('es_VE');

        // Obtenemos IDs base (Asumiendo que tienes al menos 1 de cada uno)
        $generoIds = Genero::pluck('id')->toArray();
        $nacionalidadId = Nacionalidad::first()->id ?? 1;

        // 1. Aseguramos que existan Disciplinas
        if (Disciplina::count() === 0) {
            $nombresDisciplinas = ['Fútbol', 'Baloncesto', 'Voleibol', 'Atletismo', 'Natación', 'Béisbol', 'Gimnasia'];
            foreach ($nombresDisciplinas as $d) {
                Disciplina::create(['nombre_disciplina' => $d, 'descripcion' => 'Deporte base']);
            }
        }

        // 2. Aseguramos que exista el Tipo de Organización "Escuela Educativa"
        $tipoEscuela = TipoOrganizacion::firstOrCreate(
            ['nombre' => 'Escuela Educativa'],
            ['descripcion' => 'Institución académica formal']
        );

        // 3. Aseguramos que existan Clubes/Escuelas Deportivas
        if (EscuelasClubes::where('tipo_organizacion_id', '!=', $tipoEscuela->id)->count() === 0) {
            for ($i = 1; $i <= 4; $i++) {
                EscuelasClubes::create([
                    'nombre_escuela' => "Escuela de Talentos IMDEBRUZ $i", 
                    'estatus' => 'activo'
                ]);
            }
        }

        // 4. Creamos los Colegios en el catálogo de EscuelasClubes
        $nombresColegios = ['U.E.N. Juan Antonio Sucre', 'Liceo Bolivariano Bruzual', 'Escuela Básica El Centro', 'Colegio Privado San José', 'U.E. Ezequiel Zamora'];
        $escuelasEducativasIds = [];
        
        foreach ($nombresColegios as $colegio) {
            $escuela = EscuelasClubes::firstOrCreate(
                ['nombre_escuela' => $colegio],
                ['tipo_organizacion_id' => $tipoEscuela->id, 'estatus' => 'activo']
            );
            $escuelasEducativasIds[] = $escuela->id;
        }

        $disciplinasIds = Disciplina::pluck('id')->toArray();
        $clubesDeportivosIds = EscuelasClubes::where('tipo_organizacion_id', '!=', $tipoEscuela->id)
                                             ->orWhereNull('tipo_organizacion_id')
                                             ->pluck('id')->toArray();
        
        $nivelesAcademicos = ['primaria', 'secundaria', 'preparatoria', 'universidad'];

        for ($i = 0; $i < 15; $i++) {
            
            // DEMOGRAFÍA
            $fechaNacimiento = Carbon::now()->subYears($faker->numberBetween(6, 25))->subDays($faker->numberBetween(1, 300));
            
            $persona = Persona::create([
                'nombre' => $faker->firstName,
                'apellido' => $faker->lastName,
                'cedula' => $faker->unique()->numerify('########'),
                'nacionalidad_id' => $nacionalidadId,
                'correo' => $faker->unique()->safeEmail,
                'fecha_nacimiento' => $fechaNacimiento->format('Y-m-d'),
                'genero_id' => !empty($generoIds) ? $faker->randomElement($generoIds) : 1,
            ]);

            // REGISTRO DEL ATLETA
            $fechaRegistro = Carbon::now()->subDays($faker->numberBetween(1, 240));
            
            $atleta = Atleta::create([
                'persona_id' => $persona->id,
                'observaciones' => $faker->sentence(),
                'created_at' => $fechaRegistro,
                'updated_at' => $fechaRegistro,
            ]);

            // ASIGNACIÓN DEPORTIVA (Disciplinas y Clubes)
            if (!empty($disciplinasIds)) {
                $atleta->disciplinas()->attach($faker->randomElements($disciplinasIds, rand(1, 2)));
            }
            if (!empty($clubesDeportivosIds)) {
                $atleta->escuelasClubes()->attach($faker->randomElement($clubesDeportivosIds));
            }

            // PERFIL ACADÉMICO (Vínculo relacional)
            $nivel = $faker->randomElement($nivelesAcademicos);
            AtletaAcademia::create([
                'atleta_id' => $atleta->id,
                'nivel_academico' => $nivel,
                'institucion_id' => $faker->randomElement($escuelasEducativasIds), // <- Nuevo vínculo relacional
                'grado' => $faker->randomElement(['1er Año', '3er Año', '5to Grado', '6to Grado']),
                'turno' => $faker->randomElement(['manana', 'tarde', 'integral', 'noche']),
            ]);
        }
    }
}