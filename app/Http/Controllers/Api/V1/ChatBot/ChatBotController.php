<?php

namespace App\Http\Controllers\Api\V1\ChatBot;

use App\Http\Controllers\Controller;
use App\Models\Atleta;
use App\Services\ChatBot\ChatBotNutricionalService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChatBotController extends Controller
{
    public function __construct(
        protected ChatBotNutricionalService $chatbotService
    ) {}

    public function enviarMensaje(Request $request): JsonResponse
    {
        $request->validate([
            'mensaje'   => 'required|string|max:1000',
            'historial' => 'nullable|array',
            'historial.*.rol'   => 'required_with:historial|in:usuario,asistente',
            'historial.*.texto' => 'required_with:historial|string',
        ]);

        try {
            $user = $request->user();
            $atleta = Atleta::with('persona')->where('persona_id', $user->persona_id)->first();

            if (!$atleta) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes un perfil de atleta activo para interactuar con el bot.'
                ], 403);
            }

            $respuesta = $this->chatbotService->responderConsulta(
                $atleta,
                $request->mensaje,
                $request->historial ?? []
            );

            return response()->json([
                'success' => true,
                'data' => [
                    'respuesta' => $respuesta,
                    'fecha'     => now()->toIso8601String(),
                ]
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}