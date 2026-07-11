<?php

namespace App\Http\Controllers\Api\V1\NucleoNutricional;

use App\Http\Controllers\Controller;
use App\Services\NucleoNutricional\DiccionarioAlimentosService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DiccionarioAlimentosController extends Controller
{
    protected $service;

    public function __construct(DiccionarioAlimentosService $service)
    {
        $this->service = $service;
    }

    /**
     * Devuelve el catálogo completo (paginado)
     */
    public function index(Request $request): JsonResponse
    {
        $catalogo = $this->service->getCatalogo(
            $request->query('search', ''),
            $request->query('per_page', 10)
        );

        return response()->json([
            'success' => true,
            'data' => $catalogo
        ]);
    }

    /**
     * Devuelve lista simple de grupos para selects
     */
    public function gruposList(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->service->getGruposList()
        ]);
    }

    // --- GRUPOS ---

    public function storeGrupo(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:grupos_alimentos,nombre',
            'kcal_promedio' => 'nullable|numeric|min:0',
            'proteinas_promedio' => 'nullable|numeric|min:0',
            'carbohidratos_p' => 'nullable|numeric|min:0',
            'grasas_promedio' => 'nullable|numeric|min:0',
        ]);

        $grupo = $this->service->guardarGrupo($data);

        return response()->json(['success' => true, 'data' => $grupo], 201);
    }

    public function updateGrupo(Request $request, $id): JsonResponse
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:grupos_alimentos,nombre,' . $id,
            'kcal_promedio' => 'nullable|numeric|min:0',
            'proteinas_promedio' => 'nullable|numeric|min:0',
            'carbohidratos_p' => 'nullable|numeric|min:0',
            'grasas_promedio' => 'nullable|numeric|min:0',
        ]);

        $grupo = $this->service->guardarGrupo($data, $id);

        return response()->json(['success' => true, 'data' => $grupo]);
    }

    public function destroyGrupo($id): JsonResponse
    {
        $deleted = $this->service->eliminarGrupo($id);
        
        return $deleted 
            ? response()->json(['success' => true, 'message' => 'Grupo eliminado'])
            : response()->json(['success' => false, 'message' => 'Grupo no encontrado'], 404);
    }

    // --- ALIMENTOS ---

    public function storeAlimento(Request $request): JsonResponse
    {
        $data = $request->validate([
            'grupo_id' => 'required|exists:grupos_alimentos,id',
            'nombre' => 'required|string|max:255',
            'porcion_sugerida' => 'required|numeric|min:0.1',
            'unidad_medida' => 'required|string|max:50',
            'descripcion_casa' => 'nullable|string|max:255',
            'kcal_reales' => 'required|numeric|min:0',
            'proteinas_reales' => 'required|numeric|min:0',
            'carbohidratos_r' => 'required|numeric|min:0',
            'grasas_reales' => 'required|numeric|min:0',
        ]);

        $alimento = $this->service->guardarAlimento($data);

        return response()->json(['success' => true, 'data' => $alimento], 201);
    }

    public function updateAlimento(Request $request, $id): JsonResponse
    {
        $data = $request->validate([
            'grupo_id' => 'required|exists:grupos_alimentos,id',
            'nombre' => 'required|string|max:255',
            'porcion_sugerida' => 'required|numeric|min:0.1',
            'unidad_medida' => 'required|string|max:50',
            'descripcion_casa' => 'nullable|string|max:255',
            'kcal_reales' => 'required|numeric|min:0',
            'proteinas_reales' => 'required|numeric|min:0',
            'carbohidratos_r' => 'required|numeric|min:0',
            'grasas_reales' => 'required|numeric|min:0',
        ]);

        $alimento = $this->service->guardarAlimento($data, $id);

        return response()->json(['success' => true, 'data' => $alimento]);
    }

    public function destroyAlimento($id): JsonResponse
    {
        $deleted = $this->service->eliminarAlimento($id);
        
        return $deleted 
            ? response()->json(['success' => true, 'message' => 'Alimento eliminado'])
            : response()->json(['success' => false, 'message' => 'Alimento no encontrado'], 404);
    }
}