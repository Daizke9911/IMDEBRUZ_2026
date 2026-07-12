<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Actividad;
use App\Services\NotificationService; // Asegúrate de que esta ruta coincida con tu servicio
use Carbon\Carbon;

class NotificarActividadesProximas extends Command
{
    // El nombre del comando que usaremos en la terminal
    protected $signature = 'app:notificar-actividades-proximas';

    // La descripción que aparecerá en la consola
    protected $description = 'Verifica las fechas de inicio de las actividades y envía alertas a los administradores 1 mes, 1 semana, 1 día antes y el día de la actividad.';

    public function handle()
    {
        $hoy = Carbon::today();

        // 1. Falta 1 Mes (30 días)
        $this->enviarAlertas($hoy->copy()->addDays(30), 'Falta 1 mes');
        
        // 2. Falta 1 Semana (7 días)
        $this->enviarAlertas($hoy->copy()->addDays(7), 'Falta 1 semana');
        
        // 3. Falta 1 Día
        $this->enviarAlertas($hoy->copy()->addDay(), 'Falta 1 día');
        
        // 4. Es HOY
        $this->enviarAlertas($hoy, '¡Es HOY!');

        $this->info('Notificaciones de actividades procesadas correctamente.');
    }

    /**
     * Busca las actividades que coincidan exactamente con la fecha objetivo y notifica
     */
    private function enviarAlertas(\Carbon\Carbon $fechaObjetivo, $etiquetaTiempo)
    {
        // Buscamos las actividades (cargando la relación de la agenda si es necesario)
        $actividades = Actividad::whereDate('fecha_inicio', $fechaObjetivo)->get();

        foreach ($actividades as $actividad) {
            
            $titulo = "⏳ Alerta de Actividad: {$etiquetaTiempo}";
            
            // 1. Generamos la ruta dinámica hacia el calendario anual correcto
            $urlCalendario = route('agenda-deportiva.agenda-anual.calendario', $actividad->agenda_anual_id);

            // 2. Construimos el mensaje incluyendo un enlace HTML limpio para la vista
            $mensaje = "La actividad '{$actividad->titulo}' está programada para el " . 
                       \Carbon\Carbon::parse($actividad->fecha_inicio)->format('d/m/Y') . 
                       ". <a href='{$urlCalendario}' wire:navigate class='text-indigo-600 font-bold hover:underline flex items-center gap-1 mt-1'><i class='bx bx-right-arrow-alt'></i> Ir al Calendario</a>";

            // Ajuste si es hoy
            if ($etiquetaTiempo === '¡Es HOY!') {
                $titulo = "🚨 ¡Actividad el día de hoy!";
                $mensaje = "Hoy se llevará a cabo la actividad '{$actividad->titulo}'. <a href='{$urlCalendario}' wire:navigate class='text-indigo-600 font-bold hover:underline flex items-center gap-1 mt-1'><i class='bx bx-right-arrow-alt'></i> Ver en el Calendario</a>";
            }

            // Opción A: Pasar el enlace embebido directamente en el texto del mensaje
            NotificationService::notifyAdmins(
                title: $titulo, 
                detailedMessage: $mensaje
            );

            /* Opción B: Si tu NotificationService soporta un parámetro de URL para hacerlo clickeable 
            en toda la tarjeta de la notificación, puedes pasarlo así si lo adaptas en tu servicio:
            
            NotificationService::notifyAdmins(
                title: $titulo, 
                detailedMessage: "La actividad '{$actividad->titulo}' iniciará pronto.",
                actionUrl: $urlCalendario
            );
            */
        }
    }
}