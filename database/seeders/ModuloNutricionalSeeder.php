<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\GrupoAlimento;
use App\Models\Alimento;
use App\Models\Atleta;
use App\Models\AtletaMorfologico;
use App\Models\EvaluacionAntropometrica;
use App\Models\PlanNutricional;
use App\Models\PreferenciaAtleta;
use App\Models\RegistroConsumo;
use Carbon\Carbon;

class ModuloNutricionalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear Grupos de Alimentos (Basado en el Sistema de Equivalentes)
        $grupos = [
            ['nombre' => 'Cereales sin grasa', 'kcal_promedio' => 70, 'proteinas_promedio' => 2, 'carbohidratos_p' => 15, 'grasas_promedio' => 0],
            ['nombre' => 'Alimentos de origen animal (Muy bajos en grasa)', 'kcal_promedio' => 40, 'proteinas_promedio' => 7, 'carbohidratos_p' => 0, 'grasas_promedio' => 1],
            ['nombre' => 'Frutas', 'kcal_promedio' => 60, 'proteinas_promedio' => 0, 'carbohidratos_p' => 15, 'grasas_promedio' => 0],
            ['nombre' => 'Grasas sin proteína', 'kcal_promedio' => 45, 'proteinas_promedio' => 0, 'carbohidratos_p' => 0, 'grasas_promedio' => 5],
            ['nombre' => 'Lácteos descremados', 'kcal_promedio' => 95, 'proteinas_promedio' => 9, 'carbohidratos_p' => 12, 'grasas_promedio' => 2],
        ];

        foreach ($grupos as $grupo) {
            GrupoAlimento::firstOrCreate(['nombre' => $grupo['nombre']], $grupo);
        }

        // 2. Crear Alimentos Reales
        $alimentos = [
            ['grupo_id' => 1, 'nombre' => 'Arroz blanco cocido', 'porcion_sugerida' => 45, 'unidad_medida' => 'g', 'descripcion_casa' => '1/4 taza', 'kcal_reales' => 60, 'proteinas_reales' => 1.5, 'carbohidratos_r' => 13, 'grasas_reales' => 0],
            ['grupo_id' => 1, 'nombre' => 'Avena en hojuelas', 'porcion_sugerida' => 30, 'unidad_medida' => 'g', 'descripcion_casa' => '1/3 taza', 'kcal_reales' => 110, 'proteinas_reales' => 4, 'carbohidratos_r' => 19, 'grasas_reales' => 2],
            ['grupo_id' => 2, 'nombre' => 'Pechuga de pollo cocida', 'porcion_sugerida' => 30, 'unidad_medida' => 'g', 'descripcion_casa' => '1/2 palma de mano', 'kcal_reales' => 45, 'proteinas_reales' => 9, 'carbohidratos_r' => 0, 'grasas_reales' => 1],
            ['grupo_id' => 2, 'nombre' => 'Claras de huevo', 'porcion_sugerida' => 66, 'unidad_medida' => 'g', 'descripcion_casa' => '2 piezas', 'kcal_reales' => 35, 'proteinas_reales' => 7, 'carbohidratos_r' => 0, 'grasas_reales' => 0],
            ['grupo_id' => 3, 'nombre' => 'Plátano', 'porcion_sugerida' => 60, 'unidad_medida' => 'g', 'descripcion_casa' => '1/2 pieza', 'kcal_reales' => 55, 'proteinas_reales' => 0.5, 'carbohidratos_r' => 14, 'grasas_reales' => 0],
            ['grupo_id' => 3, 'nombre' => 'Manzana', 'porcion_sugerida' => 130, 'unidad_medida' => 'g', 'descripcion_casa' => '1 pieza mediana', 'kcal_reales' => 65, 'proteinas_reales' => 0.3, 'carbohidratos_r' => 17, 'grasas_reales' => 0.2],
            ['grupo_id' => 4, 'nombre' => 'Aguacate', 'porcion_sugerida' => 30, 'unidad_medida' => 'g', 'descripcion_casa' => '1/3 de pieza', 'kcal_reales' => 48, 'proteinas_reales' => 0.5, 'carbohidratos_r' => 2.5, 'grasas_reales' => 4.5],
            ['grupo_id' => 4, 'nombre' => 'Aceite de oliva', 'porcion_sugerida' => 5, 'unidad_medida' => 'ml', 'descripcion_casa' => '1 cucharadita', 'kcal_reales' => 45, 'proteinas_reales' => 0, 'carbohidratos_r' => 0, 'grasas_reales' => 5],
            ['grupo_id' => 5, 'nombre' => 'Yogur griego natural', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1/2 taza', 'kcal_reales' => 60, 'proteinas_reales' => 10, 'carbohidratos_r' => 4, 'grasas_reales' => 0],
            ['grupo_id' => 5, 'nombre' => 'Leche descremada', 'porcion_sugerida' => 240, 'unidad_medida' => 'ml', 'descripcion_casa' => '1 taza', 'kcal_reales' => 85, 'proteinas_reales' => 8, 'carbohidratos_r' => 12, 'grasas_reales' => 0.5],
        ];

        foreach ($alimentos as $alimento) {
            Alimento::firstOrCreate(['nombre' => $alimento['nombre']], $alimento);
        }

        // Nota: Asumimos que ya tienes al menos 5 atletas registrados en tu tabla 'atletas'.
        // Tomaremos los primeros 5 IDs disponibles para poblar el resto de la data.
        $atletas = Atleta::take(5)->pluck('id');

        if ($atletas->count() < 5) {
            $this->command->warn('Aviso: Asegúrate de tener al menos 5 atletas creados en la tabla personas/atletas antes de correr este seeder para que las relaciones funcionen perfecto.');
            return;
        }

        // 3. Crear Perfiles Morfológicos y Datos de Nutrición por cada atleta
        foreach ($atletas as $index => $atletaId) {
            
            // Atleta Morfológico (Datos estáticos)
            AtletaMorfologico::updateOrCreate(
                ['atleta_id' => $atletaId],
                [
                    'tipo_sangre' => ['O+', 'A+', 'B+', 'AB+', 'O-'][$index % 5],
                    'lateralidad' => ['Diestro', 'Zurdo', 'Ambidiestro','Diestro', 'Zurdo'][$index % 5],
                    'talla_zapato' => rand(38, 45),
                    'talla_mono' => ['S', 'M', 'L', 'XL', 'M'][$index % 5],
                    'talla_franela' => ['S', 'M', 'L', 'XL', 'M'][$index % 5],
                    'talla_short' => ['S', 'M', 'L', 'XL', 'M'][$index % 5],
                    'talla_chaqueta' => ['S', 'M', 'L', 'XL', 'M'][$index % 5],
                    'alergico_medicamentos' => $index === 2 ? true : false, // Un atleta alérgico
                    'especificacion_alergia' => $index === 2 ? 'Ibuprofeno' : null,
                ]
            );

            // 4. Evaluaciones Antropométricas (Variables reales para la fórmula de Cunningham)
            EvaluacionAntropometrica::create([
                'atleta_id' => $atletaId,
                'peso_kg' => [65.5, 72.0, 80.5, 58.0, 90.2][$index],
                'estatura_cm' => [168, 175, 182, 160, 190][$index],
                'pliegue_tricipital' => rand(5, 15) + 0.5,
                'pliegue_subescapular' => rand(7, 20) + 0.5,
                'pliegue_supraespinal' => rand(6, 18) + 0.5,
                'pliegue_abdominal' => rand(8, 25) + 0.5,
                'porcentaje_grasa' => [10.5, 12.0, 14.5, 18.0, 11.2][$index], // Dato crucial
                'porcentaje_musculo' => [48.5, 47.0, 45.5, 40.0, 50.2][$index],
                'fecha_evaluacion' => Carbon::now()->subDays(rand(1, 15)),
            ]);

            // 5. Planes Nutricionales Activos (Los objetivos del modelo matemático)
            PlanNutricional::create([
                'titulo_plan' => "Plan Nutricional - Atleta {$atletaId}",
                'atleta_id' => $atletaId,
                'entrenador_id' => rand(1, 5), // Asumimos que hay al menos 5 entrenadores
                'tipo_dieta' => ['Keto', 'Vegana', 'Omni', 'Paleo', 'Gluten Free'][$index],
                'calorias_objetivo' => [2500, 2800, 3200, 2100, 3500][$index],
                'proteinas_g' => [140, 160, 180, 120, 200][$index],
                'grasas_g' => [65, 75, 85, 55, 95][$index],
                'carbohidratos_g' => [338, 371, 428, 282, 461][$index],
                'fecha_inicio' => Carbon::now()->startOfWeek(),
                'fecha_fin' => Carbon::now()->addMonths(1),
                'activo' => true,
                'observaciones' => "Este plan está diseñado para el atleta {$atletaId} con el objetivo de mejorar su rendimiento y composición corporal.",
            ]);

            // 6. Preferencias (Para que el Chatbot sepa qué recomendar o evitar)
            PreferenciaAtleta::create([
                'atleta_id' => $atletaId,
                'alimento_id' => rand(1, 4), // Le gusta una proteína o cereal
                'tipo_preferencia' => 'gusta',
            ]);

            PreferenciaAtleta::create([
                'atleta_id' => $atletaId,
                'alimento_id' => 10, // Alergia o disgusto por la leche
                'tipo_preferencia' => $index === 1 ? 'alergia' : 'disgusta', 
            ]);

            // 7. Registros de Consumo (Simulando lo que ya comieron hoy)
            for ($j = 0; $j < 3; $j++) {
                $alimentoIdRandom = rand(1, 10);
                $alimento = Alimento::find($alimentoIdRandom);
                
                RegistroConsumo::create([
                    'atleta_id' => $atletaId,
                    'alimento_id' => $alimentoIdRandom,
                    'cantidad_gramos' => $alimento->porcion_sugerida * rand(1, 3), // Comió entre 1 y 3 porciones
                    'fecha_registro' => Carbon::now()->subHours(rand(1, 8)),
                ]);
            }
        }

    }
}