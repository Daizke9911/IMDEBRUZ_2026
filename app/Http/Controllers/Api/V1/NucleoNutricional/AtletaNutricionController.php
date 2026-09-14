<?php

namespace App\Http\Controllers\Api\V1\NucleoNutricional;

use App\Http\Controllers\Controller;
use App\Models\Atleta;
use App\Models\ConsumoDiario;
use App\Models\EvaluacionAntropometrica;
use App\Services\NucleoNutricional\NucleoNutricionalService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class AtletaNutricionController extends Controller
{
    public function __construct(
        protected NucleoNutricionalService $service
    ) {}

    /**
     * Retorna el plan vigente, el progreso calórico de hoy y el historial.
     */
    public function miPlan(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $atleta = Atleta::with('morfologico')->where('persona_id', $user->persona_id)->first();

            if (!$atleta) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes un perfil de atleta vinculado.'
                ], 404);
            }

            $hoy = Carbon::today()->toDateString();
            $planActivo = $this->service->getPlanActivo($atleta->id);
            $cumplimientoSemanal = $this->service->getCumplimientoSemanal($atleta->id);
            $planesPasados = $this->service->getPlanesPasados($atleta->id);

            // Consumos registrados el día de hoy
            $consumosHoy = ConsumoDiario::where('atleta_id', $atleta->id)
                ->whereDate('fecha_consumo', $hoy)
                ->orderBy('created_at', 'desc')
                ->get();

            $kcalConsumidasHoy = (int) $consumosHoy->sum('kcal_totales');
            $metaKcal = $planActivo ? (int) $planActivo->calorias_objetivo : 0;

            // 1. Obtener la última evaluación física realizada por el entrenador
            $ultimaEval = EvaluacionAntropometrica::where('atleta_id', $atleta->id)
                ->orderBy('fecha_evaluacion', 'desc')
                ->orderBy('created_at', 'desc')
                ->first();

            $evaluacionData = null;

            if ($ultimaEval) {
                $evaluacionData = [
                    'id'               => $ultimaEval->id,
                    'peso_kg'          => (float) $ultimaEval->peso_kg,
                    'estatura_cm'      => (float) $ultimaEval->estatura_cm,
                    'porcentaje_grasa' => $ultimaEval->porcentaje_grasa,
                    'fecha_evaluacion' => $ultimaEval->fecha_evaluacion,
                ];
            } elseif ($atleta->morfologico && ($atleta->morfologico->peso || $atleta->morfologico->estatura)) {
                // Respaldo en caso de que solo tenga ficha morfológica base
                $evaluacionData = [
                    'id'               => null,
                    'peso_kg'          => (float) ($atleta->morfologico->peso ?? 0),
                    'estatura_cm'      => (float) ($atleta->morfologico->estatura ?? 0),
                    'porcentaje_grasa' => null,
                    'fecha_evaluacion' => $atleta->morfologico->updated_at?->toDateString(),
                ];
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'atleta_id'            => $atleta->id,
                    'plan_activo'          => $planActivo,
                    'meta_kcal'            => $metaKcal,
                    'kcal_consumidas_hoy'  => $kcalConsumidasHoy,
                    'kcal_restantes_hoy'   => max(0, $metaKcal - $kcalConsumidasHoy),
                    'porcentaje_hoy'       => $metaKcal > 0 ? min(100, round(($kcalConsumidasHoy / $metaKcal) * 100)) : 0,
                    'consumos_hoy'         => $consumosHoy,
                    'cumplimiento_semanal' => $cumplimientoSemanal,
                    'planes_pasados'       => $planesPasados,
                    'ultima_evaluacion'    => $evaluacionData,
                ]
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar plan nutricional: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Registra un consumo calórico directo del atleta.
     */
    public function registrarConsumo(Request $request): JsonResponse
    {
        $request->validate([
            'tipo_comida'   => 'required|string|max:50',
            'kcal_totales'  => 'required|integer|min:1',
            'fecha_consumo' => 'nullable|date',
        ]);

        try {
            $user = $request->user();
            $atleta = Atleta::where('persona_id', $user->persona_id)->firstOrFail();

            $kcal = (int) $request->kcal_totales;

            // Estimación automática de macronutrientes basada en estándar ACSM (50% C, 25% P, 25% G)
            $proteinas = (int) round(($kcal * 0.25) / 4);
            $carbohidratos = (int) round(($kcal * 0.50) / 4);
            $grasas = (int) round(($kcal * 0.25) / 9);

            $consumo = ConsumoDiario::create([
                'atleta_id'             => $atleta->id,
                'alimento_id'           => null,
                'tipo_comida'           => $request->tipo_comida,
                'cantidad_porciones'    => 1,
                'fecha_consumo'         => $request->fecha_consumo ?: Carbon::today()->toDateString(),
                'kcal_totales'          => $kcal,
                'proteinas_totales'     => $proteinas,
                'carbohidratos_totales' => $carbohidratos,
                'grasas_totales'        => $grasas,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Consumo calórico registrado exitosamente.',
                'data'    => $consumo
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'No se pudo guardar el consumo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Elimina un registro de consumo del atleta.
     */
    public function eliminarConsumo(int $id, Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $atleta = Atleta::where('persona_id', $user->persona_id)->firstOrFail();

            $consumo = ConsumoDiario::where('id', $id)
                ->where('atleta_id', $atleta->id)
                ->firstOrFail();

            $consumo->delete();

            return response()->json([
                'success' => true,
                'message' => 'Registro de consumo eliminado.'
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el consumo.'
            ], 404);
        }
    }
}