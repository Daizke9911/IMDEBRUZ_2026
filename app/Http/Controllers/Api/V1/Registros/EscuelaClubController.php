<?php

namespace App\Http\Controllers\Api\V1\Registros;

use App\Http\Controllers\Controller;
use App\Services\Registros\EscuelaClubService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;

class EscuelaClubController extends Controller
{
    public function __construct(
        protected EscuelaClubService $escuelaClubService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = [
            'search' => $request->input('search', ''),
            'sort_field' => $request->input('sort_field', 'id'),
            'sort_direction' => $request->input('sort_direction', 'desc'),
        ];
        
        $perPage = $request->input('per_page', 10);
        $escuelas = $this->escuelaClubService->getPaginated($filters, $perPage);

        return response()->json($escuelas, 200);
    }

    /**
     * Consulta el club asignado al entrenador autenticado.
     */
    public function miClub(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $club = $this->escuelaClubService->getClubDelEntrenador($user->persona_id);

            return response()->json([
                'success' => true,
                'data'    => $club
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => true,
                'data'    => null,
                'message' => $e->getMessage()
            ], 200);
        }
    }

    /**
     * Ficha completa de una institución.
     */
    public function show(int $id): JsonResponse
    {
        try {
            $escuela = $this->escuelaClubService->getProfileFull($id);
            return response()->json(['data' => $escuela], 200);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Club no encontrado.'], 404);
        }
    }

    public function getAtletas(Request $request, int $id): JsonResponse
    {
        $filters = [
            'search' => $request->input('search_atleta', ''),
            'disciplina_filtro' => $request->input('disciplina_filtro', ''),
            'mostrar_no_cubiertas' => filter_var($request->input('mostrar_solo_no_cubiertas', false), FILTER_VALIDATE_BOOLEAN),
            'sort_field' => $request->input('sort_field', 'nombre'),
            'sort_direction' => $request->input('sort_direction', 'asc'),
        ];

        $atletas = $this->escuelaClubService->getAtletasPaginados($id, $filters, $request->input('per_page', 15));

        return response()->json($atletas, 200);
    }

    /**
     * Atletas candidatos para incorporar al club.
     */
    public function getAtletasDisponibles(Request $request, int $id): JsonResponse
    {
        try {
            $search = (string) $request->input('search', '');
            $perPage = (int) $request->input('per_page', 15);
            
            $entrenador = $request->user()?->persona?->entrenador;
            $entrenadorId = null;

            if ($entrenador) {
                $entrenadorId = $entrenador->id;
            } elseif (!$request->user()?->hasRole('administrador|super_administrador')) {
                $entrenadorId = -1;
            }

            $disponibles = $this->escuelaClubService->getAtletasDisponibles($id, $search, $perPage, $entrenadorId);

            return response()->json([
                'success' => true,
                'data'    => $disponibles->items(),
                'total'   => $disponibles->total()
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener atletas disponibles: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Vincula un atleta a la nómina del club.
     */
    public function vincularAtleta(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'atleta_id' => 'required|integer'
        ]);

        try {
            $this->escuelaClubService->vincularAtleta($id, $request->atleta_id);
            return response()->json([
                'success' => true,
                'message' => 'Atleta incorporado a la plantilla del club exitosamente.'
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Retira un atleta de la nómina del club.
     */
    public function desvincularAtleta(Request $request, int $id, $atletaId = null): JsonResponse
    {
        try {
            // Resuelve el ID sin importar el nombre del parámetro en api.php
            $idAtletaFinal = $atletaId 
                ?? $request->route('atleta') 
                ?? $request->route('atleta_id') 
                ?? $request->route('atletaId') 
                ?? $request->input('atleta_id');

            if (!$idAtletaFinal) {
                return response()->json([
                    'success' => false,
                    'message' => 'Identificador de atleta no proporcionado.'
                ], 400);
            }

            $this->escuelaClubService->desvincularAtleta($id, (int) $idAtletaFinal);

            return response()->json([
                'success' => true,
                'message' => 'Atleta retirado del club.'
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function getEstudiantes(Request $request, int $id): JsonResponse
    {
        $filters = [
            'search' => $request->input('search_atleta', ''),
            'sort_field' => $request->input('sort_field', 'nombre'),
            'sort_direction' => $request->input('sort_direction', 'asc'),
        ];

        $estudiantes = $this->escuelaClubService->getEstudiantesPaginados($id, $filters, $request->input('per_page', 10));

        return response()->json($estudiantes, 200);
    }

    public function fichaPdf(int $id)
    {
        $escuela = $this->escuelaClubService->getProfileFull($id); 

        $pdf = Pdf::loadView('pdf.escuelasClubesPDFIndividual', [ 
            'escuela' => $escuela, 
            'fecha_reporte' => now()->format('d/m/Y h:i A') 
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output(); 
        }, 'Expediente_Institucion_' . str_replace(' ', '_', $escuela->nombre_escuela) . '.pdf'); 
    }
}