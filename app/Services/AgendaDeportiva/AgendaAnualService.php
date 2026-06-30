<?php

namespace App\Services\AgendaDeportiva;

use App\Models\AgendaAnual;
use App\Models\Actividad;

class AgendaAnualService
{
    /**
     * Obtiene los datos del Calendario (Lista lineal y Mapa de días)
     */
    public function getDatosCalendario($agendaId)
    {
        $agenda = $this->findAgenda($agendaId);
        
        if (!$agenda) return null;

        $actividades = $agenda->actividades()
            ->with(['nomenclatura', 'subActividades', 'padre', 'disciplinas'])
            ->orderBy('fecha_inicio', 'asc')
            ->get();

        $actividadesPorDia = [];

        foreach ($actividades as $actividad) {
            if (!$actividad->fecha_inicio) continue;

            $inicio = $actividad->fecha_inicio->copy()->startOfDay();
            $fin = $actividad->fecha_fin ? $actividad->fecha_fin->copy()->startOfDay() : $inicio;

            if ($fin->lt($inicio)) {
                $fin = $inicio;
            }

            $diasDuracion = min($inicio->diffInDays($fin), 366);

            for ($i = 0; $i <= $diasDuracion; $i++) {
                $fechaActual = $inicio->copy()->addDays($i);
                $dateString = $fechaActual->format('Y-m-d');
                
                if ($fechaActual->year == $agenda->anio) {
                    if (!isset($actividadesPorDia[$dateString])) {
                        $actividadesPorDia[$dateString] = [];
                    }
                    
                    $actividadesPorDia[$dateString][] = [
                        'id'     => $actividad->id,
                        'titulo' => $actividad->titulo,
                        'color'  => $actividad->nomenclatura ? $actividad->nomenclatura->color_hex : '#3b82f6',
                    ];
                }
            }
        }

        return [
            'agenda' => $agenda,
            'actividades' => $actividades,
            'actividadesPorDia' => $actividadesPorDia
        ];
    }

    /**
     * Clona una agenda completa hacia un nuevo año
     */
    public function clonarAgenda($agendaOriginalId, $nuevoAnio)
    {
        if (AgendaAnual::where('anio', $nuevoAnio)->exists()) {
            return ['success' => false, 'message' => 'Ya existe una agenda para el año ' . $nuevoAnio];
        }

        $agendaOriginal = $this->findAgenda($agendaOriginalId);

        $nuevaAgenda = AgendaAnual::create([
            'anio' => $nuevoAnio,
            'estatus' => 'Borrador',
        ]);

        $padres = $agendaOriginal->actividades()->whereNull('actividad_padre_id')->with(['subActividades', 'disciplinas'])->get();

        foreach ($padres as $padre) {
            $nuevoPadre = $padre->replicate();
            $nuevoPadre->agenda_anual_id = $nuevaAgenda->id;
            $nuevoPadre->fecha_inicio = $this->ajustarAnioFecha($padre->fecha_inicio, $nuevoAnio);
            $nuevoPadre->fecha_fin = $this->ajustarAnioFecha($padre->fecha_fin, $nuevoAnio);
            $nuevoPadre->save();

            if ($padre->requiere_asistencia) {
                $nuevoPadre->disciplinas()->sync($padre->disciplinas->pluck('id'));
            }

            foreach ($padre->subActividades as $hijo) {
                $nuevoHijo = $hijo->replicate();
                $nuevoHijo->agenda_anual_id = $nuevaAgenda->id;
                $nuevoHijo->actividad_padre_id = $nuevoPadre->id;
                $nuevoHijo->fecha_inicio = $this->ajustarAnioFecha($hijo->fecha_inicio, $nuevoAnio);
                $nuevoHijo->fecha_fin = $this->ajustarAnioFecha($hijo->fecha_fin, $nuevoAnio);
                $nuevoHijo->save();

                if ($hijo->requiere_asistencia) {
                    $nuevoHijo->disciplinas()->sync($hijo->disciplinas->pluck('id'));
                }
            }
        }

        return ['success' => true];
    }

    /**
     * Helper para ajustar fechas al clonar
     */
    private function ajustarAnioFecha($fecha, $nuevoAnio)
    {
        if (!$fecha) return null;
        $d = \Carbon\Carbon::parse($fecha);
        
        $anioInt = (int) $nuevoAnio;
        
        if ($d->month == 2 && $d->day == 29 && !\Carbon\Carbon::create($anioInt)->isLeapYear()) {
            return \Carbon\Carbon::create($anioInt, 2, 28);
        }
        
        return $d->year($anioInt);
    }

    /**
     * Busca una agenda simple por ID
     */
    public function findAgenda($id)
    {
        return AgendaAnual::find($id);
    }

    /**
     * Actualiza el estatus de una agenda (Publicar o Reformular)
     */
    public function cambiarEstatus($id, $estatus)
    {
        $agenda = $this->findAgenda($id);
        
        if ($agenda) {
            $agenda->update(['estatus' => $estatus]);
            return true;
        }
        return false;
    }

    /**
     * Obtiene el listado general paginado
     */
    public function getIndexAgendas($perPage = 10)
    {
        $agendasEnFormulacion = AgendaAnual::withCount('actividades')
            ->whereIn('estatus', ['Borrador', 'Reformulación'])
            ->orderBy('anio', 'desc')
            ->paginate($perPage, ['*'], 'borradorPage'); 

        $agendasFormuladas = AgendaAnual::withCount('actividades')
            ->where('estatus', 'Publicada')
            ->orderBy('anio', 'desc')
            ->paginate($perPage, ['*'], 'formuladasPage');

        return [
            'en_formulacion' => $agendasEnFormulacion,
            'formuladas'     => $agendasFormuladas,
        ];
    }

    /**
     * Crea una nueva agenda anual (Siempre inicia en Borrador)
     */
    public function crearAgenda($anio)
    {
        return AgendaAnual::create([
            'anio' => $anio,
            'estatus' => 'Borrador'
        ]);
    }

    /**
     * Actualiza los datos de una agenda existente
     */
    public function actualizarAgenda($id, $anio)
    {
        $agenda = $this->findAgenda($id);
        
        if ($agenda) {
            $agenda->update(['anio' => $anio]);
            return $agenda;
        }
        
        return null;
    }

    /**
     * Elimina una agenda y todas sus actividades (Solo si no está Publicada)
     */
    public function eliminarAgenda($id)
    {
        $agenda = $this->findAgenda($id);
        
        if ($agenda && $agenda->estatus !== 'Publicada') {
            $agenda->actividades()->delete();
            $agenda->delete();
            return true;
        }
        return false;
    }

    //ACTIVIDADES/////////////////////////////////////////////////

    /**
     * Obtiene una agenda específica con todas sus actividades y sub-fases
     */
    public function getAgendaConActividades($id)
    {
        return AgendaAnual::with(['actividades' => function ($query) {
            $query->whereNull('actividad_padre_id')
                  ->with('subActividades');
        }])->find($id);
    }

    /**
     * Obtiene los detalles de una actividad y calcula sus métricas de asistencia
     */
    public function getDetallesYMetricasActividad($id)
    {
        $actividad = Actividad::with([
            'nomenclatura', 
            'disciplinas', 
            'subActividades', 
            'agendaAnual',
            'asistencias.detalles', 
            'asistencias.entrenador'
        ])->findOrFail($id);

        $hoy = \Carbon\Carbon::today();
        $fechaInicio = $actividad->fecha_inicio ? \Carbon\Carbon::parse($actividad->fecha_inicio)->startOfDay() : null;
        $fechaFin = $actividad->fecha_fin ? \Carbon\Carbon::parse($actividad->fecha_fin)->endOfDay() : null;

        $estadoAsistencia = 'Programado';
        if (!$fechaInicio || $hoy->lt($fechaInicio)) {
            $estadoAsistencia = 'Programado';
        } elseif ($hoy->between($fechaInicio, $fechaFin)) {
            $estadoAsistencia = 'Abierto';
        } else {
            $estadoAsistencia = 'Cerrado';
        }

        $totalExternos = 0;
        $totalAtletasPresentes = 0;
        $porcentajeGlobal = 0;

        if ($actividad->requiere_asistencia) {
            $totalExternos = $actividad->asistencias->sum('cantidad_externos');
            $totalAtletasRegistrados = 0;

            foreach ($actividad->asistencias as $asistencia) {
                $presentes = $asistencia->detalles->where('estatus', 'Presente')->count();
                $totalAtletasPresentes += $presentes;
                $totalAtletasRegistrados += $asistencia->detalles->count();
            }

            if ($totalAtletasRegistrados > 0) {
                $porcentajeGlobal = round(($totalAtletasPresentes / $totalAtletasRegistrados) * 100);
            }
        }

        return [
            'actividad'             => $actividad,
            'estadoAsistencia'      => $estadoAsistencia,
            'totalExternos'         => $totalExternos,
            'totalAtletasPresentes' => $totalAtletasPresentes,
            'porcentajeGlobal'      => $porcentajeGlobal,
        ];
    }

    /**
     * Crea una nueva actividad dentro de una agenda y sincroniza sus disciplinas
     */
    public function crearActividad(array $datosActividad, array $disciplinasIds = [])
    {
        $actividad = Actividad::create($datosActividad);

        if ($actividad->requiere_asistencia && !empty($disciplinasIds)) {
            $actividad->disciplinas()->sync($disciplinasIds);
        }

        return $actividad;
    }

    /**
     * Obtiene una actividad específica con sus relaciones (Ideal para modales de Edición)
     */
    public function getActividadParaEdicion($id)
    {
        return Actividad::with(['disciplinas', 'agendaAnual'])->findOrFail($id);
    }

    /**
     * Actualiza una actividad existente y sincroniza sus disciplinas
     */
    public function actualizarActividad($id, array $datosActividad, array $disciplinasIds = [])
    {
        $actividad = Actividad::findOrFail($id);
        
        $actividad->update($datosActividad);

        if ($actividad->requiere_asistencia) {
            $actividad->disciplinas()->sync($disciplinasIds);
        } else {
            $actividad->disciplinas()->sync([]);
        }

        return $actividad;
    }

    /**
     * Elimina una actividad específica y sus subfases
     */
    public function eliminarActividad($id)
    {
        $actividad = Actividad::find($id);
        
        if ($actividad) {
            $actividad->subActividades()->delete(); 
            $actividad->delete();
            return true;
        }
        return false;
    }
}