<?php

namespace App\Http\Controllers\Api\V1\Motivacion\Logros;

use App\Http\Controllers\Controller;
use App\Models\Entrenador;
use App\Models\Atleta;
use App\Services\Motivacion\Logros\LogrosService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LogrosController extends Controller
{
    public function __construct(
        protected LogrosService $logrosService
    ) {}

    /**
     * Obtiene el modelo Entrenador asociado al usuario autenticado.
     */
    protected function getEntrenadorAutenticado(Request $request): Entrenador
    {
        $entrenador = $request->user()->persona?->entrenador;

        if (!$entrenador) {
            abort(403, 'El usuario autenticado no posee un perfil de entrenador asociado.');
        }

        return $entrenador;
    }

    /**
     * Logros personales del entrenador.
     */
    public function personales(Request $request): JsonResponse
    {
        $entrenador = $this->getEntrenadorAutenticado($request);
        $data = $this->logrosService->getLogrosPersonalesEntrenador($entrenador->id, $request->all());

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Logros del club o escuela a la que pertenece el entrenador.
     */
    public function club(Request $request): JsonResponse
    {
        $entrenador = $this->getEntrenadorAutenticado($request);
        $data = $this->logrosService->getLogrosClubEntrenador($entrenador, $request->all());

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Logros individuales conseguidos por los atletas a cargo del entrenador.
     */
    public function atletas(Request $request): JsonResponse
    {
        $entrenador = $this->getEntrenadorAutenticado($request);
        $data = $this->logrosService->getLogrosAtletasEntrenador($entrenador->id, $request->all());

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Consulta general pública/administrativa (se mantiene intacta para compatibilidad).
     */
    public function index(Request $request): JsonResponse
    {
        $logros = $this->logrosService->getLogrosPaginated(
            $request->query('search', ''),
            $request->query('filtroNivel', ''),
            $request->query('sortField', 'fecha_obtencion'),
            $request->query('sortDirection', 'desc'),
            (int) $request->query('perPage', 10)
        );

        return response()->json([
            'success' => true,
            'data' => $logros
        ]);
    }

    /**
     * Ver el detalle a fondo de un logro específico.
     */
    public function show(int $id): JsonResponse
    {
        $logro = $this->logrosService->getLogroById($id);

        return response()->json([
            'success' => true,
            'data' => $logro
        ]);
    }

    //==================================================================
    //FUNCIONES PARA LA INTERFAZ DE ATLETA
    //==================================================================

    /**
     * Obtiene el modelo Atleta asociado al usuario autenticado.
     */
    protected function getAtletaAutenticado(Request $request): Atleta
    {
        $atleta = $request->user()->persona?->atleta;

        if (!$atleta) {
            abort(403, 'El usuario autenticado no posee un perfil de atleta asociado.');
        }

        return $atleta;
    }

    /**
     * Vista de logros para el atleta (individuales y de sus clubes).
     */
    public function misLogros(Request $request): JsonResponse
    {
        $atleta = $this->getAtletaAutenticado($request);
        $data = $this->logrosService->getLogrosAtleta($atleta, $request->all());

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}