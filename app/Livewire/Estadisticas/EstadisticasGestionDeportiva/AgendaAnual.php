<?php

namespace App\Livewire\Estadisticas\EstadisticasGestionDeportiva;

use App\Models\Actividad;
use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\AgendaAnual as ModeloAgenda;
use App\Models\ActividadNomenclatura;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AgendaAnual extends Component
{
    public $anioSeleccionado;
    public $aniosDisponibles = [];

    public function mount()
    {
        $this->aniosDisponibles = ModeloAgenda::orderBy('anio', 'desc')->pluck('anio')->toArray();
        $this->anioSeleccionado = in_array(date('Y'), $this->aniosDisponibles) ? date('Y') : ($this->aniosDisponibles[0] ?? date('Y'));
    }

    public function updatedAnioSeleccionado()
    {
        $this->dispatch('actualizar-graficas-agenda', 
            meses:         $this->chartDataMeses(),
            nomenclaturas: $this->chartDataNomenclaturas(),
            alcance:       $this->chartDataAlcance(),
            ausentismo:    $this->chartDataAusentismo(),
            disciplinas:   $this->chartDataDisciplinas(),
            ejecucion:     $this->chartDataEjecucion(),
            demografia:    $this->chartDataDemografia(),
            fidelizacion:  $this->chartDataFidelizacion(),
            interanual:    $this->chartDataInteranual(),
            dias:          $this->chartDataDiasSemana()
        );
    }

    #[Computed]
    public function agenda()
    {
        return ModeloAgenda::where('anio', $this->anioSeleccionado)->first();
    }

    private function getIds()
    {
        if (!$this->agenda) return ['actividades' => [], 'asistencias' => []];
        $actividadesIds = $this->agenda->actividades()->whereNotNull('fecha_inicio')->pluck('id');
        $asistenciasIds = DB::table('asistencias')->whereIn('actividad_id', $actividadesIds)->pluck('id');
        return ['actividades' => $actividadesIds, 'asistencias' => $asistenciasIds];
    }

    #[Computed]
    public function actividadesIds()
    {
        return $this->agenda ? $this->agenda->actividades()->whereNotNull('fecha_inicio')->pluck('id') : collect();
    }

    #[Computed]
    public function totales()
    {
        if (!$this->agenda) return ['eventos' => 0, 'impacto' => 0, 'atletas' => 0];

        $actividadesIds = $this->actividadesIds();
        $asistencias = DB::table('asistencias')->whereIn('actividad_id', $actividadesIds)->get();
        
        $totalExternos = $asistencias->sum('cantidad_externos');
        $asistenciasIds = $asistencias->pluck('id');

        $presentes = DB::table('asistencia_detalles')->whereIn('asistencia_id', $asistenciasIds)->where('estatus', 'Presente')->count();
        $ausentes = DB::table('asistencia_detalles')->whereIn('asistencia_id', $asistenciasIds)->where('estatus', 'Ausente')->count();
        $justificados = DB::table('asistencia_detalles')->whereIn('asistencia_id', $asistenciasIds)->where('estatus', 'Justificado')->count();

        return [
            'eventos' => $actividadesIds->count(),
            'impacto' => $presentes + $totalExternos,
            'atletas' => $presentes + $ausentes + $justificados
        ];
    }

    #[Computed]
    public function chartDataMeses()
    {
        $mesesCount = array_fill(1, 12, 0);
        
        if ($this->agenda) {
            $actividades = $this->agenda->actividades()->whereNotNull('fecha_inicio')->get();
            foreach ($actividades as $act) {
                $mes = Carbon::parse($act->fecha_inicio)->month;
                $mesesCount[$mes]++;
            }
        }

        return [
            'labels' => ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
            'data'   => array_values($mesesCount),
            'type'   => 'line'
        ];
    }

    #[Computed]
    public function chartDataNomenclaturas()
    {
        if (!$this->agenda) return ['labels' => [], 'data' => [], 'colors' => []];

        $agendaId = $this->agenda->id;
        
        $nomenclaturas = ActividadNomenclatura::whereHas('actividades', function($q) use ($agendaId) {
            $q->where('agenda_anual_id', $agendaId);
        })->withCount(['actividades' => function($q) use ($agendaId) {
            $q->where('agenda_anual_id', $agendaId);
        }])->get();
        
        return [
            'labels' => $nomenclaturas->pluck('descripcion')->toArray(),
            'data'   => $nomenclaturas->pluck('actividades_count')->toArray(),
            'colors' => $nomenclaturas->pluck('color_hex')->toArray(),
            'type'   => 'doughnut'
        ];
    }

    #[Computed]
    public function chartDataAlcance()
    {
        if (!$this->agenda) return ['labels' => [], 'data' => [], 'colors' => []];

        $asistencias = DB::table('asistencias')->whereIn('actividad_id', $this->actividadesIds())->get();
        $totalExternos = $asistencias->sum('cantidad_externos');
        $presentes = DB::table('asistencia_detalles')->whereIn('asistencia_id', $asistencias->pluck('id'))->where('estatus', 'Presente')->count();

        return [
            'labels' => ['Atletas Oficiales', 'Comunidad/Público'],
            'data'   => [$presentes, $totalExternos],
            'colors' => ['#3b82f6', '#10b981'],
            'type'   => 'pie'
        ];
    }

    #[Computed]
    public function chartDataAusentismo()
    {
        if (!$this->agenda) return ['labels' => [], 'data' => [], 'colors' => []];

        $asistenciasIds = DB::table('asistencias')->whereIn('actividad_id', $this->actividadesIds())->pluck('id');
        $detalles = DB::table('asistencia_detalles')
            ->whereIn('asistencia_id', $asistenciasIds)
            ->select('estatus', DB::raw('count(*) as total'))
            ->groupBy('estatus')
            ->pluck('total', 'estatus');

        return [
            'labels' => ['Presentes', 'Ausentes', 'Justificados'],
            'data'   => [
                $detalles->get('Presente', 0), 
                $detalles->get('Ausente', 0), 
                $detalles->get('Justificado', 0)
            ],
            'colors' => ['#10b981', '#ef4444', '#f59e0b'],
            'type'   => 'bar'
        ];
    }

    #[Computed]
    public function chartDataDisciplinas()
    {
        if (!$this->agenda) return ['labels' => [], 'data' => [], 'colors' => []];

        $actividades = Actividad::with('disciplinas', 'asistencias.detalles')->where('agenda_anual_id', $this->agenda->id)->get();
        $conteoDisciplinas = [];

        foreach ($actividades as $act) {
            $impacto = $act->asistencias->sum('cantidad_externos');
            foreach ($act->asistencias as $asi) {
                $impacto += $asi->detalles->where('estatus', 'Presente')->count();
            }

            foreach ($act->disciplinas as $disc) {
                $nombre = $disc->nombre_disciplina;
                if (!isset($conteoDisciplinas[$nombre])) $conteoDisciplinas[$nombre] = 0;
                $conteoDisciplinas[$nombre] += $impacto;
            }
        }

        arsort($conteoDisciplinas);
        $top = array_slice($conteoDisciplinas, 0, 6, true);

        return [
            'labels' => array_keys($top),
            'data'   => array_values($top),
            'colors' => ['#f43f5e', '#8b5cf6', '#10b981', '#f59e0b', '#3b82f6', '#64748b'],
            'type'   => 'polarArea'
        ];
    }

    #[Computed]
    public function chartDataEjecucion()
    {
        $ejecutados = array_fill(1, 12, 0);
        $pendientes = array_fill(1, 12, 0);

        if ($this->agenda) {
            $actividades = Actividad::with('asistencias')->where('agenda_anual_id', $this->agenda->id)->whereNotNull('fecha_inicio')->get();
            foreach ($actividades as $act) {
                $mes = Carbon::parse($act->fecha_inicio)->month;
                if ($act->asistencias->count() > 0) {
                    $ejecutados[$mes]++;
                } else {
                    $pendientes[$mes]++;
                }
            }
        }

        return [
            'labels'     => ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
            'ejecutados' => array_values($ejecutados),
            'pendientes' => array_values($pendientes),
            'type'       => 'bar'
        ];
    }

    #[Computed]
    public function chartDataDemografia()
    {
        $masculino = ['infantil' => 0, 'juvenil' => 0, 'adulto' => 0, 'master' => 0];
        $femenino = ['infantil' => 0, 'juvenil' => 0, 'adulto' => 0, 'master' => 0];

        if ($this->agenda) {
            $asistenciasIds = DB::table('asistencias')->whereIn('actividad_id', $this->actividadesIds())->pluck('id');
            $atletasIds = DB::table('asistencia_detalles')
                ->whereIn('asistencia_id', $asistenciasIds)
                ->where('estatus', 'Presente')
                ->distinct()
                ->pluck('atleta_id');

            $atletas = \App\Models\Atleta::with('persona')->whereIn('id', $atletasIds)->get();

            foreach ($atletas as $atleta) {
                $persona = $atleta->persona;
                if (!$persona || !$persona->fecha_nacimiento) continue;

                $edad = Carbon::parse($persona->fecha_nacimiento)->age;
                $categoria = 'master';
                if ($edad <= 12) $categoria = 'infantil';
                elseif ($edad <= 17) $categoria = 'juvenil';
                elseif ($edad <= 35) $categoria = 'adulto';

                if ($persona->genero_id == 1) {
                    $masculino[$categoria]++;
                } else {
                    $femenino[$categoria]++;
                }
            }
        }

        return [
            'labels'   => ['Infantil (5-12)', 'Juvenil (13-17)', 'Adulto (18-35)', 'Máster (36+)'],
            'masculino'=> array_values($masculino),
            'femenino' => array_values($femenino),
            'type'     => 'bar'
        ];
    }

    #[Computed]
    public function topEntrenadores()
    {
        if (!$this->agenda) return collect();

        $asistencias = \App\Models\Asistencia::with('entrenador.persona')
            ->whereIn('actividad_id', $this->actividadesIds())
            ->get();

        $entrenadores = [];
        foreach ($asistencias as $asi) {
            $entId = $asi->entrenador_id;
            if (!$entId || !$asi->entrenador) continue;

            if (!isset($entrenadores[$entId])) {
                $entrenadores[$entId] = [
                    'nombre' => $asi->entrenador->persona->nombre . ' ' . $asi->entrenador->persona->apellido,
                    'total' => 0,
                    'actividades' => 0
                ];
            }
            $entrenadores[$entId]['total'] += $asi->cantidad_externos;
            $entrenadores[$entId]['actividades']++;
        }

        usort($entrenadores, function($a, $b) {
            return $b['total'] <=> $a['total'];
        });

        return collect(array_slice($entrenadores, 0, 5));
    }

    #[Computed]
    public function chartDataFidelizacion()
    {
        $ids = $this->getIds();
        if (empty($ids['asistencias'])) return ['labels' => [], 'data' => [], 'colors' => []];

        $historial = DB::table('asistencia_persona')->whereIn('asistencia_id', $ids['asistencias'])
            ->select('persona_id', DB::raw('count(*) as veces'))->groupBy('persona_id')->get();
            
        $casuales = $historial->where('veces', 1)->count();
        $frecuentes = $historial->where('veces', 2)->count();
        $fidelizados = $historial->where('veces', '>=', 3)->count();

        return [
            'labels' => ['Casuales (1 visita)', 'Frecuentes (2 visitas)', 'Fidelizados (3+ visitas)'],
            'data'   => [$casuales, $frecuentes, $fidelizados],
            'colors' => ['#94a3b8', '#38bdf8', '#0284c7'],
            'type'   => 'doughnut'
        ];
    }

    #[Computed]
    public function chartDataInteranual()
    {
        $anioActual = $this->anioSeleccionado;
        $anioAnterior = $anioActual - 1;

        $agendaAnterior = ModeloAgenda::where('anio', $anioAnterior)->first();
        
        $dataActual = array_fill(1, 12, 0);
        $dataAnterior = array_fill(1, 12, 0);

        if ($this->agenda) {
            foreach ($this->agenda->actividades()->whereNotNull('fecha_inicio')->get() as $act) {
                $dataActual[Carbon::parse($act->fecha_inicio)->month]++;
            }
        }

        if ($agendaAnterior) {
            foreach ($agendaAnterior->actividades()->whereNotNull('fecha_inicio')->get() as $act) {
                $dataAnterior[Carbon::parse($act->fecha_inicio)->month]++;
            }
        }

        return [
            'labels'   => ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'],
            'actual'   => array_values($dataActual),
            'anterior' => array_values($dataAnterior),
            'label_actual'   => 'Eventos ' . $anioActual,
            'label_anterior' => 'Eventos ' . $anioAnterior,
            'type'     => 'line'
        ];
    }

    #[Computed]
    public function chartDataDiasSemana()
    {
        $diasCount = array_fill(1, 7, 0); 
        $nombresDias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];

        if ($this->agenda) {
            $actividades = Actividad::with('asistencias.detalles')->where('agenda_anual_id', $this->agenda->id)->whereNotNull('fecha_inicio')->get();
            foreach ($actividades as $act) {
                $diaIso = Carbon::parse($act->fecha_inicio)->dayOfWeekIso;
                $impacto = $act->asistencias->sum('cantidad_externos');
                foreach ($act->asistencias as $asi) {
                    $impacto += $asi->detalles->where('estatus', 'Presente')->count();
                }
                $diasCount[$diaIso] += $impacto;
            }
        }

        return [
            'labels' => $nombresDias,
            'data'   => array_values($diasCount),
            'type'   => 'radar'
        ];
    }

    #[Computed]
    public function atletasElite()
    {
        $ids = $this->getIds();
        $detalles = DB::table('asistencia_detalles')->whereIn('asistencia_id', $ids['asistencias'])
            ->select('atleta_id', DB::raw("COUNT(CASE WHEN estatus = 'Presente' THEN 1 END) as presentes"), DB::raw('COUNT(*) as total'))
            ->groupBy('atleta_id')
            ->havingRaw('COUNT(*) >= 2') // Mínimo 2 convocatorias para ser evaluado
            ->get();

        $ranking = [];
        foreach ($detalles as $det) {
            $porcentaje = ($det->presentes / $det->total) * 100;
            if ($porcentaje >= 90) {
                $ranking[$det->atleta_id] = $porcentaje;
            }
        }

        arsort($ranking);
        $topIds = array_keys(array_slice($ranking, 0, 5, true));

        if (empty($topIds)) return collect();

        $atletas = \App\Models\Atleta::with('persona')->whereIn('id', $topIds)->get()->keyBy('id');
        
        $resultado = collect();
        foreach ($topIds as $id) {
            $resultado->push((object)[
                'nombre' => $atletas[$id]->persona->nombre . ' ' . $atletas[$id]->persona->apellido,
                'cedula' => $atletas[$id]->persona->cedula,
                'porcentaje' => round($ranking[$id], 1)
            ]);
        }
        return $resultado;
    }

    #[Computed]
    public function alertasDesercion()
    {
        $ids = $this->getIds();
        // Atletas con 3 o más faltas (Ausente) en el año actual
        $detalles = DB::table('asistencia_detalles')->whereIn('asistencia_id', $ids['asistencias'])
            ->select('atleta_id', DB::raw("COUNT(CASE WHEN estatus = 'Ausente' THEN 1 END) as ausencias"))
            ->groupBy('atleta_id')
            ->havingRaw("COUNT(CASE WHEN estatus = 'Ausente' THEN 1 END) >= 3")
            ->orderByDesc('ausencias')
            ->limit(5)
            ->get();

        if ($detalles->isEmpty()) return collect();

        $atletas = \App\Models\Atleta::with('persona')->whereIn('id', $detalles->pluck('atleta_id'))->get()->keyBy('id');
        
        $resultado = collect();
        foreach ($detalles as $det) {
            $resultado->push((object)[
                'nombre' => $atletas[$det->atleta_id]->persona->nombre . ' ' . $atletas[$det->atleta_id]->persona->apellido,
                'ausencias' => $det->ausencias
            ]);
        }
        return $resultado;
    }

    public function render()
    {
        return view('livewire.estadisticas.estadisticas-gestion-deportiva.agenda-anual');
    }
}