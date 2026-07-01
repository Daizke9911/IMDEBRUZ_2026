<?php

namespace App\Http\Controllers\Api\V1\AgendaDeportiva;

use App\Http\Controllers\Controller;
use App\Services\AgendaDeportiva\AnuncioService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AnuncioController extends Controller
{
    protected $anuncioService;

    // Inyectamos el servicio a nivel de clase
    public function __construct(AnuncioService $anuncioService)
    {
        $this->anuncioService = $anuncioService;
    }

    /**
     * Lista los anuncios.
     */
    public function index(): JsonResponse
    {
        $anuncios = $this->anuncioService->obtenerAnunciosPaginados(15);
        
        return response()->json([
            'success' => true,
            'data' => $anuncios
        ]);
    }

    /**
     * Muestra un anuncio específico.
     */
    public function show(int $id): JsonResponse
    {
        $anuncio = $this->anuncioService->obtenerAnuncioPorId($id);

        return response()->json([
            'success' => true,
            'data' => $anuncio
        ]);
    }

    /**
     * Crea un nuevo anuncio vía API.
     */
    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|max:1000',
            'tipo' => 'required|in:info,advertencia,exito',
            'url_accion' => 'nullable|url|max:255',
            'esta_activo' => 'boolean',
            'expira_el' => 'nullable|date|after_or_equal:today',
            'imagen' => 'nullable|image|max:2048',
        ], [
            'titulo.required' => 'El título es obligatorio.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'expira_el.after_or_equal' => 'La fecha no puede ser en el pasado.',
        ]);

        $imagen = $request->file('imagen');
        unset($validatedData['imagen']);

        $nuevoAnuncio = $this->anuncioService->crearAnuncio($validatedData, $imagen);

        return response()->json([
            'success' => true,
            'message' => 'Anuncio creado correctamente.',
            'data' => $nuevoAnuncio
        ], 201); 
    }

    /**
     * Actualiza un anuncio vía API.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $validatedData = $request->validate([
            'titulo' => 'sometimes|required|string|max:255',
            'descripcion' => 'sometimes|required|string|max:1000',
            'tipo' => 'sometimes|required|in:info,advertencia,exito',
            'url_accion' => 'nullable|url|max:255',
            'esta_activo' => 'boolean',
            'expira_el' => 'nullable|date',
            'imagen' => 'nullable|image|max:2048',
        ]);

        $nuevaImagen = $request->file('imagen');

        unset($validatedData['imagen']);

        $anuncioActualizado = $this->anuncioService->actualizarAnuncio($id, $validatedData, $nuevaImagen);

        return response()->json([
            'success' => true,
            'message' => 'Anuncio actualizado correctamente.',
            'data' => $anuncioActualizado
        ]);
    }

    /**
     * Elimina un anuncio (Equivalente al eliminar de Livewire).
     */
    public function destroy(int $id): JsonResponse
    {
        $this->anuncioService->eliminarAnuncio($id);

        return response()->json([
            'success' => true,
            'message' => 'El anuncio ha sido eliminado permanentemente.'
        ], 200);
    }
}