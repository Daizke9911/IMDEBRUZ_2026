<?php

namespace App\Http\Controllers\Api\V1\PlanFisico;

use App\Http\Controllers\Controller;
use App\Models\PlanFisico;
use App\Services\PlanFisicoService;
use Illuminate\Http\Request;
use Exception;

class PlanFisicoApiController extends Controller
{
    protected PlanFisicoService $planFisicoService;

    public function __construct(PlanFisicoService $planFisicoService)
    {
        $this->planFisicoService = $planFisicoService;
    }

    /**
     * Obtener los planes físicos (para Entrenador o Atleta)
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        $query = PlanFisico::with(['pruebas', 'atleta.persona', 'entrenador.persona']);

        if ($user->hasRole('entrenador')) {
            $query->where('entrenador_id', $user->persona->entrenador->id ?? 0);
        } elseif ($user->hasRole('atleta')) {
            $query->where('atleta_id', $user->persona->atleta->id ?? 0);
        }

        $planes = $query->orderBy('fecha_inicio', 'desc')->get();

        return response()->json(['data' => $planes]);
    }

    /**
     * Obtener el detalle de un plan físico
     */
    public function show($id)
    {
        $plan = PlanFisico::with(['pruebas.resultados', 'atleta.persona', 'entrenador.persona'])->findOrFail($id);
        
        return response()->json(['data' => $plan]);
    }

    /**
     * Registrar o actualizar el resultado de un atleta en una prueba
     */
    public function registrarResultado(Request $request, $planId, $pruebaId)
    {
        $request->validate([
            'atleta_id' => 'required|integer|exists:atletas,id',
            'resultado' => 'required|string',
        ]);

        try {
            $resultado = $this->planFisicoService->registrarResultado(
                (int) $planId,
                (int) $pruebaId,
                (int) $request->atleta_id,
                $request->resultado
            );

            return response()->json([
                'message' => 'Resultado registrado correctamente.',
                'data' => $resultado
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error al registrar el resultado.',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Finalizar plan físico
     */
    public function finalizarPlan($planId)
    {
        try {
            $plan = $this->planFisicoService->finalizarPlan((int) $planId);
            return response()->json([
                'message' => 'Plan finalizado correctamente.',
                'data' => $plan
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error al finalizar el plan.',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Historial de resultados de un atleta específico
     */
    public function historialAtleta($atletaId)
    {
        try {
            $historial = $this->planFisicoService->obtenerResultadosAtleta((int) $atletaId);
            return response()->json(['data' => $historial]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error al obtener el historial.',
                'error' => $e->getMessage()
            ], 400);
        }
    }
}
