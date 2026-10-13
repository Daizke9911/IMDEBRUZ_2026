<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReporteAnimo;
use App\Models\FraseMotivacional;
use Exception;

class MotivacionController extends Controller
{
    /**
     * Obtiene una frase motivacional aleatoria (o la lista de frases activas para la app).
     */
    public function fraseAleatoria(Request $request)
    {
        try {
            $frases = FraseMotivacional::where('activa', true)
                ->with('categoria:id,nombre')
                ->inRandomOrder()
                ->get();

            if ($frases->isEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'frase'  => 'No puedes poner un límite a nada. Cuanto más sueñas, más lejos llegas.',
                    'texto'  => 'No puedes poner un límite a nada. Cuanto más sueñas, más lejos llegas.',
                    'autor'  => 'Michael Phelps',
                    'data'   => [],
                ]);
            }

            $primera = $frases->first();

            return response()->json([
                'status' => 'success',
                'id'     => $primera->id,
                'frase'  => $primera->frase,
                'texto'  => $primera->frase,
                'autor'  => $primera->autor,
                'data'   => $frases,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Error al obtener la frase motivacional.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Lista todas las frases motivacionales activas.
     */
    public function indexFrases(Request $request)
    {
        try {
            $frases = FraseMotivacional::where('activa', true)
                ->with('categoria:id,nombre')
                ->orderBy('id', 'desc')
                ->get();

            return response()->json([
                'status' => 'success',
                'data'   => $frases,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Error al listar las frases motivacionales.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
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