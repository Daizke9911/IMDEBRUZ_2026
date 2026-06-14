<?php

namespace App\Http\Controllers\Api\V1\Registros;

use App\Http\Controllers\Controller;
use App\Services\Registros\DisciplinaServices;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DisciplinaController extends Controller
{
    protected $disciplinaService;

    public function __construct(DisciplinaServices $disciplinaService)
    {
        $this->disciplinaService = $disciplinaService;
    }

    /**
     * GET /api/disciplinas
     */
    public function index(Request $request)
    {
        $filtros = $request->only(['search', 'sortField', 'sortDirection', 'perPage']);
        $disciplinas = $this->disciplinaService->listarDisciplinas($filtros);
        return response()->json($disciplinas);
    }

    /**
     * GET /api/disciplinas/{id}
     */
    public function show($id)
    {
        try {
            $disciplina = $this->disciplinaService->obtenerDisciplina($id);
            return response()->json($disciplina);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Disciplina no encontrada'], 404);
        }
    }

    /**
     * POST /api/disciplinas
     */
    public function store(Request $request)
    {
        try {
            $disciplina = $this->disciplinaService->crearDisciplina($request->all());
            return response()->json($disciplina, 201);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * PUT /api/disciplinas/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $disciplina = $this->disciplinaService->actualizarDisciplina($id, $request->all());
            return response()->json($disciplina);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    /**
     * DELETE /api/disciplinas/{id}
     */
    public function destroy($id)
    {
        try {
            $this->disciplinaService->eliminarDisciplina($id);
            return response()->json(null, 204);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Disciplina no encontrada'], 404);
        }
    }
}