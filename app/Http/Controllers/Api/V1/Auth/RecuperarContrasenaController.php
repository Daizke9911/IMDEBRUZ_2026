<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\Persona;
use App\Models\PreguntasSeguridad;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class RecuperarContrasenaController extends Controller
{
    /**
     * Paso 1: Busca al usuario por cédula y devuelve una pregunta de seguridad al azar.
     */
    public function buscarPregunta(Request $request): JsonResponse
    {
        $request->validate([
            'cedula' => ['required', 'string'],
        ]);

        $persona = Persona::where('cedula', trim($request->cedula))->first();

        if (!$persona || !$persona->user) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontró ningún usuario con la cédula ingresada.',
            ], 404);
        }

        $user = $persona->user;

        if ($user->preguntasSeguridad()->count() === 0) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes preguntas de seguridad configuradas. Contacta al administrador.',
            ], 422);
        }

        $pregunta = $user->preguntasSeguridad()->inRandomOrder()->first();

        return response()->json([
            'success' => true,
            'pregunta_id' => $pregunta->id,
            'pregunta' => $pregunta->pregunta,
        ]);
    }

    /**
     * Paso 2: Verifica la respuesta secreta y genera el token de restablecimiento.
     */
    public function verificarRespuesta(Request $request): JsonResponse
    {
        $request->validate([
            'pregunta_id' => ['required', 'exists:preguntas_seguridades,id'],
            'respuesta' => ['required', 'string'],
        ]);

        $pregunta = PreguntasSeguridad::with('user.persona')->findOrFail($request->pregunta_id);
        $respuestaLimpia = trim($request->respuesta);

        if (!Hash::check($respuestaLimpia, $pregunta->respuesta)) {
            return response()->json([
                'success' => false,
                'message' => 'La respuesta a la pregunta de seguridad es incorrecta.',
            ], 422);
        }

        $user = $pregunta->user;
        $token = Password::broker()->createToken($user);

        return response()->json([
            'success' => true,
            'token' => $token,
            'email' => $user->persona->correo,
            'message' => 'Identidad validada correctamente.',
        ]);
    }

    /**
     * Paso 3: Valida el token y actualiza la contraseña.
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => [
                'required',
                'string',
                'confirmed',
                PasswordRule::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        $tokenRecord = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$tokenRecord || !Hash::check($request->token, $tokenRecord->token)) {
            return response()->json([
                'success' => false,
                'message' => 'El token de recuperación es inválido o ha expirado.',
            ], 422);
        }

        $persona = Persona::where('correo', $request->email)->first();

        if (!$persona || !$persona->user) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontró el usuario asociado al correo.',
            ], 404);
        }

        $user = $persona->user;
        $user->forceFill([
            'password' => Hash::make($request->password),
            'cambiar_contrasena' => false,
            'remember_token' => Str::random(60),
        ])->save();

        event(new PasswordReset($user));

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tu contraseña ha sido restablecida exitosamente.',
        ]);
    }
}