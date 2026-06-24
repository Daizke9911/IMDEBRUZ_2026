<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anuncio;
use Illuminate\Support\Carbon;

class AnuncioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $anuncios = [
            [
                'titulo' => 'Mantenimiento Programado del Sistema',
                'descripcion' => 'El sistema estará fuera de servicio temporalmente este próximo domingo desde las 2:00 AM hasta las 4:00 AM debido a labores de optimización en la base de datos PostgreSQL.',
                'ruta_imagen' => null,
                'tipo' => 'advertencia',
                'url_accion' => null,
                'esta_activo' => true,
                'expira_el' => Carbon::now()->addDays(2),
                'usuario_id' => null, // Se mantiene null por si no tienes usuarios creados aún
            ],
            [
                'titulo' => '¡Nuevo Módulo de Reportes Disponible!',
                'descripcion' => 'Hemos habilitado la nueva sección de estadísticas avanzadas. Ahora puedes exportar gráficos detallados del rendimiento directamente a tu panel principal.',
                'ruta_imagen' => 'anuncios/nuevo_modulo.png', // Ruta simulada de almacenamiento
                'tipo' => 'exito',
                'url_accion' => '/panel/reportes',
                'esta_activo' => true,
                'expira_el' => Carbon::now()->addDays(15),
                'usuario_id' => null,
            ],
            [
                'titulo' => 'Actualización de Políticas de Seguridad',
                'descripcion' => 'Para garantizar la integridad de los datos, a partir de este mes es obligatorio cambiar la contraseña de acceso cada 90 días. Por favor, verifica tu perfil.',
                'ruta_imagen' => null,
                'tipo' => 'info',
                'url_accion' => '/perfil/seguridad',
                'esta_activo' => true,
                'expira_el' => null, // Este anuncio no tiene fecha límite, se mostrará indefinidamente
            ],
            [
                'titulo' => 'Recordatorio: Respaldo Diario Automático',
                'descripcion' => 'Te recordamos que los respaldos generales del sistema se ejecutan automáticamente todas las noches a las 11:55 PM. Evita realizar modificaciones críticas a esa hora.',
                'ruta_imagen' => null,
                'tipo' => 'info',
                'url_accion' => null,
                'esta_activo' => true,
                'expira_el' => Carbon::now()->addDays(7),
                'usuario_id' => null,
            ],
            [
                'titulo' => 'Alerta de Almacenamiento en el Servidor',
                'descripcion' => 'Atención equipo de administración: El volumen de almacenamiento de archivos temporales ha superado el límite recomendado. Se iniciará una depuración automática.',
                'ruta_imagen' => null,
                'tipo' => 'advertencia',
                'url_accion' => '/admin/servidor',
                'esta_activo' => true,
                'expira_el' => Carbon::now()->addHours(12), // Expira rápido (en 12 horas)
                'usuario_id' => null,
            ],
            [
                'titulo' => 'Taller de Primeros Auxilios',
                'descripcion' => 'Inscríbete al taller gratuito de primeros auxilios enfocado en lesiones deportivas. Cupos limitados.',
                'ruta_imagen' => null,
                'tipo' => 'info',
                'url_accion' => '/eventos/talleres',
                'esta_activo' => true,
                'expira_el' => Carbon::now()->addDays(30),
                'usuario_id' => null,
            ],
            [
                'titulo' => 'Inscripciones Abiertas: Escuelas Deportivas',
                'descripcion' => 'Ya están abiertas las inscripciones para las escuelas deportivas. Registra a tus niños y jóvenes en línea.',
                'ruta_imagen' => null,
                'tipo' => 'exito',
                'url_accion' => '/inscripciones',
                'esta_activo' => true,
                'expira_el' => Carbon::now()->addDays(20),
                'usuario_id' => null,
            ],
            [
                'titulo' => 'Corte de Energía Programado',
                'descripcion' => 'Habrá un corte de energía el próximo martes por mantenimiento de la red eléctrica. Algunas sedes podrían verse afectadas.',
                'ruta_imagen' => null,
                'tipo' => 'advertencia',
                'url_accion' => null,
                'esta_activo' => true,
                'expira_el' => Carbon::now()->addDays(3),
                'usuario_id' => null,
            ],
            [
                'titulo' => 'Nuevo Convenio con Proveedores',
                'descripcion' => 'Hemos firmado un convenio con proveedores locales para mejorar la logística de insumos deportivos.',
                'ruta_imagen' => 'anuncios/convenio.png',
                'tipo' => 'exito',
                'url_accion' => '/admin/convenios',
                'esta_activo' => true,
                'expira_el' => null,
                'usuario_id' => null,
            ],
            [
                'titulo' => 'Mantenimiento de Canchas',
                'descripcion' => 'Se programó mantenimiento en las canchas principales; revisa el calendario para conocer las horas disponibles.',
                'ruta_imagen' => null,
                'tipo' => 'info',
                'url_accion' => '/instalaciones/calendario',
                'esta_activo' => true,
                'expira_el' => Carbon::now()->addDays(5),
                'usuario_id' => null,
            ],
            [
                'titulo' => 'Seminario de Nutrición Deportiva',
                'descripcion' => 'Participa en el seminario sobre nutrición deportiva para mejorar el rendimiento de atletas y entrenadores.',
                'ruta_imagen' => null,
                'tipo' => 'info',
                'url_accion' => '/eventos/seminarios',
                'esta_activo' => true,
                'expira_el' => Carbon::now()->addDays(40),
                'usuario_id' => null,
            ],
            [
                'titulo' => 'Actualización de la App Móvil',
                'descripcion' => 'Nueva versión de la app con mejoras en el rendimiento y corrección de errores. Actualiza desde la tienda.',
                'ruta_imagen' => 'anuncios/app_update.png',
                'tipo' => 'exito',
                'url_accion' => '/descargas',
                'esta_activo' => true,
                'expira_el' => Carbon::now()->addDays(10),
                'usuario_id' => null,
            ],
            [
                'titulo' => 'Próximo Taller para Entrenadores',
                'descripcion' => 'Taller práctico para entrenadores sobre metodologías de entrenamiento y planificación anual.',
                'ruta_imagen' => null,
                'tipo' => 'info',
                'url_accion' => '/eventos/entrenadores',
                'esta_activo' => true,
                'expira_el' => Carbon::now()->addDays(25),
                'usuario_id' => null,
            ],
            [
                'titulo' => 'Alerta: Reportes Pendientes',
                'descripcion' => 'Existen reportes pendientes de revisión por el equipo de auditoría. Revisa la sección de reportes y toma acciones.',
                'ruta_imagen' => null,
                'tipo' => 'advertencia',
                'url_accion' => '/reportes/pendientes',
                'esta_activo' => true,
                'expira_el' => Carbon::now()->addDays(2),
                'usuario_id' => null,
            ],
            [
                'titulo' => 'Encuesta de Satisfacción',
                'descripcion' => 'Ayúdanos a mejorar respondiendo la encuesta de satisfacción sobre los servicios y actividades ofrecidas.',
                'ruta_imagen' => null,
                'tipo' => 'info',
                'url_accion' => '/encuestas/satisfaccion',
                'esta_activo' => true,
                'expira_el' => Carbon::now()->addDays(14),
                'usuario_id' => null,
            ],
        ];

        foreach ($anuncios as $anuncio) {
            Anuncio::create($anuncio);
        }
    }
}