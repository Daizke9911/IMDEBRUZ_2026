<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Atleta;
use App\Models\Alimento;
use App\Models\PlanNutricional;
use App\Models\ConsumoDiario;
use Carbon\Carbon;

class ConsumoSimuladoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Obtenemos los alimentos del diccionario
        $alimentos = Alimento::all();

        if ($alimentos->isEmpty()) {
            $this->command->warn('No hay alimentos en el diccionario. Registra algunos alimentos primero desde el sistema.');
            return;
        }

        // 2. Tomamos 10 atletas aleatorios que ya existen en tu BD
        $atletas = Atleta::inRandomOrder()->take(10)->get();

        if ($atletas->isEmpty()) {
            $this->command->warn('No hay atletas creados en la base de datos.');
            return;
        }

        $hoy = Carbon::now();

        foreach ($atletas as $atleta) {
            // 3. Verificamos si el atleta tiene un plan activo. Si no, le creamos uno simulado.
            $plan = PlanNutricional::where('atleta_id', $atleta->id)
                ->where('activo', true)
                ->first();

            if (!$plan) {
                $plan = PlanNutricional::create([
                    'titulo_plan' => 'Plan de Simulación Seeder',
                    'atleta_id' => $atleta->id,
                    'entrenador_id' => 1, // Se asigna al entrenador con ID 1 por defecto
                    'tipo_dieta' => 'Mantenimiento',
                    'calorias_objetivo' => rand(2200, 2800),
                    'proteinas_g' => rand(130, 160),
                    'carbohidratos_g' => rand(250, 300),
                    'grasas_g' => rand(60, 80),
                    'fecha_inicio' => $hoy->copy()->subDays(10)->format('Y-m-d'),
                    'fecha_fin' => $hoy->copy()->addDays(20)->format('Y-m-d'),
                    'activo' => true,
                ]);
            }

            // 4. Simulamos los consumos de los últimos 7 días (incluyendo hoy)
            for ($i = 6; $i >= 0; $i--) {
                $fechaConsumo = $hoy->copy()->subDays($i);

                // Definimos un menú aleatorio por día: Seguro Desayuno, Almuerzo y Cena, y tal vez Snacks
                $comidasDelDia = ['Desayuno', 'Almuerzo', 'Cena'];
                if (rand(0, 1)) $comidasDelDia[] = 'Snack';
                if (rand(0, 1)) $comidasDelDia[] = 'Snack';

                foreach ($comidasDelDia as $tipoComida) {
                    // Elegimos un alimento aleatorio del diccionario
                    $alimentoRandom = $alimentos->random();
                    
                    // Cantidad de porciones aleatoria (ej: 1.0, 1.5, 2.0 porciones)
                    $porciones = rand(10, 25) / 10; 

                    // 5. Guardamos el consumo diario calculando la "fotografía" de los macros exactos
                    ConsumoDiario::create([
                        'atleta_id' => $atleta->id,
                        'alimento_id' => $alimentoRandom->id,
                        'tipo_comida' => $tipoComida,
                        'cantidad_porciones' => $porciones,
                        'fecha_consumo' => $fechaConsumo->format('Y-m-d'),
                        
                        // Cálculos matemáticos en el momento
                        'kcal_totales' => $alimentoRandom->kcal_reales * $porciones,
                        'proteinas_totales' => $alimentoRandom->proteinas_reales * $porciones,
                        'carbohidratos_totales' => $alimentoRandom->carbohidratos_r * $porciones, 
                        'grasas_totales' => $alimentoRandom->grasas_reales * $porciones,
                    ]);
                }
            }
        }

        $this->command->info('¡Éxito! Se han simulado planes y 7 días de comidas para 10 atletas.');
    }
}