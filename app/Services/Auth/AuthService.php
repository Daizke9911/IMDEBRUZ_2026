<?php

namespace App\Services\Auth;

use App\Models\Persona;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * Validar credenciales (genérico, lanza excepción con clave 'cedula')
     */
    protected function validarCredenciales(string $cedula, string $password): Persona
    {
        $persona = Persona::where('cedula', $cedula)->with('user.roles')->first();

        if (!$persona || !$persona->user || !Hash::check($password, $persona->user->password)) {
            throw ValidationException::withMessages([
                'cedula' => ['Las credenciales proporcionadas son incorrectas.'],
            ]);
        }

        return $persona;
    }

    protected function tieneAccesoWeb(Persona $persona): bool
    {
        $user = $persona->user;
        return $persona->trabajador || ($user && $user->hasRole(['administrador', 'super_administrador']));
    }

    protected function tieneAccesoMovil(Persona $persona): bool
    {
        $user = $persona->user;
        return $user && $user->hasRole(['atleta', 'entrenador']);
    }

    /**
     * Autenticar usuario web (convierte errores a clave 'form.cedula')
     */
    public function autenticarWeb(string $cedula, string $password, bool $remember = false): void
    {
        try {
            $persona = $this->validarCredenciales($cedula, $password);
        } catch (ValidationException $e) {
            throw ValidationException::withMessages([
                'form.cedula' => $e->errors()['cedula'][0],
            ]);
        }

        if (!$this->tieneAccesoWeb($persona)) {
            throw ValidationException::withMessages([
                'form.cedula' => ['Acceso denegado. Solo administradores pueden ingresar por la web.'],
            ]);
        }

        auth()->login($persona->user, $remember);
        request()->session()->regenerate();
        session()->flash('mostrar_bienvenida', true);
    }

    /**
     * Autenticar usuario móvil (devuelve token)
     */
    public function autenticarMovil(string $cedula, string $password): string
    {
        $persona = $this->validarCredenciales($cedula, $password);

        if (!$this->tieneAccesoMovil($persona)) {
            throw ValidationException::withMessages([
                'cedula' => ['Acceso denegado. Esta aplicación es solo para atletas y entrenadores.'],
            ]);
        }

        $user = $persona->user;
        $user->tokens()->delete();
        return $user->createToken('auth_token_mobile')->plainTextToken;
    }
}