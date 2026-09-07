<?php

namespace App\Services\NucleoNutricional;

use Illuminate\Support\Facades\DB;
use App\Models\Persona;
use Exception;
use App\Models\Entrenador;
use App\Models\Atleta;
use App\Models\ConsumoDiario;
use App\Models\EvaluacionAntropometrica;
use App\Models\PlanNutricional;
use Carbon\Carbon;

class NucleoNutricionalService
{
    /**
     * Obtiene y filtra la lista de entrenadores.
     */
    public function getEntrenadores(string $searchTerm = '')
    {
        return Entrenador::with('persona')
            ->when($searchTerm, function ($query) use ($searchTerm) {
                $search = '%' . $searchTerm . '%';
                $query->whereHas('persona', function ($q) use ($search) {
                    $q->whereRaw("unaccent(nombre) ILIKE unaccent(?)", [$search])
                      ->orWhereRaw("unaccent(apellido) ILIKE unaccent(?)", [$search])
                      ->orWhereRaw("unaccent(cedula) ILIKE unaccent(?)", [$search]);
                });
            })
            ->get();
    }

    /**
     * Obtiene y filtra la lista de atletas vinculados al entrenador.
     */
    public function getAtletas(string $searchTerm = '', ?int $entrenadorId = null)
    {
        return Atleta::with('persona')
            ->when($entrenadorId, function ($query) use ($entrenadorId) {
                $query->where(function ($subQ) use ($entrenadorId) {
                    $subQ->whereHas('entrenadores', function ($q) use ($entrenadorId) {
                        $q->where('entrenadores.id', $entrenadorId);
                    })
                    ->orWhereHas('escuelasClubes', function ($q) use ($entrenadorId) {
                        $q->where('encargado_id', $entrenadorId)
                          ->orWhereHas('entrenadores', function ($sub) use ($entrenadorId) {
                              $sub->where('entrenadores.id', $entrenadorId);
                          });
                    });
                });
            })
            ->when($searchTerm, function ($query) use ($searchTerm) {
                $search = '%' . $searchTerm . '%';
                $query->whereHas('persona', function ($q) use ($search) {
                    $q->whereRaw("unaccent(nombre) ILIKE unaccent(?)", [$search])
                      ->orWhereRaw("unaccent(apellido) ILIKE unaccent(?)", [$search])
                      ->orWhereRaw("unaccent(cedula) ILIKE unaccent(?)", [$search]);
                });
            })
            ->orderBy('id', 'desc')
            ->get();
    }

    /**
     * Devuelve todos los datos necesarios para el dashboard de un atleta específico.
     */
    public function getDashboardAtleta(int $atletaId)
    {
        $atleta = Atleta::with('persona')->find($atletaId);
        if (!$atleta) return null;

        $planActivo = $this->getPlanActivo($atletaId);
        
        return [
            'atleta' => $atleta,
            'plan_activo' => $planActivo,
            'planes_en_cola' => $this->getPlanesEnCola($atletaId, $planActivo ? $planActivo->id : null),
            'historial_medidas' => $this->getHistorialMedidas($atletaId),
            'cumplimiento_semanal' => $this->getCumplimientoSemanal($atletaId)
        ];
    }

    /**
     * Obtiene el plan nutricional activo o el próximo en cola.
     */
    public function getPlanActivo(int $atletaId)
    {
        $hoy = date('Y-m-d');
        
        $planHoy = PlanNutricional::where('atleta_id', $atletaId)
            ->where('fecha_inicio', '<=', $hoy)
            ->where('fecha_fin', '>=', $hoy)
            ->first();
            
        if ($planHoy) return $planHoy;

        return PlanNutricional::where('atleta_id', $atletaId)
            ->where('fecha_inicio', '>', $hoy)
            ->orderBy('fecha_inicio', 'asc')
            ->first();
    }

    /**
     * Obtiene los planes programados para el futuro.
     */
    public function getPlanesEnCola(int $atletaId, ?int $planActivoId = null)
    {
        $hoy = date('Y-m-d');
        
        return PlanNutricional::where('atleta_id', $atletaId)
            ->where('fecha_inicio', '>', $hoy)
            ->when($planActivoId, function ($query) use ($planActivoId) {
                $query->where('id', '!=', $planActivoId);
            })
            ->orderBy('fecha_inicio', 'asc')
            ->get();
    }

    /**
     * Retorna las últimas 5 evaluaciones.
     */
    public function getHistorialMedidas(int $atletaId)
    {
        return EvaluacionAntropometrica::where('atleta_id', $atletaId)
            ->orderBy('fecha_evaluacion', 'desc')
            ->take(5)
            ->get();
    }

    /**
     * Calcula la adherencia (real vs planificado) de los últimos 7 días.
     */
    public function getCumplimientoSemanal(int $atletaId)
    {
        $dias = [];
        $hoy = Carbon::now()->startOfDay();

        for ($i = 6; $i >= 0; $i--) {
            $fechaIteracion = $hoy->copy()->subDays($i);
            $fechaString = $fechaIteracion->format('Y-m-d');
            
            $planEseDia = PlanNutricional::where('atleta_id', $atletaId)
                ->where('fecha_inicio', '<=', $fechaString)
                ->where('fecha_fin', '>=', $fechaString)
                ->first();

            $metaKcal = $planEseDia ? $planEseDia->calorias_objetivo : 0;

            $consumidoEseDia = ConsumoDiario::where('atleta_id', $atletaId)
                ->whereDate('fecha_consumo', $fechaString)
                ->sum('kcal_totales');

            $porcentaje = $metaKcal > 0 ? round(($consumidoEseDia / $metaKcal) * 100) : 0;
            $estado = 'sin_plan';

            if ($metaKcal > 0) {
                if ($i === 0) {
                    $estado = 'en_progreso';
                } else {
                    if ($porcentaje >= 90 && $porcentaje <= 110) $estado = 'excelente';
                    elseif ($porcentaje >= 75 && $porcentaje < 90) $estado = 'bueno';
                    elseif ($porcentaje >= 50 && $porcentaje < 75) $estado = 'alerta';
                    else $estado = 'critico'; 
                }
            }

            $dias[] = [
                'dia' => $i === 0 ? 'Hoy' : ucfirst($fechaIteracion->locale('es')->isoFormat('ddd')),
                'fecha' => $fechaIteracion->format('d/m'),
                'porcentaje' => $porcentaje,
                'porcentaje_visual' => min($porcentaje, 100),
                'estado' => $estado,
            ];
        }

        return $dias;
    }

    /**
     * Obtiene el historial de planes pasados de un atleta.
     */
    public function getPlanesPasados(int $atletaId)
    {
        $hoy = date('Y-m-d');

        return PlanNutricional::where('atleta_id', $atletaId)
            ->where('fecha_fin', '<', $hoy)
            ->orderBy('fecha_fin', 'desc')
            ->get();
    }

    /**
     * Obtiene un plan nutricional específico por ID (Útil para clonar)
     */
    public function getPlanById(int $id)
    {
        return PlanNutricional::find($id);
    }

    /**
     * Crea un atleta y su persona asociada en una transacción.
     */
    public function crearAtletaRapido(array $data)
    {
        return DB::transaction(function () use ($data) {
            $persona = Persona::create([
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'],
                'cedula' => $data['cedula'],
            ]);

            return Atleta::create([
                'persona_id' => $persona->id,
            ]);
        });
    }

    /**
     * Crea el plan nutricional realizando los cálculos y validando choques de fechas.
     */
    public function crearPlanNutricional(array $data)
    {
        // 1. Validar choque de fechas en base de datos
        $existeChoque = PlanNutricional::where('atleta_id', $data['atleta_id'])
            ->where('fecha_inicio', '<=', $data['fecha_fin'])
            ->where('fecha_fin', '>=', $data['fecha_inicio'])
            ->exists();

        if ($existeChoque) {
            throw new Exception('Ya existe un plan programado para este atleta que choca con este rango de fechas.');
        }

        // 2. Cálculo matemático de macronutrientes 
        // 1g Proteína = 4 kcal | 1g Grasa = 9 kcal | 1g Carbohidrato = 4 kcal
        $calorias = $data['calorias_diarias'];
        
        $kcal_proteinas = $calorias * 0.25;
        $kcal_grasas = $calorias * 0.25;
        $kcal_carbohidratos = $calorias * 0.50;

        // 3. Crear el registro
        return PlanNutricional::create([
            'titulo_plan' => $data['titulo_plan'],
            'atleta_id' => $data['atleta_id'],
            'entrenador_id' => $data['entrenador_id'],
            'tipo_dieta' => $data['tipo_dieta'],
            'calorias_objetivo' => $calorias,
            'proteinas_g' => round($kcal_proteinas / 4),
            'grasas_g' => round($kcal_grasas / 9),
            'carbohidratos_g' => round($kcal_carbohidratos / 4),
            'fecha_inicio' => $data['fecha_inicio'],
            'fecha_fin' => $data['fecha_fin'],
            'observaciones' => $data['observaciones'] ?? null,
            'activo' => true,
        ]);
    }

    /**
     * Lógica para el cálculo de grasa corporal y guardado de evaluación.
     */
    public function guardarEvaluacion(array $data)
    {
        $porcentaje_grasa = null;

        if (isset($data['pliegue_tricipital'], $data['pliegue_subescapular'], $data['pliegue_supraespinal'], $data['pliegue_abdominal'])) {
            
            $suma_pliegues = $data['pliegue_tricipital'] + $data['pliegue_subescapular'] + $data['pliegue_supraespinal'] + $data['pliegue_abdominal'];
            
            $atleta = Atleta::with('persona.genero')->findOrFail($data['atleta_id']);
            $es_masculino = $atleta->persona->genero_id == 2; 

            $porcentaje_grasa = $es_masculino 
                ? ($suma_pliegues * 0.153) + 5.783
                : ($suma_pliegues * 0.153) + 8.125;
        }

        return EvaluacionAntropometrica::create([
            'atleta_id' => $data['atleta_id'],
            'peso_kg' => $data['peso_kg'],
            'estatura_cm' => $data['estatura_cm'],
            'pliegue_tricipital' => $data['pliegue_tricipital'] ?? null,
            'pliegue_subescapular' => $data['pliegue_subescapular'] ?? null,
            'pliegue_supraespinal' => $data['pliegue_supraespinal'] ?? null,
            'pliegue_abdominal' => $data['pliegue_abdominal'] ?? null,
            'porcentaje_grasa' => $porcentaje_grasa ? round($porcentaje_grasa, 2) : null,
            'fecha_evaluacion' => $data['fecha_evaluacion'],
        ]);
    }

    public function eliminarEvaluacion(int $id)
    {
        return EvaluacionAntropometrica::where('id', $id)->delete();
    }

    public function eliminarPlan(int $id)
    {
        return PlanNutricional::where('id', $id)->delete();
    }
}