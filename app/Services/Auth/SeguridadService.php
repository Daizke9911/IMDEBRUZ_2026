<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Exception;

class SeguridadService
{
    /**
     * Valida si una contraseña coincide con la del usuario autenticado.
     */
    public function verificarPasswordActual(User $user, string $password): bool
    {
        return Hash::check($password, $user->password);
    }

    /**
     * Actualiza la contraseña del usuario tras validar la actual y las reglas.
     */
    public function cambiarPassword(User $user, string $passwordActual, string $passwordNueva): void
    {
        if (!$this->verificarPasswordActual($user, $passwordActual)) {
            throw new Exception('La contraseña actual es incorrecta.');
        }

        if (Hash::check($passwordNueva, $user->password)) {
            throw new Exception('La nueva contraseña no puede ser idéntica a la anterior.');
        }

        $user->update([
            'password' => Hash::make($passwordNueva),
            'cambiar_contrasena' => false,
        ]);

        if (class_exists(\App\Notifications\SystemAlert::class)) {
            try {
                $user->notify(new \App\Notifications\SystemAlert(
                    '¡Contraseña Actualizada!',
                    'Tu contraseña ha sido cambiada correctamente.'
                ));
            } catch (\Throwable) {}
        }
    }

    /**
     * Obtiene el estado y el texto de las preguntas de seguridad (sin exponer las respuestas).
     */
    public function obtenerEstadoPreguntas(User $user): array
    {
        $preguntasGuardadas = $user->preguntasSeguridad()->get();
        $tienePreguntas = $preguntasGuardadas->count() >= 3;

        return [
            'tiene_preguntas' => $tienePreguntas,
            'pregunta_1' => $preguntasGuardadas[0]->pregunta ?? '',
            'pregunta_2' => $preguntasGuardadas[1]->pregunta ?? '',
            'pregunta_3' => $preguntasGuardadas[2]->pregunta ?? '',
        ];
    }

    /**
     * Guarda las 3 preguntas de seguridad previa verificación de la contraseña actual.
     */
    public function guardarPreguntas(User $user, array $data): void
    {
        if (!$this->verificarPasswordActual($user, $data['password_actual'])) {
            throw new Exception('La contraseña ingresada para confirmar es incorrecta.');
        }

        DB::transaction(function () use ($user, $data) {
            $user->preguntasSeguridad()->forceDelete();

            $user->preguntasSeguridad()->createMany([
                ['pregunta' => trim($data['pregunta_1']), 'respuesta' => trim($data['respuesta_1'])],
                ['pregunta' => trim($data['pregunta_2']), 'respuesta' => trim($data['respuesta_2'])],
                ['pregunta' => trim($data['pregunta_3']), 'respuesta' => trim($data['respuesta_3'])],
            ]);
        });

        if (class_exists(\App\Notifications\SystemAlert::class)) {
            try {
                $user->notify(new \App\Notifications\SystemAlert(
                    '¡Preguntas Actualizadas!',
                    'Tus preguntas de seguridad se actualizaron correctamente.'
                ));
            } catch (\Throwable) {}
        }
    }
}