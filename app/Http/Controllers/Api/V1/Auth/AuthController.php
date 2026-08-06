<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\Persona;
use App\Services\Auth\AuthService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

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
            $rolUsuario = strtolower($user->roles->pluck('name')->first() ?? '');

            return response()->json([
                'success' => true,
                'message' => 'Inicio de sesión exitoso',
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'rol' => $rolUsuario,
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
}