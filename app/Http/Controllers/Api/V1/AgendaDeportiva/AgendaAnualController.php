<?php

namespace App\Http\Controllers\Api\V1\AgendaDeportiva;

use App\Http\Controllers\Controller;
use App\Services\AgendaDeportiva\AgendaAnualService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AgendaAnualController extends Controller
{
    protected $agendaService;

    public function __construct(AgendaAnualService $agendaService)
    {
        $this->agendaService = $agendaService;
    }

    /**
     * Endpoint: GET /api/v1/agenda-deportiva/agendas/{id}/calendario
     */
    public function calendario($id): JsonResponse
    {
        try {
            $datosCalendario = $this->agendaService->getDatosCalendario($id);

            if (!$datosCalendario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Agenda no encontrada.'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Calendario recuperado exitosamente.',
                'data'    => $datosCalendario
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error en el servidor.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Endpoint: GET /api/v1/agenda-deportiva/actividades/{id}
     */
    public function showActividad($id): JsonResponse
    {
        try {
            $detalles = $this->agendaService->getDetallesYMetricasActividad($id);

            return response()->json([
                'success' => true,
                'message' => 'Detalles de la actividad recuperados exitosamente.',
                'data'    => $detalles
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al buscar la actividad.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Endpoint: GET /api/v1/agenda-deportiva/agendas
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->query('per_page', 10);
            
            $agendas = $this->agendaService->getIndexAgendas($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Agendas anuales recuperadas exitosamente.',
                'data'    => $agendas
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al intentar recuperar las agendas.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}