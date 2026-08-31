<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\Persona;
use App\Services\Auth\AuthService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(Request $request)
    {
        $request->validate([
            'cedula' => 'required|numeric|digits_between:6,11',
            'password' => 'required|string',
        ]);

        try {
            $token = $this->authService->autenticarMovil($request->cedula, $request->password);
            
            $persona = Persona::where('cedula', $request->cedula)
                ->with('user.roles')
                ->first();
                
            $user = $persona->user;
            
            // Obtenemos todos los roles en minúsculas
            $roles = $user->roles->pluck('name')->map(fn($rol) => strtolower($rol))->values();

            return response()->json([
                'success' => true,
                'message' => 'Inicio de sesión exitoso',
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'roles' => $roles,
                    'cambiar_contrasena' => (bool) $user->cambiar_contrasena,
                ],
                'persona' => [
                    'id' => $persona->id,
                    'nombre' => $persona->nombre, 
                    'apellido' => $persona->apellido,
                    'cedula' => $persona->cedula,
                ]
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->errors()['cedula'][0] ?? 'Credenciales incorrectas'
            ], 401);
        }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesión cerrada']);
    }

    public function forzarCambioClave(Request $request)
    {
        $user = $request->user()->load('persona');

        $request->validate([
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
                'not_in:' . ($user->persona->cedula ?? ''),
            ],
        ], [
            'password.not_in' => 'Por seguridad, la contraseña no puede ser tu número de cédula.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
        ]);

        $user->password = Hash::make($request->password);
        $user->cambiar_contrasena = true;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Contraseña actualizada correctamente.',
        ]);
    }
}