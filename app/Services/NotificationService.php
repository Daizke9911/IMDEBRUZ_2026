<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\SystemAlert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    /**
     * Envía notificaciones diferenciadas según el nivel de acceso.
     * * @param string $title Título general de la alerta.
     * @param string $detailedMessage Mensaje con nombres/detalles (Para Super Admins).
     */
    public static function notifyAdmins(string $title, string $detailedMessage): void
    {
        // 1. Obtener ambos grupos de usuarios
        try {
            $superAdmins = User::role('super_administrador')->get();
        } catch (\Exception $e) {
            $superAdmins = collect();
        }
        
        $admins = User::role('administrador')->get();

        // 2. Limpieza de listas (Evitar duplicados y excluir al actor)
        $superAdminIds = $superAdmins->pluck('id')->toArray();
        
        if (Auth::check()) {
            $actorId = Auth::id();
            // Evitamos que el usuario que ejecuta la acción reciba la alerta de difusión
            $superAdmins = $superAdmins->reject(fn($user) => $user->id === $actorId);
            $admins = $admins->reject(fn($user) => $user->id === $actorId);
        }

        // Evitamos que un super_administrador que también tenga el rol de administrador reciba doble alerta
        $admins = $admins->reject(fn($user) => in_array($user->id, $superAdminIds));

        // 3. Enviar mensaje DETALLADO a Super Administradores
        if ($superAdmins->isNotEmpty()) {
            Notification::send($superAdmins, new SystemAlert($title, $detailedMessage));
        }
    }
}