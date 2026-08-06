<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReporteAnimo;
use Exception;

class MotivacionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validar los datos que vienen de la App Móvil
        $request->validate([
            'persona_id'    => 'required|exists:personas,id',
            'nivel_animo'   => 'required|integer',
            'nivel_id'      => 'nullable|integer',
            'nivel_label'   => 'nullable|string',
            'descripcion'   => 'nullable|string',
            'comentario'    => 'nullable|string',
            'fecha_registro'=> 'nullable|date', // Ahora es opcional
        ]);

        try {
            // 2. Guardar usando el modelo unificado ReporteAnimo e indicando origen 'app'
            $reporte = ReporteAnimo::create([
                'persona_id'     => $request->persona_id,
                'nivel_animo'    => $request->nivel_animo,
                'nivel_id'       => $request->nivel_id,
                'nivel_label'    => $request->nivel_label,
                'descripcion'    => $request->descripcion,
                'comentario'     => $request->comentario ?: null,
                'fecha_registro' => $request->fecha_registro ?? now()->toDateString(), // Si no viene, pone la fecha de hoy
                'origen'         => 'app', 
            ]);

            return response()->json([
                'status' => 'success',
                'message' => '¡Motivación registrada correctamente desde la App en IMDEBRUZ!',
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