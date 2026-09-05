<?php

namespace App\Http\Controllers\Api\V1\AgendaDeportiva;

use App\Http\Controllers\Controller;
use App\Services\AgendaDeportiva\AnuncioService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AnuncioController extends Controller
{
    protected $anuncioService;

    public function __construct(AnuncioService $anuncioService)
    {
        $this->anuncioService = $anuncioService;
    }

    /**
     * Lista los anuncios vigentes para los entrenadores.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $baseUrl = $request->schemeAndHttpHost();

            $anuncios = $this->anuncioService->obtenerAnunciosActivos(10)->map(function ($anuncio) use ($baseUrl) {
                if ($anuncio->ruta_imagen) {
                    $rutaLimpia = str_replace('\\', '/', $anuncio->ruta_imagen);
                    $rutaLimpia = ltrim($rutaLimpia, '/');
                    $rutaLimpia = preg_replace('/^(public\/|storage\/)+/', '', $rutaLimpia);
                    $anuncio->imagen_url = $baseUrl . '/storage/' . $rutaLimpia;
                } else {
                    $anuncio->imagen_url = null;
                }
                return $anuncio;
            });

            return response()->json([
                'success' => true,
                'data'    => $anuncios
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener anuncios: ' . $e->getMessage()
            ], 500);
        }
    }
}