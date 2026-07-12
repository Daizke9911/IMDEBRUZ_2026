<?php

namespace App\Http\Controllers\Api\V1\Registros;

use App\Http\Controllers\Controller;
use App\Services\Registros\EscuelaClubService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use App\Http\Requests\StoreEscuelaClubRequest;
use App\Http\Requests\UpdateEscuelaClubRequest;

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

    public function show(int $id): JsonResponse
    {
        // En el paso anterior lo usamos para Edit, pero ahora getProfileFull trae todo lo necesario
        $escuela = $this->escuelaClubService->getProfileFull($id);
        
        return response()->json(['data' => $escuela], 200);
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

        $atletas = $this->escuelaClubService->getAtletasPaginados($id, $filters, $request->input('per_page', 10));

        return response()->json($atletas, 200);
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

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.escuelasClubesPDFIndividual', [ 
            'escuela' => $escuela, 
            'fecha_reporte' => now()->format('d/m/Y h:i A') 
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output(); 
        }, 'Expediente_Institucion_' . str_replace(' ', '_', $escuela->nombre_escuela) . '.pdf'); 
    }

    public function store(StoreEscuelaClubRequest $request): JsonResponse
    {
        try {
            // El request ya viene validado gracias a StoreEscuelaClubRequest
            $club = $this->escuelaClubService->create($request->validated());

            return response()->json([
                'message' => 'Institución/Club registrado exitosamente con su clasificación legal.',
                'data' => $club
            ], 201); // 201 Created
            
        } catch (Exception $e) {
            // Captura errores de base de datos o lógica no previstos
            return response()->json([
                'message' => 'Error al registrar la institución/club.',
                'error' => $e->getMessage()
            ], 500); 
        }
    }

    public function show(int $id): JsonResponse
    {
        // Útil si un frontend externo necesita cargar el formulario de edición
        $escuela = $this->escuelaClubService->getByIdWithRelations($id);
        
        return response()->json([
            'data' => $escuela
        ], 200);
    }

    public function update(UpdateEscuelaClubRequest $request, int $id): JsonResponse
    {
        try {
            $escuela = $this->escuelaClubService->update($id, $request->validated());

            return response()->json([
                'message' => 'Institución actualizada correctamente.',
                'data' => $escuela
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar la institución/club.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->escuelaClubService->delete($id);
            
            return response()->json([
                'message' => 'Institución eliminada correctamente.' //[cite: 3]
            ], 200);
            
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422); 
        }
    }

    public function report(Request $request)
    {
        $filters = [
            'search' => $request->input('search', ''),
            'sort_field' => $request->input('sort_field', 'id'),
            'sort_direction' => $request->input('sort_direction', 'desc'),
        ];

        $escuelas = $this->escuelaClubService->getAllForReport($filters);

        // Se mantiene la misma estructura del PDF[cite: 3]
        $pdf = Pdf::loadView('pdf.escuelasClubesPDFGeneral', [
            'escuelas' => $escuelas,
            'fecha_reporte' => now()->format('d/m/Y h:i A') //[cite: 3]
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output(); //[cite: 3]
        }, 'Directorio_Instituciones_' . now()->format('d_m_Y') . '.pdf'); //[cite: 3]
    }
}