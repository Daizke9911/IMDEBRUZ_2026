<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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

        $user = User::whereHas('persona', function ($query) use ($request) {
            $query->where('cedula', $request->cedula);
        })->with(['persona', 'rol'])->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {;
            return response()->json([
                'success' => false,
                'message' => 'Las credenciales proporcionadas son incorrectas.'
            ], 401);
        }

        $rolUsuario = strtolower($user->rol->sigla_rol); 
        
        if (!in_array($rolUsuario, ['atl', 'ent'])) {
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
                'nombre' => $user->persona->nombre,
                'apellido' => $user->persona->apellido,
                'rol' => $user->rol->descripcion
            ]
        ], 200);
    }
}
