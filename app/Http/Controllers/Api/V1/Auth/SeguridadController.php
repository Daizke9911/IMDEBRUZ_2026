<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\SeguridadService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rules\Password;

class SeguridadController extends Controller
{
    public function __construct(
        protected SeguridadService $seguridadService
    ) {}

    /**
     * Valida en tiempo real la contraseña actual.
     */
    public function verificarPassword(Request $request): JsonResponse
    {
        $request->validate([
            'password_actual' => 'required|string',
        ]);

        $valida = $this->seguridadService->verificarPasswordActual(
            $request->user(),
            $request->password_actual
        );

        return response()->json([
            'success' => true,
            'valida'  => $valida,
        ], 200);
    }

    /**
     * Modifica la contraseña del usuario.
     */
    public function cambiarPassword(Request $request): JsonResponse
    {
        $request->validate([
            'password_actual' => 'required|string',
            'password_nueva'  => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ], [
            'password_nueva.confirmed' => 'Las nuevas contraseñas no coinciden.',
        ]);

        try {
            $this->seguridadService->cambiarPassword(
                $request->user(),
                $request->password_actual,
                $request->password_nueva
            );

            return response()->json([
                'success' => true,
                'message' => 'Tu contraseña ha sido actualizada exitosamente.',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Consulta el estado actual de las preguntas de seguridad del usuario.
     */
    public function getPreguntas(Request $request): JsonResponse
    {
        $estado = $this->seguridadService->obtenerEstadoPreguntas($request->user());

        return response()->json([
            'success' => true,
            'data'    => $estado,
        ], 200);
    }

    /**
     * Guarda las 3 preguntas de recuperación secreta.
     */
    public function guardarPreguntas(Request $request): JsonResponse
    {
        $request->validate([
            'pregunta_1'      => 'required|string|max:255|different:pregunta_2|different:pregunta_3',
            'respuesta_1'     => 'required|string|max:255',
            'pregunta_2'      => 'required|string|max:255|different:pregunta_1|different:pregunta_3',
            'respuesta_2'     => 'required|string|max:255',
            'pregunta_3'      => 'required|string|max:255|different:pregunta_1|different:pregunta_2',
            'respuesta_3'     => 'required|string|max:255',
            'password_actual' => 'required|string',
        ], [
            'pregunta_1.different' => 'No puedes repetir la misma pregunta de seguridad.',
            'pregunta_2.different' => 'No puedes repetir la misma pregunta de seguridad.',
            'pregunta_3.different' => 'No puedes repetir la misma pregunta de seguridad.',
        ]);

        try {
            $this->seguridadService->guardarPreguntas($request->user(), $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Tus preguntas de seguridad han sido actualizadas exitosamente.',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}