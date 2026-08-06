<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PlanFisico;
use App\Models\PlanFisicoPrueba;
use App\Models\PlanFisicoResultado;
use App\Models\Atleta;
use App\Models\Entrenador;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DemoPlanFisicoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Generando datos de prueba para las Estadísticas de Planes Físicos...');

        $atletas = Atleta::pluck('id')->toArray();
        $entrenadores = Entrenador::pluck('id')->toArray();

        if (empty($atletas) || empty($entrenadores)) {
            $this->command->error('No hay atletas o entrenadores registrados en la BD. Se requiere al menos uno de cada uno.');
            return;
        }

        $estados = ['activo', 'activo', 'activo', 'activo', 'completado', 'completado', 'finalizado', 'inactivo'];
        $nombresPruebas = ['Test de Cooper', 'Flexiones en 1 min', 'Salto Vertical', 'Velocidad 50m', 'Abdominales en 1 min', 'Prueba de Agilidad de Illinois', 'Sentadillas', 'Dominadas'];
        $nombresPlanes = ['Plan de Acondicionamiento Base', 'Plan de Desarrollo de Fuerza', 'Plan de Resistencia Cardiovascular', 'Programa Pre-competitivo', 'Recuperación Activa', 'Plan de Hipertrofia', 'Acondicionamiento General', 'Plan de Potencia Explosiva'];

        DB::transaction(function () use ($atletas, $entrenadores, $estados, $nombresPruebas, $nombresPlanes) {
            // Generar 35 planes distribuidos en los últimos 6 meses
            for ($i = 0; $i < 35; $i++) {
                // Fecha aleatoria en los últimos 6 meses
                $daysAgo = rand(1, 180);
                $createdAt = Carbon::now()->subDays($daysAgo);
                
                $plan = PlanFisico::create([
                    'entrenador_id' => $entrenadores[array_rand($entrenadores)],
                    'atleta_id' => $atletas[array_rand($atletas)],
                    'nombre_plan' => $nombresPlanes[array_rand($nombresPlanes)] . ' ' . rand(1, 100),
                    'descripcion' => 'Descripción generada automáticamente para la demostración.',
                    'objetivos' => 'Objetivos generados automáticamente.',
                    'fecha_inicio' => $createdAt->copy()->format('Y-m-d'),
                    'fecha_fin' => $createdAt->copy()->addDays(rand(30, 90))->format('Y-m-d'),
                    'estado' => $estados[array_rand($estados)],
                    'observaciones' => 'Datos de demostración.',
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                // Generar entre 2 y 5 pruebas para este plan
                $numPruebas = rand(2, 5);
                $pruebasAsignadas = (array) array_rand(array_flip($nombresPruebas), $numPruebas);

                foreach ($pruebasAsignadas as $nombrePrueba) {
                    $prueba = PlanFisicoPrueba::create([
                        'plan_fisico_id' => $plan->id,
                        'nombre_prueba' => $nombrePrueba,
                        'unidad_medida' => 'reps/seg', // Simplificado
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);

                    // Si el plan no está inactivo, generar 1 o 2 resultados
                    if ($plan->estado !== 'inactivo') {
                        $numResultados = rand(1, 2);
                        for ($j = 0; $j < $numResultados; $j++) {
                            // Fecha de registro posterior a la creación del plan pero antes de hoy
                            $daysAfterPlan = rand(1, 20);
                            $fechaRegistro = $createdAt->copy()->addDays($daysAfterPlan);
                            
                            // Asegurar que no esté en el futuro
                            if ($fechaRegistro->isAfter(Carbon::now())) {
                                $fechaRegistro = Carbon::now();
                            }

                            PlanFisicoResultado::create([
                                'atleta_id' => $plan->atleta_id,
                                'plan_fisico_prueba_id' => $prueba->id,
                                'resultado' => (string) rand(10, 100),
                                'fecha_registro' => $fechaRegistro,
                                'created_at' => $fechaRegistro,
                                'updated_at' => $fechaRegistro,
                            ]);
                        }
                    }
                }
            }
        });

        $this->command->info('✅ ¡Datos de prueba generados con éxito! Ahora tus gráficas tendrán vida.');
    }
}
