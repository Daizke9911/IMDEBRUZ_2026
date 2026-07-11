<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GrupoAlimento;
use App\Models\Alimento;

class DiccionarioAlimentosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Limpieza segura y nativa de Laravel (primero los hijos, luego los padres)
        Alimento::query()->delete();
        GrupoAlimento::query()->delete();

        // 2. El catálogo de alimentos
        $catalogo = [
            // ==========================================
            // GRUPO 1: PROTEÍNAS DE ORIGEN ANIMAL
            // ==========================================
            [
                'grupo' => ['nombre' => 'Proteínas Magras y Carnes', 'kcal_promedio' => 150, 'proteinas_promedio' => 25, 'carbohidratos_p' => 0, 'grasas_promedio' => 5],
                'alimentos' => [
                    ['nombre' => 'Pechuga de Pollo (Sin Piel)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1 filete mediano', 'kcal_reales' => 165, 'proteinas_reales' => 31, 'carbohidratos_r' => 0, 'grasas_reales' => 3.6],
                    ['nombre' => 'Carne de Res Magra (Muchacho/Ganso)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1 bistec', 'kcal_reales' => 143, 'proteinas_reales' => 26, 'carbohidratos_r' => 0, 'grasas_reales' => 3.5],
                    ['nombre' => 'Carne Mechada (Cocida)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1/2 taza', 'kcal_reales' => 210, 'proteinas_reales' => 28, 'carbohidratos_r' => 2, 'grasas_reales' => 9],
                    ['nombre' => 'Huevo Entero', 'porcion_sugerida' => 50, 'unidad_medida' => 'unidad', 'descripcion_casa' => '1 huevo grande', 'kcal_reales' => 72, 'proteinas_reales' => 6.3, 'carbohidratos_r' => 0.4, 'grasas_reales' => 4.8],
                    ['nombre' => 'Claras de Huevo', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '3 claras aprox.', 'kcal_reales' => 52, 'proteinas_reales' => 11, 'carbohidratos_r' => 0.7, 'grasas_reales' => 0.2],
                    ['nombre' => 'Atún al Natural (Enlatado)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1/2 lata escurrida', 'kcal_reales' => 116, 'proteinas_reales' => 25.5, 'carbohidratos_r' => 0, 'grasas_reales' => 0.8],
                    ['nombre' => 'Pescado Blanco (Merluza/Curbina)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1 filete', 'kcal_reales' => 90, 'proteinas_reales' => 19, 'carbohidratos_r' => 0, 'grasas_reales' => 1.5],
                ]
            ],

            // ==========================================
            // GRUPO 2: CARBOHIDRATOS Y TUBÉRCULOS
            // ==========================================
            [
                'grupo' => ['nombre' => 'Carbohidratos y Tubérculos', 'kcal_promedio' => 130, 'proteinas_promedio' => 3, 'carbohidratos_p' => 28, 'grasas_promedio' => 0.5],
                'alimentos' => [
                    ['nombre' => 'Harina de Maíz Precocida (Blanca/Amarilla)', 'porcion_sugerida' => 50, 'unidad_medida' => 'g', 'descripcion_casa' => '1 arepa mediana (peso en crudo)', 'kcal_reales' => 180, 'proteinas_reales' => 4, 'carbohidratos_r' => 39, 'grasas_reales' => 1],
                    ['nombre' => 'Arroz Blanco (Cocido)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1/2 taza', 'kcal_reales' => 130, 'proteinas_reales' => 2.7, 'carbohidratos_r' => 28, 'grasas_reales' => 0.3],
                    ['nombre' => 'Pasta de Sémola (Cocida)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1/2 taza', 'kcal_reales' => 158, 'proteinas_reales' => 5.8, 'carbohidratos_r' => 31, 'grasas_reales' => 0.9],
                    ['nombre' => 'Plátano Maduro (Horneado/Hervido)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1/2 plátano mediano', 'kcal_reales' => 122, 'proteinas_reales' => 1.3, 'carbohidratos_r' => 31.8, 'grasas_reales' => 0.4],
                    ['nombre' => 'Yuca (Hervida)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1 trozo mediano', 'kcal_reales' => 160, 'proteinas_reales' => 1.4, 'carbohidratos_r' => 38, 'grasas_reales' => 0.3],
                    ['nombre' => 'Papa (Hervida)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1 papa mediana', 'kcal_reales' => 86, 'proteinas_reales' => 1.7, 'carbohidratos_r' => 20, 'grasas_reales' => 0.1],
                    ['nombre' => 'Avena en Hojuelas', 'porcion_sugerida' => 40, 'unidad_medida' => 'g', 'descripcion_casa' => '4 cucharadas colmadas', 'kcal_reales' => 155, 'proteinas_reales' => 5.3, 'carbohidratos_r' => 27, 'grasas_reales' => 2.8],
                    ['nombre' => 'Casabe', 'porcion_sugerida' => 30, 'unidad_medida' => 'g', 'descripcion_casa' => '1 torta pequeña', 'kcal_reales' => 102, 'proteinas_reales' => 0.4, 'carbohidratos_r' => 25, 'grasas_reales' => 0],
                ]
            ],

            // ==========================================
            // GRUPO 3: GRANOS Y LEGUMINOSAS
            // ==========================================
            [
                'grupo' => ['nombre' => 'Granos y Leguminosas', 'kcal_promedio' => 120, 'proteinas_promedio' => 8, 'carbohidratos_p' => 20, 'grasas_promedio' => 0.5],
                'alimentos' => [
                    ['nombre' => 'Caraotas Negras (Cocidas)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1/2 taza', 'kcal_reales' => 132, 'proteinas_reales' => 8.9, 'carbohidratos_r' => 23.7, 'grasas_reales' => 0.5],
                    ['nombre' => 'Lentejas (Cocidas)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1/2 taza', 'kcal_reales' => 116, 'proteinas_reales' => 9, 'carbohidratos_r' => 20, 'grasas_reales' => 0.4],
                    ['nombre' => 'Frijoles Blancos/Bayos (Cocidos)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1/2 taza', 'kcal_reales' => 139, 'proteinas_reales' => 9.7, 'carbohidratos_r' => 25, 'grasas_reales' => 0.4],
                    ['nombre' => 'Garbanzos (Cocidos)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1/2 taza', 'kcal_reales' => 164, 'proteinas_reales' => 8.9, 'carbohidratos_r' => 27.4, 'grasas_reales' => 2.6],
                ]
            ],

            // ==========================================
            // GRUPO 4: LÁCTEOS Y DERIVADOS
            // ==========================================
            [
                'grupo' => ['nombre' => 'Lácteos y Derivados', 'kcal_promedio' => 110, 'proteinas_promedio' => 6, 'carbohidratos_p' => 5, 'grasas_promedio' => 7],
                'alimentos' => [
                    ['nombre' => 'Queso Blanco Duro (Llanero/Rallado)', 'porcion_sugerida' => 30, 'unidad_medida' => 'g', 'descripcion_casa' => '2 cucharadas colmadas', 'kcal_reales' => 95, 'proteinas_reales' => 7, 'carbohidratos_r' => 1, 'grasas_reales' => 7],
                    ['nombre' => 'Queso Paisa / Queso Fresco', 'porcion_sugerida' => 30, 'unidad_medida' => 'g', 'descripcion_casa' => '1 rebanada gruesa', 'kcal_reales' => 85, 'proteinas_reales' => 6, 'carbohidratos_r' => 1, 'grasas_reales' => 6],
                    ['nombre' => 'Suero de Leche', 'porcion_sugerida' => 15, 'unidad_medida' => 'ml', 'descripcion_casa' => '1 cucharada', 'kcal_reales' => 15, 'proteinas_reales' => 0.5, 'carbohidratos_r' => 1.5, 'grasas_reales' => 0.8],
                    ['nombre' => 'Leche Líquida Completa', 'porcion_sugerida' => 200, 'unidad_medida' => 'ml', 'descripcion_casa' => '1 vaso mediano', 'kcal_reales' => 122, 'proteinas_reales' => 6.5, 'carbohidratos_r' => 9.5, 'grasas_reales' => 6.5],
                    ['nombre' => 'Leche Líquida Descremada', 'porcion_sugerida' => 200, 'unidad_medida' => 'ml', 'descripcion_casa' => '1 vaso mediano', 'kcal_reales' => 70, 'proteinas_reales' => 6.8, 'carbohidratos_r' => 10, 'grasas_reales' => 0.4],
                    ['nombre' => 'Yogur Natural (Sin Azúcar)', 'porcion_sugerida' => 150, 'unidad_medida' => 'g', 'descripcion_casa' => '1 envase individual', 'kcal_reales' => 95, 'proteinas_reales' => 5.2, 'carbohidratos_r' => 7, 'grasas_reales' => 4.9],
                ]
            ],

            // ==========================================
            // GRUPO 5: GRASAS SALUDABLES
            // ==========================================
            [
                'grupo' => ['nombre' => 'Grasas Saludables', 'kcal_promedio' => 140, 'proteinas_promedio' => 2, 'carbohidratos_p' => 4, 'grasas_promedio' => 14],
                'alimentos' => [
                    ['nombre' => 'Aguacate', 'porcion_sugerida' => 50, 'unidad_medida' => 'g', 'descripcion_casa' => '1/4 de aguacate mediano', 'kcal_reales' => 80, 'proteinas_reales' => 1, 'carbohidratos_r' => 4.2, 'grasas_reales' => 7.3],
                    ['nombre' => 'Aceite de Oliva', 'porcion_sugerida' => 15, 'unidad_medida' => 'ml', 'descripcion_casa' => '1 cucharada', 'kcal_reales' => 119, 'proteinas_reales' => 0, 'carbohidratos_r' => 0, 'grasas_reales' => 13.5],
                    ['nombre' => 'Maní Tostado (Sin Sal)', 'porcion_sugerida' => 30, 'unidad_medida' => 'g', 'descripcion_casa' => '1 puñado', 'kcal_reales' => 170, 'proteinas_reales' => 7.3, 'carbohidratos_r' => 4.8, 'grasas_reales' => 14.8],
                    ['nombre' => 'Mantequilla de Maní (Natural)', 'porcion_sugerida' => 15, 'unidad_medida' => 'g', 'descripcion_casa' => '1 cucharada', 'kcal_reales' => 94, 'proteinas_reales' => 4, 'carbohidratos_r' => 3, 'grasas_reales' => 8],
                ]
            ],

            // ==========================================
            // GRUPO 6: FRUTAS
            // ==========================================
            [
                'grupo' => ['nombre' => 'Frutas', 'kcal_promedio' => 60, 'proteinas_promedio' => 1, 'carbohidratos_p' => 15, 'grasas_promedio' => 0],
                'alimentos' => [
                    ['nombre' => 'Cambur / Banana', 'porcion_sugerida' => 1, 'unidad_medida' => 'unidad', 'descripcion_casa' => '1 mediano (118g)', 'kcal_reales' => 105, 'proteinas_reales' => 1.3, 'carbohidratos_r' => 27, 'grasas_reales' => 0.4],
                    ['nombre' => 'Lechosa / Papaya', 'porcion_sugerida' => 150, 'unidad_medida' => 'g', 'descripcion_casa' => '1 taza picada', 'kcal_reales' => 65, 'proteinas_reales' => 0.7, 'carbohidratos_r' => 16.5, 'grasas_reales' => 0.2],
                    ['nombre' => 'Mango', 'porcion_sugerida' => 150, 'unidad_medida' => 'g', 'descripcion_casa' => '1 taza picada', 'kcal_reales' => 90, 'proteinas_reales' => 1.2, 'carbohidratos_r' => 22.5, 'grasas_reales' => 0.6],
                    ['nombre' => 'Piña', 'porcion_sugerida' => 150, 'unidad_medida' => 'g', 'descripcion_casa' => '1 taza picada', 'kcal_reales' => 75, 'proteinas_reales' => 0.8, 'carbohidratos_r' => 19.5, 'grasas_reales' => 0.2],
                    ['nombre' => 'Guayaba', 'porcion_sugerida' => 1, 'unidad_medida' => 'unidad', 'descripcion_casa' => '1 unidad mediana', 'kcal_reales' => 37, 'proteinas_reales' => 1.4, 'carbohidratos_r' => 8, 'grasas_reales' => 0.5],
                    ['nombre' => 'Manzana (Con Piel)', 'porcion_sugerida' => 1, 'unidad_medida' => 'unidad', 'descripcion_casa' => '1 mediana', 'kcal_reales' => 95, 'proteinas_reales' => 0.5, 'carbohidratos_r' => 25, 'grasas_reales' => 0.3],
                    ['nombre' => 'Mandarina', 'porcion_sugerida' => 1, 'unidad_medida' => 'unidad', 'descripcion_casa' => '1 mediana', 'kcal_reales' => 47, 'proteinas_reales' => 0.7, 'carbohidratos_r' => 12, 'grasas_reales' => 0.3],
                ]
            ],

            // ==========================================
            // GRUPO 7: VERDURAS Y HORTALIZAS
            // ==========================================
            [
                'grupo' => ['nombre' => 'Verduras y Hortalizas', 'kcal_promedio' => 25, 'proteinas_promedio' => 1, 'carbohidratos_p' => 5, 'grasas_promedio' => 0],
                'alimentos' => [
                    ['nombre' => 'Tomate Fresco', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1 tomate mediano', 'kcal_reales' => 18, 'proteinas_reales' => 0.9, 'carbohidratos_r' => 3.9, 'grasas_reales' => 0.2],
                    ['nombre' => 'Cebolla', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1 cebolla mediana', 'kcal_reales' => 40, 'proteinas_reales' => 1.1, 'carbohidratos_r' => 9.3, 'grasas_reales' => 0.1],
                    ['nombre' => 'Calabacín', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1/2 taza picado', 'kcal_reales' => 17, 'proteinas_reales' => 1.2, 'carbohidratos_r' => 3.1, 'grasas_reales' => 0.3],
                    ['nombre' => 'Zanahoria (Hervida)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1 zanahoria mediana', 'kcal_reales' => 35, 'proteinas_reales' => 0.8, 'carbohidratos_r' => 8.2, 'grasas_reales' => 0.2],
                    ['nombre' => 'Auyama / Calabaza (Hervida)', 'porcion_sugerida' => 100, 'unidad_medida' => 'g', 'descripcion_casa' => '1/2 taza en cubos', 'kcal_reales' => 20, 'proteinas_reales' => 0.7, 'carbohidratos_r' => 4.9, 'grasas_reales' => 0.1],
                    ['nombre' => 'Espinaca (Cruda)', 'porcion_sugerida' => 30, 'unidad_medida' => 'g', 'descripcion_casa' => '1 taza', 'kcal_reales' => 7, 'proteinas_reales' => 0.9, 'carbohidratos_r' => 1.1, 'grasas_reales' => 0.1],
                    ['nombre' => 'Brócoli (Crudo)', 'porcion_sugerida' => 90, 'unidad_medida' => 'g', 'descripcion_casa' => '1 taza picado', 'kcal_reales' => 31, 'proteinas_reales' => 2.6, 'carbohidratos_r' => 6, 'grasas_reales' => 0.3],
                ]
            ],
        ];

        foreach ($catalogo as $item) {
            $grupoCreado = GrupoAlimento::create($item['grupo']);

            foreach ($item['alimentos'] as $alimento) {
                $alimento['grupo_id'] = $grupoCreado->id;
                Alimento::create($alimento);
            }
        }
    }
}