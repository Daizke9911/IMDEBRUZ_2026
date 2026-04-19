<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'cedula' => 'required|numeric',
            'password' => 'required|string',
        ]);

        $persona = Persona::where('cedula', $request->cedula)
            ->with('user.roles')
            ->first();

        if (! $persona || ! $persona->user || ! Hash::check($request->password, $persona->user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Las credenciales proporcionadas son incorrectas.'
            ], 401);
        }

        $user = $persona->user;
        $rolUsuario = strtolower($user->roles->pluck('name')->first() ?? '');

        if (! in_array($rolUsuario, ['atleta', 'entrenador'])) {
            return response()->json([
                'success' => false,
                'message' => 'Acceso denegado. Esta aplicación móvil es de uso exclusivo para Atletas y Entrenadores.'
            ], 403);
        }

        $user->tokens()->delete();

        $token = $user->createToken('auth_token_mobile')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Inicio de sesión exitoso',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'nombre' => $persona->nombre,
                'apellido' => $persona->apellido,
                'rol' => $rolUsuario,
            ]
        ], 200);
    }
}
