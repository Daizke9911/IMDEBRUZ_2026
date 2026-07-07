<?php

namespace App\Http\Controllers\Api\V1\Motivacion\Logros;

use App\Http\Controllers\Controller;
use App\Services\Motivacion\Logros\LogrosService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LogrosController extends Controller
{
    public function __construct(
        protected LogrosService $logrosService
    ) {}

    public function index(Request $request): JsonResponse
    {
        // Rescatamos los parámetros de la URL (ej: /api/v1/logros?search=oro&sortDirection=asc)
        $logros = $this->logrosService->getLogrosPaginated(
            $request->query('search', ''),
            $request->query('filtroNivel', ''),
            $request->query('sortField', 'fecha_obtencion'),
            $request->query('sortDirection', 'desc'),
            $request->query('perPage', 10)
        );

        return response()->json([
            'success' => true,
            'data' => $logros
        ]);
    }

    /**
     * Muestra el detalle de un logro específico.
     */
    public function show(int $id): JsonResponse
    {
        $logro = $this->logrosService->getLogroById($id);

        return response()->json([
            'success' => true,
            'data' => $logro
        ]);
    }

    //no es necesario hasta los momentos
    public function destroy(int $id, Request $request): JsonResponse
    {
        // Pasamos el usuario autenticado (via Sanctum/Passport) al servicio
        $this->logrosService->deleteLogro($id, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Logro eliminado de los registros.'
        ], 204);
    }
}