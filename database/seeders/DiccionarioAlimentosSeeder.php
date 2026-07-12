<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GrupoAlimento;
use App\Models\Alimento;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DiccionarioAlimentosSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Limpieza segura de datos
        Alimento::query()->delete();
        GrupoAlimento::query()->delete();

        // 2. Crear las carpetas (Grupos)
        $grupos = [
            'Proteínas' => GrupoAlimento::create(['nombre' => 'Proteínas Magras y Carnes', 'kcal_promedio' => 150, 'proteinas_promedio' => 20, 'carbohidratos_p' => 0, 'grasas_promedio' => 5, 'fibra_promedio' => 0]),
            'Carbohidratos' => GrupoAlimento::create(['nombre' => 'Carbohidratos y Tubérculos', 'kcal_promedio' => 130, 'proteinas_promedio' => 3, 'carbohidratos_p' => 30, 'grasas_promedio' => 1, 'fibra_promedio' => 2]),
            'Leguminosas' => GrupoAlimento::create(['nombre' => 'Granos y Leguminosas', 'kcal_promedio' => 120, 'proteinas_promedio' => 8, 'carbohidratos_p' => 20, 'grasas_promedio' => 1, 'fibra_promedio' => 8]),
            'Lácteos' => GrupoAlimento::create(['nombre' => 'Lácteos y Derivados', 'kcal_promedio' => 110, 'proteinas_promedio' => 6, 'carbohidratos_p' => 5, 'grasas_promedio' => 7, 'fibra_promedio' => 0]),
            'Grasas' => GrupoAlimento::create(['nombre' => 'Grasas y Semillas', 'kcal_promedio' => 140, 'proteinas_promedio' => 2, 'carbohidratos_p' => 4, 'grasas_promedio' => 14, 'fibra_promedio' => 2]),
            'Frutas' => GrupoAlimento::create(['nombre' => 'Frutas', 'kcal_promedio' => 60, 'proteinas_promedio' => 1, 'carbohidratos_p' => 15, 'grasas_promedio' => 0, 'fibra_promedio' => 2]),
            'Vegetales' => GrupoAlimento::create(['nombre' => 'Verduras y Hortalizas', 'kcal_promedio' => 25, 'proteinas_promedio' => 1, 'carbohidratos_p' => 5, 'grasas_promedio' => 0, 'fibra_promedio' => 2]),
            'Otros' => GrupoAlimento::create(['nombre' => 'Otros (Salsas, Azúcares, etc)', 'kcal_promedio' => 100, 'proteinas_promedio' => 0, 'carbohidratos_p' => 10, 'grasas_promedio' => 5, 'fibra_promedio' => 0]),
        ];

        // 3. Leer el CSV
        $filePath = database_path('data/alimentos.csv');
        
        if (!file_exists($filePath)) {
            $this->command->error("El archivo no existe en: $filePath");
            return;
        }

        $file = fopen($filePath, 'r');
        
        // Determinar delimitador (puede ser ',' o ';')
        $header = fgets($file);
        $delimiter = Str::contains($header, ';') ? ';' : ',';
        
        // Saltamos la fila cero (la que tiene los valores vacíos al principio del Excel)
        fgetcsv($file, 1000, $delimiter);

        while (($row = fgetcsv($file, 1000, $delimiter)) !== FALSE) {
            
            $nombre = trim($row[1] ?? '');
            
            // Si la fila no tiene nombre o es el título, la saltamos
            if (empty($nombre) || $nombre === 'Alimentos' || $nombre === '0') {
                continue;
            }

            // 4. Determinar a qué grupo pertenece basándonos en palabras clave
            $nombreLower = strtolower($nombre);
            $grupo_id = $grupos['Otros']->id; // Por defecto

            if (Str::contains($nombreLower, ['pollo', 'res', 'carne', 'huevo', 'pescado', 'atún', 'cerdo', 'pavo', 'salchicha', 'jamón', 'sardina', 'morcilla'])) {
                $grupo_id = $grupos['Proteínas']->id;
            } elseif (Str::contains($nombreLower, ['arroz', 'avena', 'maíz', 'arepa', 'harina', 'pasta', 'plátano', 'yuca', 'papa', 'pan', 'casabe', 'ñame', 'ocumo'])) {
                $grupo_id = $grupos['Carbohidratos']->id;
            } elseif (Str::contains($nombreLower, ['caraota', 'lenteja', 'frijol', 'garbanzo', 'arveja', 'quinchoncho'])) {
                $grupo_id = $grupos['Leguminosas']->id;
            } elseif (Str::contains($nombreLower, ['leche', 'queso', 'yogur', 'suero', 'cuajada'])) {
                $grupo_id = $grupos['Lácteos']->id;
            } elseif (Str::contains($nombreLower, ['aceite', 'mantequilla', 'margarina', 'mayonesa', 'aguacate', 'maní', 'almendra', 'nuez', 'semilla'])) {
                $grupo_id = $grupos['Grasas']->id;
            } elseif (Str::contains($nombreLower, ['cambur', 'lechosa', 'mango', 'piña', 'guayaba', 'manzana', 'mandarina', 'fresa', 'naranja', 'patilla', 'melón', 'limón'])) {
                $grupo_id = $grupos['Frutas']->id;
            } elseif (Str::contains($nombreLower, ['tomate', 'cebolla', 'calabacín', 'zanahoria', 'auyama', 'espinaca', 'brócoli', 'lechuga', 'ajo', 'pimentón', 'repollo', 'coliflor', 'apio'])) {
                $grupo_id = $grupos['Vegetales']->id;
            }

            // 5. Guardar en Base de Datos (Limpiando los decimales)
            Alimento::create([
                'grupo_id' => $grupo_id,
                'nombre' => Str::title($nombre),
                'porcion_sugerida' => 100,
                'unidad_medida' => 'g',
                'descripcion_casa' => 'Basado en 100g',
                'kcal_reales' => $this->cleanNumber($row[2] ?? 0),
                'proteinas_reales' => $this->cleanNumber($row[3] ?? 0),
                'grasas_reales' => $this->cleanNumber($row[4] ?? 0),
                'carbohidratos_r' => $this->cleanNumber($row[6] ?? 0), // La columna CHO T g es la 6 en el excel
                'fibra_reales' => $this->cleanNumber($row[7] ?? 0),    // La columna Fibra T g es la 7 en el excel
            ]);
        }

        fclose($file);
    }

    /**
     * Función para convertir números con comas "8,1" a decimales "8.1"
     */
    private function cleanNumber($value)
    {
        if (empty($value) || $value === ' ' || $value === '-') return 0;
        // Reemplazamos la coma por punto y convertimos a flotante
        $clean = str_replace(',', '.', trim($value));
        return is_numeric($clean) ? (float) $clean : 0;
    }
}