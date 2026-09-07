<?php

namespace App\Http\Controllers\Api\V1\NucleoNutricional;

use App\Http\Controllers\Controller;
use App\Services\NucleoNutricional\NucleoNutricionalService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;

class NucleoNutricionalController extends Controller
{
    protected $service;

    public function __construct(NucleoNutricionalService $service)
    {
        $this->service = $service;
    }

    public function getEntrenadores(Request $request): JsonResponse
    {
        $entrenadores = $this->service->getEntrenadores($request->query('search', ''));
        
        return response()->json([
            'success' => true,
            'data' => $entrenadores
        ]);
    }

    public function getAtletas(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $entrenador = \App\Models\Entrenador::where('persona_id', $user->persona_id)->first();

        $entrenadorId = $request->query('entrenador_id') ?: $entrenador?->id;

        $atletas = $this->service->getAtletas(
            $request->query('search', ''),
            $entrenadorId ? (int) $entrenadorId : null
        );

        return response()->json([
            'success' => true,
            'data' => $atletas
        ]);
    }

    public function getDashboardAtleta($id): JsonResponse
    {
        $dashboard = $this->service->getDashboardAtleta($id);
        
        if (!$dashboard) {
            return response()->json([
                'success' => false, 
                'message' => 'Atleta no encontrado.'
            ], 404);
        }

        return response()->json([
            'success' => true, 
            'data' => $dashboard
        ]);
    }

    /**
     * Endpoint para obtener el historial de planes nutricionales pasados.
     */
    public function getPlanesPasados($atletaId): JsonResponse
    {
        $planes = $this->service->getPlanesPasados($atletaId);

        return response()->json([
            'success' => true,
            'message' => 'Historial de planes recuperado exitosamente.',
            'data' => $planes
        ]);
    }
    
    public function storeAtletaRapido(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'cedula' => 'required|numeric|digits_between:6,10|unique:personas,cedula',
        ]);

        $atleta = $this->service->crearAtletaRapido($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Atleta registrado exitosamente.',
            'data' => $atleta
        ], 201);
    }

    public function storePlan(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'titulo_plan' => 'required|string|max:255',
            'atleta_id' => 'required|exists:atletas,id',
            'entrenador_id' => 'required|exists:entrenadores,id',
            'tipo_dieta' => 'required|string',
            'calorias_diarias' => 'required|integer|min:1001',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'observaciones' => 'nullable|string',
        ]);

        try {
            $plan = $this->service->crearPlanNutricional($validatedData);
            
            return response()->json([
                'success' => true,
                'message' => 'Plan nutricional creado exitosamente.',
                'data' => $plan
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422); 
        }
    }

    public function storeEvaluacion(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'atleta_id' => 'required|exists:atletas,id',
            'peso_kg' => 'required|numeric|min:20|max:250',
            'estatura_cm' => 'required|numeric|min:100|max:250',
            'fecha_evaluacion' => 'required|date',
            'pliegue_tricipital' => 'nullable|numeric|min:1|max:100',
            'pliegue_subescapular' => 'nullable|numeric|min:1|max:100',
            'pliegue_supraespinal' => 'nullable|numeric|min:1|max:100',
            'pliegue_abdominal' => 'nullable|numeric|min:1|max:100',
        ]);

        $evaluacion = $this->service->guardarEvaluacion($validatedData);

        return response()->json([
            'success' => true, 
            'message' => 'Evaluación registrada exitosamente.',
            'data' => $evaluacion
        ], 201);
    }

    public function destroyEvaluacion($id): JsonResponse
    {
        $deleted = $this->service->eliminarEvaluacion($id);

        if ($deleted) {
            return response()->json(['success' => true, 'message' => 'Evaluación eliminada correctamente.']);
        }

        return response()->json(['success' => false, 'message' => 'Evaluación no encontrada.'], 404);
    }

    public function destroyPlan($id): JsonResponse
    {
        $deleted = $this->service->eliminarPlan($id);

        if ($deleted) {
            return response()->json(['success' => true, 'message' => 'Plan eliminado correctamente.']);
        }

        return response()->json(['success' => false, 'message' => 'Plan no encontrado.'], 404);
    }

    /**
     * Endpoint para generar y descargar el PDF del reporte
     */
    public function generarReporte($id)
    {
        $dashboard = $this->service->getDashboardAtleta($id);
        
        if (!$dashboard) {
            return response()->json(['success' => false, 'message' => 'Atleta no encontrado para reporte.'], 404);
        }

        $data = [
            'atleta' => $dashboard['atleta'],
            'plan' => $dashboard['plan_activo'],
            'evaluacion' => collect($dashboard['historial_medidas'])->first(),
            'adherencia' => $dashboard['cumplimiento_semanal'],
            'fecha_impresion' => date('d/m/Y h:i A'),
        ];

        $pdf = Pdf::loadView('pdf.reporteNutricionalIndividual', $data);
        $pdf->setPaper('A4', 'portrait');

        $nombreArchivo = 'Reporte_Nutricional_' . str_replace(' ', '_', $dashboard['atleta']->persona->nombre ?? 'Atleta') . '_' . date('Ymd') . '.pdf';

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $nombreArchivo);
    }
}