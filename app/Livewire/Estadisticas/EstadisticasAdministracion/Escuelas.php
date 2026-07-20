<?php

namespace App\Livewire\Estadisticas\EstadisticasAdministracion;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Carbon;
use App\Models\EscuelasClubes;
use App\Models\TipoOrganizacion;
use App\Models\ClubVerificacion;
use Illuminate\Support\Facades\DB;

class Escuelas extends Component
{
    public string $context = 'modulo'; 
    public string $rangoTiempo = 'siempre';

    #[Computed]
    public function totalClubes()
    {
        return EscuelasClubes::count();
    }

    #[Computed]
    public function statsLegalidad()
    {
        $total = $this->totalClubes();
        $legales = EscuelasClubes::where('club_legal', true)->count();

        return [
            'total' => $total,
            'legales' => $legales,
            'porcentaje' => $total > 0 ? round(($legales / $total) * 100) : 0
        ];
    }

    #[Computed]
    public function porEstatus()
    {
        return EscuelasClubes::selectRaw('estatus, count(*) as total')
            ->groupBy('estatus')
            ->orderByDesc('total')
            ->get();
    }

    #[Computed]
    public function chartDataTipos()
    {
        $tipos = TipoOrganizacion::withCount('escuelas_clubes')
            ->has('escuelas_clubes')
            ->orderByDesc('escuelas_clubes_count')
            ->get();

        return [
            'labels' => $tipos->pluck('nombre')->toArray(),
            'data'   => $tipos->pluck('escuelas_clubes_count')->toArray(),
        ];
    }

    public function updatedRangoTiempo()
    {
        $this->dispatch('actualizar-linea', data: $this->chartDataVerificaciones);
    }

    #[Computed]
    public function chartDataVerificaciones()
    {
        $query = ClubVerificacion::query();
        
        $tipoGrafico = 'line';
        $trunc = 'month';
        $formatoFecha = 'M Y'; 

        switch ($this->rangoTiempo) {
            case 'hoy':
                $query->whereDate('fecha_visita', now()->toDateString());
                $trunc = 'hour'; 
                $formatoFecha = 'h:i A'; 
                $tipoGrafico = 'bar'; 
                break;
            case 'esta_semana':
                $query->whereBetween('fecha_visita', [now()->startOfWeek(), now()->endOfWeek()]);
                $trunc = 'day'; 
                $formatoFecha = 'd M';
                break;
            case 'este_mes':
                $query->whereMonth('fecha_visita', now()->month)->whereYear('fecha_visita', now()->year);
                $trunc = 'day';
                $formatoFecha = 'd M';
                break;
            case 'este_anio':
                $query->whereYear('fecha_visita', now()->year);
                break;
            case 'ultimos_6_meses':
                $query->where('fecha_visita', '>=', now()->subMonths(6));
                break;
        }

        $historico = $query->selectRaw("DATE_TRUNC('{$trunc}', fecha_visita) as fecha_agrupada, count(*) as total")
            ->groupByRaw("DATE_TRUNC('{$trunc}', fecha_visita)")
            ->orderBy('fecha_agrupada', 'asc')
            ->get();

        return [
            'labels' => $historico->map(function ($item) use ($formatoFecha) {
                return Carbon::parse($item->fecha_agrupada)->translatedFormat($formatoFecha);
            })->toArray(),
            'data'   => $historico->pluck('total')->toArray(),
            'type'   => $tipoGrafico
        ];
    }

    #[Computed]
    public function topComunidades()
    {
        $clubes = EscuelasClubes::with('instalacion.comunidad')->get();
        
        $conteoComunidades = [];

        foreach ($clubes as $club) {
            $comunidadNombre = $club->instalacion?->comunidad?->comunidad ?? 'Sin Comunidad Asignada';
            
            if (!isset($conteoComunidades[$comunidadNombre])) {
                $conteoComunidades[$comunidadNombre] = 0;
            }
            $conteoComunidades[$comunidadNombre]++;
        }

        arsort($conteoComunidades);
        
        return collect(array_slice($conteoComunidades, 0, 5, true))->map(function($total, $nombre) {
            return (object) ['nombre' => $nombre, 'total' => $total];
        })->values();
    }

    #[Computed]
    public function topInstalacionesOcupadas()
    {
        return \App\Models\Instalaciones::withCount('escuelasClubes')
            ->has('escuelasClubes')
            ->orderByDesc('escuelas_clubes_count')
            ->take(5)
            ->get();
    }

    #[Computed]
    public function chartDataDiversidad()
    {
        $clubes = EscuelasClubes::withCount('disciplinas')->get();

        $rangos = [
            'Unidisciplinarios (1 Deporte)' => 0,
            'Multidisciplinarios (+2 Deportes)' => 0,
            'Sin Disciplina Asignada' => 0,
        ];

        foreach ($clubes as $club) {
            if ($club->disciplinas_count == 1) {
                $rangos['Unidisciplinarios (1 Deporte)']++;
            } elseif ($club->disciplinas_count > 1) {
                $rangos['Multidisciplinarios (+2 Deportes)']++;
            } else {
                $rangos['Sin Disciplina Asignada']++;
            }
        }

        return [
            'labels' => array_keys($rangos),
            'data'   => array_values($rangos),
        ];
    }

    #[Computed]
    public function topClubesPoblacion()
    {
        return EscuelasClubes::withCount('atletas')
            ->has('atletas')
            ->orderByDesc('atletas_count')
            ->take(5)
            ->get();
    }

    #[Computed]
    public function chartDataMadurez()
    {
        $clubes = EscuelasClubes::whereNotNull('fecha_fundacion')->get();
        $rangos = ['Emergentes (< 3 años)' => 0, 'Consolidados (3-10 años)' => 0, 'Históricos (> 10 años)' => 0];

        foreach ($clubes as $club) {
            $anios = Carbon::parse($club->fecha_fundacion)->age;
            if ($anios < 3) $rangos['Emergentes (< 3 años)']++;
            elseif ($anios <= 10) $rangos['Consolidados (3-10 años)']++;
            else $rangos['Históricos (> 10 años)']++;
        }

        return [
            'labels' => array_keys($rangos),
            'data'   => array_values($rangos),
        ];
    }

    #[Computed]
    public function statsAuditorias()
    {
        // Contamos clubes activos
        $totalActivos = EscuelasClubes::where('estatus', 'activo')->count();
        
        $auditados = EscuelasClubes::where('estatus', 'activo')
            ->whereIn('id', function($query) {
                $query->select('escuela_club_id')
                      ->from('club_verificaciones')
                      ->where('fecha_visita', '>=', now()->subYear());
            })->count();

        return [
            'total' => $totalActivos,
            'auditados' => $auditados,
            'pendientes' => $totalActivos - $auditados,
            'porcentaje' => $totalActivos > 0 ? round(($auditados / $totalActivos) * 100) : 0
        ];
    }

    #[Computed]
    public function ratiosCalidad()
    {
        $clubes = EscuelasClubes::withCount(['atletas', 'entrenadores'])
            ->has('atletas')
            ->get()
            ->map(function($club) {
                $entrenadores = $club->entrenadores_count > 0 ? $club->entrenadores_count : 1; 
                $ratio = round($club->atletas_count / $entrenadores, 1);
                
                $riesgo = 'Óptimo';
                $color = 'emerald';
                if ($club->entrenadores_count == 0 || $ratio >= 25) { 
                    $riesgo = 'Crítico'; $color = 'red'; 
                } elseif ($ratio >= 15) { 
                    $riesgo = 'Alerta'; $color = 'amber'; 
                }

                return (object)[
                    'id' => $club->id,
                    'nombre' => $club->nombre_escuela,
                    'atletas' => $club->atletas_count,
                    'entrenadores' => $club->entrenadores_count,
                    'ratio' => $ratio,
                    'riesgo' => $riesgo,
                    'color' => $color
                ];
            })
            ->sortByDesc('ratio')
            ->take(5)
            ->values();

        return $clubes;
    }

    #[Computed]
    public function matrizRiesgo()
    {
        $clubes = EscuelasClubes::select('estatus', 'club_legal')->get();
        $matriz = [
            'optimo' => 0,
            'riesgo' => 0,
            'rescate' => 0,
            'inactivo' => 0 
        ];

        foreach ($clubes as $club) {
            if ($club->estatus === 'activo' && $club->club_legal) $matriz['optimo']++;
            elseif ($club->estatus === 'activo' && !$club->club_legal) $matriz['riesgo']++;
            elseif ($club->estatus !== 'activo' && $club->club_legal) $matriz['rescate']++;
            else $matriz['inactivo']++;
        }
        return $matriz;
    }

    #[Computed]
    public function topVisitadores()
    {
        return ClubVerificacion::selectRaw('visitador_nombre, count(*) as total')
            ->whereYear('fecha_visita', now()->year)
            ->groupBy('visitador_nombre')
            ->orderByDesc('total')
            ->take(5)
            ->get();
    }

    #[Computed]
    public function chartDataEquidad()
    {
        $topClubesIds = EscuelasClubes::withCount('atletas')
            ->orderByDesc('atletas_count')
            ->take(5)
            ->pluck('id');

        $clubes = EscuelasClubes::with(['atletas.persona'])->whereIn('id', $topClubesIds)->get();
        
        $nombres = [];
        $masculinos = [];
        $femeninos = [];

        $clubes = $clubes->sortByDesc(fn($c) => $c->atletas->count());

        foreach ($clubes as $club) {
            $nombres[] = substr($club->nombre_escuela, 0, 15) . '...';
            $masc = 0;
            $fem = 0;

            foreach ($club->atletas as $atleta) {
                if ($atleta->persona?->genero_id == 1) $masc++; 
                else $fem++; 
            }
            $masculinos[] = $masc;
            $femeninos[] = $fem;
        }

        return [
            'labels' => $nombres,
            'masculinos' => $masculinos,
            'femeninos' => $femeninos,
        ];
    }

    #[Computed]
    public function chartDataDirigencia()
    {
        $clubes = EscuelasClubes::with('encargado.persona')->whereNotNull('encargado_id')->get();
        $rangos = [
            'Jóvenes (< 30 años)' => 0,
            'Contemporáneos (30-50 años)' => 0,
            'Experimentados (> 50 años)' => 0,
        ];

        foreach ($clubes as $club) {
            $fechaNacimiento = $club->encargado?->persona?->fecha_nacimiento;
            if ($fechaNacimiento) {
                $edad = Carbon::parse($fechaNacimiento)->age;
                if ($edad < 30) $rangos['Jóvenes (< 30 años)']++;
                elseif ($edad <= 50) $rangos['Contemporáneos (30-50 años)']++;
                else $rangos['Experimentados (> 50 años)']++;
            }
        }

        return [
            'labels' => array_keys($rangos),
            'data'   => array_values($rangos),
        ];
    }

    public function render()
    {
        return view('livewire.estadisticas.estadisticas-administracion.escuelas');
    }
}