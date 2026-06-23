<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Faker\Factory as Faker;
use OwenIt\Auditing\Models\Audit;

use App\Models\User;
use App\Models\Persona;
use App\Models\Entrenador;
use App\Models\Disciplina;
use App\Models\EscuelasClubes;
use App\Models\Atleta;
use App\Models\Genero;
use App\Models\Nacionalidad;
use Spatie\Permission\Models\Role;

class EntrenadorPruebaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('es_VE');

        // Aseguramos de que el rol exista
        Role::firstOrCreate(['name' => 'entrenador', 'guard_name' => 'web']);

        // Obtenemos IDs base para las llaves foráneas (Asumiendo que tienes al menos 1 de cada uno en tu BD)
        $generoId = Genero::inRandomOrder()->first()->id ?? 1;
        $nacionalidadId = Nacionalidad::inRandomOrder()->first()->id ?? 1;

        // Creamos 5 disciplinas de prueba si no hay ninguna
        if (Disciplina::count() === 0) {
            $disciplinas = ['Fútbol', 'Baloncesto', 'Voleibol', 'Atletismo', 'Natación'];
            foreach ($disciplinas as $d) {
                Disciplina::create(['nombre_disciplina' => $d, 'descripcion' => 'Disciplina de prueba']);
            }
        }

        // Creamos 3 escuelas de prueba si no hay ninguna
        if (EscuelasClubes::count() === 0) {
            for ($i = 1; $i <= 3; $i++) {
                EscuelasClubes::create([
                    'nombre_escuela' => "Club Deportivo IMDEBRUZ $i",
                    'estatus' => 'activo'
                ]);
            }
        }

        $disciplinasIds = Disciplina::pluck('id')->toArray();
        $escuelasIds = EscuelasClubes::pluck('id')->toArray();
        $atletasIds = Atleta::pluck('id')->toArray(); // Por si ya tienes atletas creados

        for ($i = 0; $i < 15; $i++) {
            
            // 1. ALIMENTA LA ESTADÍSTICA DE DEMOGRAFÍA (Edades distribuidas entre 20 y 60 años)
            $fechaNacimiento = Carbon::now()->subYears($faker->numberBetween(20, 60))->format('Y-m-d');
            
            $persona = Persona::create([
                'nombre' => $faker->firstName,
                'apellido' => $faker->lastName,
                'cedula' => $faker->unique()->numerify('########'),
                'nacionalidad_id' => $nacionalidadId,
                'correo' => $faker->unique()->safeEmail,
                'fecha_nacimiento' => $fechaNacimiento,
                'genero_id' => $generoId,
            ]);

            // 2. CREACIÓN DE USUARIO (Requisito para estadísticas de Actividad)
            $user = User::create([
                'persona_id' => $persona->id,
                'password' => Hash::make('password'),
                'primera_sesion' => false,
            ]);
            $user->assignRole('entrenador');

            // 3. ALIMENTA LA LÍNEA DE TIEMPO Y EXPERIENCIA (Fechas de ingreso distribuidas en los últimos 8 meses)
            $fechaIngreso = Carbon::now()->subDays($faker->numberBetween(1, 240));
            $experiencia = $faker->numberBetween(0, 15); // De Junior a Máster

            $entrenador = Entrenador::create([
                'persona_id' => $persona->id,
                'disciplina_id' => $faker->randomElement($disciplinasIds),
                'experiencia_anios' => $experiencia,
                'fecha_ingreso' => $fechaIngreso->format('Y-m-d'),
                'created_at' => $fechaIngreso, // Forzamos el created_at para el histórico
                'updated_at' => $fechaIngreso,
            ]);

            // 4. ALIMENTA LA ESTADÍSTICA DE COBERTURA LOGÍSTICA
            // Asignamos el entrenador a entre 1 y 2 escuelas al azar
            $entrenador->lugaresDeTrabajo()->attach(
                $faker->randomElements($escuelasIds, rand(1, min(2, count($escuelasIds)))),
                ['rol' => 'Instructor Principal']
            );

            // 5. ALIMENTA LA CARGA DE TRABAJO (Atletas asignados)
            if (count($atletasIds) > 0) {
                // Si tienes atletas, le asignamos entre 0 y 10
                $entrenador->atletas()->attach(
                    $faker->randomElements($atletasIds, rand(0, min(10, count($atletasIds))))
                );
            }

            // 6. ALIMENTA EL TOP DE ACTIVIDAD (Simulamos que este usuario hizo acciones en el sistema)
            $numeroAcciones = $faker->numberBetween(0, 25);
            for ($j = 0; $j < $numeroAcciones; $j++) {
                Audit::create([
                    'user_type' => User::class,
                    'user_id' => $user->id,
                    'event' => 'updated',
                    'auditable_type' => Entrenador::class,
                    'auditable_id' => $entrenador->id,
                    'old_values' => [],
                    'new_values' => [],
                    'url' => 'http://localhost/entrenadores',
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'Seeder de Prueba',
                    'created_at' => Carbon::now()->subDays(rand(1, 10)),
                ]);
            }
        }
    }
}