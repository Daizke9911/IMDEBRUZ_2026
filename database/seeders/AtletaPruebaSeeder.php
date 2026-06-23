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

        // Aseguramos que existan Disciplinas
        if (Disciplina::count() === 0) {
            $nombresDisciplinas = ['Fútbol', 'Baloncesto', 'Voleibol', 'Atletismo', 'Natación', 'Béisbol', 'Gimnasia'];
            foreach ($nombresDisciplinas as $d) {
                Disciplina::create(['nombre_disciplina' => $d, 'descripcion' => 'Deporte base']);
            }
        }

        // Aseguramos que existan Clubes/Escuelas
        if (EscuelasClubes::count() === 0) {
            for ($i = 1; $i <= 4; $i++) {
                EscuelasClubes::create(['nombre_escuela' => "Escuela de Talentos IMDEBRUZ $i", 'estatus' => 'activo']);
            }
        }

        $disciplinasIds = Disciplina::pluck('id')->toArray();
        $escuelasIds = EscuelasClubes::pluck('id')->toArray();
        
        // Nombres de instituciones educativas simuladas para el Top Colegios
        $colegios = ['U.E.N. Juan Antonio Sucre', 'Liceo Bolivariano Bruzual', 'Escuela Básica El Centro', 'Colegio Privado San José', 'U.E. Ezequiel Zamora'];
        $nivelesAcademicos = ['primaria', 'secundaria', 'preparatoria', 'universidad'];

        for ($i = 0; $i < 15; $i++) {
            
            // 1. DEMOGRAFÍA: Generamos edades entre 6 y 25 años para cubrir Sub-10, Sub-15, Sub-20 y Adultos
            $fechaNacimiento = Carbon::now()->subYears($faker->numberBetween(6, 25))->subDays($faker->numberBetween(1, 300));
            
            $persona = Persona::create([
                'nombre' => $faker->firstName,
                'apellido' => $faker->lastName,
                'cedula' => $faker->unique()->numerify('########'),
                'nacionalidad_id' => $nacionalidadId,
                'correo' => $faker->unique()->safeEmail,
                'fecha_nacimiento' => $fechaNacimiento->format('Y-m-d'),
                'genero_id' => $faker->randomElement($generoIds) ?? 1,
            ]);

            // 2. REGISTRO DEL ATLETA E HISTÓRICO: Distribuimos las fechas de registro en los últimos 8 meses
            $fechaRegistro = Carbon::now()->subDays($faker->numberBetween(1, 240));
            
            $atleta = Atleta::create([
                'persona_id' => $persona->id,
                'observaciones' => $faker->sentence(),
                'created_at' => $fechaRegistro, // Manipulamos created_at para la gráfica de Línea de Tiempo
                'updated_at' => $fechaRegistro,
            ]);

            // 3. ASIGNACIÓN DEPORTIVA (Disciplinas y Clubes)
            // Le asignamos 1 o 2 disciplinas
            $atleta->disciplinas()->attach($faker->randomElements($disciplinasIds, rand(1, 2)));
            // Le asignamos 1 escuela o club
            $atleta->escuelasClubes()->attach($faker->randomElement($escuelasIds));

            // 4. PERFIL ACADÉMICO (Alimenta el Nivel Académico y Top Colegios)
            // PERFIL ACADÉMICO
            $nivel = $faker->randomElement($nivelesAcademicos);
            AtletaAcademia::create([
                'atleta_id' => $atleta->id,
                'nivel_academico' => $nivel,
                'nombre_institucion' => $nivel === 'ninguno' ? null : $faker->randomElement($colegios),
                'grado' => $nivel === 'ninguno' ? null : $faker->randomElement(['1er Año', '3er Año', '5to Grado', '6to Grado']),
                'turno' => $nivel === 'ninguno' ? null : $faker->randomElement(['manana', 'tarde', 'integral', 'noche']),
            ]);

            // 5. PERFIL MÉDICO/MORFOLÓGICO (Alimenta el indicador de Alergias)
            // Damos un 25% de probabilidad de que sea alérgico a un medicamento
            $esAlergico = $faker->boolean(25);
            
            AtletaMorfologico::create([
                'atleta_id' => $atleta->id,
                'estatura' => $faker->randomFloat(2, 1.20, 1.95), // Metros
                'peso' => $faker->randomFloat(2, 30, 95), // Kg
                'alergico_medicamentos' => $esAlergico,
                'especificacion_alergia' => $esAlergico ? $faker->randomElement(['Ibuprofeno', 'Penicilina', 'Aspirina', 'Amoxicilina']) : null,
            ]);
        }
    }
}