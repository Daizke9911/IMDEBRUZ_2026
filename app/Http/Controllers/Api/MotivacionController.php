<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; // <-- 1. ¡FALTABA ESTO! Sin esto, el $request no funciona.
use App\Models\ReporteAnimo;
use Exception;

class MotivacionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validar los datos
        $request->validate([
            'nombre_atleta' => 'required|string',
            'nivel_id' => 'required|integer',
            'nivel_label' => 'required|string',
            'comentario' => 'nullable|string',
        ]);

        try {
            // 2. Guardar usando el modelo directamente
            $reporte = ReporteAnimo::create([
    'nombre_atleta' => $request->nombre_atleta,
    'nivel_id'      => $request->nivel_id,
    'nivel_label'   => $request->nivel_label,
    'comentario'    => $request->comentario ?: null, // Si está vacío, guarda NULL
]);

            return response()->json([
                'status' => 'success',
                'message' => '¡Motivación recibida en IMDEBRUZ!',
                'data' => $reporte
            ], 201);

       } catch (\Exception $e) {
    return response()->json([
        'error_tecnico' => $e->getMessage(),
        'donde' => $e->getFile() . ' línea ' . $e->getLine()
    ], 500);
}

    }
}