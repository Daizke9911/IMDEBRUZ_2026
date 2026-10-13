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
            $persona = \App\Models\Persona::find($atletaId);
            if (!$persona || !$persona->atleta) {
                return response()->json(['data' => []]);
            }
            $realAtletaId = $persona->atleta->id;

            $historial = $this->planFisicoService->obtenerResultadosAtleta((int) $realAtletaId);
            return response()->json(['data' => $historial]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error al obtener el historial.',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_plan' => 'required|string|max:255',
            'atleta_id' => 'required|integer|exists:personas,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date',
        ]);

        $user = $request->user();
        $entrenador = $user->persona->entrenador ?? null;

        if (!$entrenador) {
            return response()->json(['message' => 'Usuario no válido como entrenador.'], 400);
        }

        $persona = \App\Models\Persona::find($request->atleta_id);
        if (!$persona || !$persona->atleta) {
            return response()->json(['message' => 'La persona no es un atleta.'], 400);
        }

        try {
            $data = $request->all();
            $data['atleta_id'] = $persona->atleta->id;
            $data['entrenador_id'] = $entrenador->id;
            $plan = $this->planFisicoService->crearPlan($data, []);
            return response()->json(['message' => 'Plan creado correctamente.', 'data' => $plan], 201);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error al crear el plan.', 'error' => $e->getMessage()], 400);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_plan' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date',
        ]);

        try {
            $plan = $this->planFisicoService->actualizarPlan((int) $id, $request->all());
            return response()->json(['message' => 'Plan actualizado correctamente.', 'data' => $plan]);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error al actualizar el plan.', 'error' => $e->getMessage()], 400);
        }
    }

    public function destroy($id)
    {
        try {
            $this->planFisicoService->eliminarPlan((int) $id);
            return response()->json(['message' => 'Plan eliminado correctamente.']);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error al eliminar el plan.', 'error' => $e->getMessage()], 400);
        }
    }

    public function agregarPrueba(Request $request, $planId)
    {
        $request->validate([
            'nombre_prueba' => 'required|string|max:255',
            'unidad_medida' => 'nullable|string|max:50',
        ]);

        try {
            $prueba = $this->planFisicoService->agregarPrueba((int) $planId, $request->all());
            return response()->json(['message' => 'Prueba agregada correctamente.', 'data' => $prueba], 201);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error al agregar la prueba.', 'error' => $e->getMessage()], 400);
        }
    }

    public function eliminarPrueba($planId, $pruebaId)
    {
        try {
            $this->planFisicoService->eliminarPrueba((int) $pruebaId);
            return response()->json(['message' => 'Prueba eliminada correctamente.']);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error al eliminar la prueba.', 'error' => $e->getMessage()], 400);
        }
    }
}
