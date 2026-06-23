<?php

namespace App\Livewire\Estadisticas\EstadisticasAdministracion;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Carbon;
use App\Models\Atleta;
use App\Models\AtletaAcademia;
use App\Models\AtletaMorfologico;
use App\Models\Disciplina;
use App\Models\Genero;
use App\Models\EscuelasClubes;
use App\Models\Persona;
use Illuminate\Support\Facades\DB;

class Atletas extends Component
{
    public string $context = 'modulo'; 
    public string $rangoTiempo = 'siempre';

    #[Computed]
    public function totalAtletas()
    {
        return Atleta::count();
    }

    #[Computed]
    public function porDisciplina()
    {
        return Disciplina::withCount('atletas')
            ->has('atletas')
            ->orderByDesc('atletas_count')
            ->get();
    }

    #[Computed]
    public function porGenero()
    {
        return Genero::withCount(['personas' => function ($query) {
            $query->has('atleta');
        }])
        ->whereHas('personas', function ($query) {
            $query->has('atleta');
        })
        ->get();
    }

    #[Computed]
    public function chartDataDisciplinas()
    {
        $disciplinas = $this->porDisciplina(); 
        return [
            'labels' => $disciplinas->pluck('nombre_disciplina')->toArray(), 
            'data'   => $disciplinas->pluck('atletas_count')->toArray(),
        ];
    }

    public function updatedRangoTiempo()
    {
        $this->dispatch('actualizar-linea', data: $this->chartDataTimeline);
    }

    #[Computed]
    public function chartDataTimeline()
    {
        $query = Atleta::query();
        
        $tipoGrafico = 'line';
        $trunc = 'month';
        $formatoFecha = 'M Y'; 

        switch ($this->rangoTiempo) {
            case 'hoy':
                $query->whereDate('created_at', now()->toDateString());
                $trunc = 'hour'; 
                $formatoFecha = 'h:i A'; 
                $tipoGrafico = 'bar'; 
                break;
            case 'esta_semana':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                $trunc = 'day'; 
                $formatoFecha = 'd M';
                break;
            case 'este_mes':
                $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
                $trunc = 'day';
                $formatoFecha = 'd M';
                break;
            case 'este_anio':
                $query->whereYear('created_at', now()->year);
                break;
            case 'ultimos_6_meses':
                $query->where('created_at', '>=', now()->subMonths(6));
                break;
        }

        $historico = $query->selectRaw("DATE_TRUNC('{$trunc}', created_at) as fecha_agrupada, count(*) as total")
            ->groupByRaw("DATE_TRUNC('{$trunc}', created_at)")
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

    // --- NUEVAS MÉTRICAS: EDADES Y ACADEMIA ---

    #[Computed]
    public function chartDataEdades()
    {
        $fechasNacimiento = Persona::whereHas('atleta')->pluck('fecha_nacimiento');
        
        // Agrupamos por categorías deportivas estándar
        $rangos = [
            'Sub-10 (0-9 años)' => 0,
            'Sub-15 (10-14 años)' => 0,
            'Sub-20 (15-19 años)' => 0,
            'Adultos (+20 años)' => 0,
        ];

        foreach ($fechasNacimiento as $fecha) {
            if (!$fecha) continue;
            $edad = Carbon::parse($fecha)->age;
            
            if ($edad <= 9) $rangos['Sub-10 (0-9 años)']++;
            elseif ($edad <= 14) $rangos['Sub-15 (10-14 años)']++;
            elseif ($edad <= 19) $rangos['Sub-20 (15-19 años)']++;
            else $rangos['Adultos (+20 años)']++;
        }

        return [
            'labels' => array_keys($rangos),
            'data'   => array_values($rangos),
        ];
    }

    #[Computed]
    public function chartDataNivelAcademico()
    {
        $niveles = AtletaAcademia::selectRaw('nivel_academico, count(*) as total')
            ->whereNotNull('nivel_academico')
            ->where('nivel_academico', '!=', '')
            ->groupBy('nivel_academico')
            ->orderByDesc('total')
            ->get();

        return [
            'labels' => $niveles->pluck('nivel_academico')->toArray(),
            'data'   => $niveles->pluck('total')->toArray(),
        ];
    }

    #[Computed]
    public function topEscuelasDeportivas()
    {
        return EscuelasClubes::withCount('atletas')
            ->has('atletas')
            ->orderByDesc('atletas_count')
            ->take(5)
            ->get();
    }

    #[Computed]
    public function topInstitucionesEducativas()
    {
        return AtletaAcademia::selectRaw('nombre_institucion, count(*) as total')
            ->whereNotNull('nombre_institucion')
            ->where('nombre_institucion', '!=', '')
            ->groupBy('nombre_institucion')
            ->orderByDesc('total')
            ->take(5)
            ->get();
    }

    #[Computed]
    public function statsMedicas()
    {
        $totalEvaluados = AtletaMorfologico::count();
        $alergicos = AtletaMorfologico::where('alergico_medicamentos', true)->count();
        
        return [
            'evaluados' => $totalEvaluados,
            'alergicos' => $alergicos,
            'porcentaje' => $totalEvaluados > 0 ? round(($alergicos / $totalEvaluados) * 100) : 0
        ];
    }

    #[Computed]
    public function statsRepresentacionLegal()
    {
        $total = Atleta::count();
        $conRepresentante = Atleta::whereHas('representantes', function ($query) {
            $query->where('es_representante_legal', true);
        })->count();

        return [
            'total' => $total,
            'con_legal' => $conRepresentante,
            'porcentaje' => $total > 0 ? round(($conRepresentante / $total) * 100) : 0
        ];
    }

    #[Computed]
    public function chartDataAsistencia()
    {
        $data = DB::table('actividad_atleta')
            ->select(DB::raw("DATE_TRUNC('month', created_at) as mes, AVG(CAST(nota_asistencia AS numeric)) as promedio"))
            ->where('created_at', '>=', now()->subYear())
            ->groupBy('mes')
            ->orderBy('mes', 'asc')
            ->get();

        return [
            'labels' => $data->map(fn($item) => Carbon::parse($item->mes)->translatedFormat('M Y'))->toArray(),
            'data'   => $data->map(fn($item) => round($item->promedio, 2))->toArray(),
        ];
    }

    #[Computed]
    public function chartDataAntiguedad()
    {
        $atletas = Atleta::select('created_at')->get();
        $rangos = ['< 6 meses' => 0, '6m - 2 años' => 0, '+ 2 años' => 0];

        foreach ($atletas as $a) {
            $meses = Carbon::parse($a->created_at)->diffInMonths(now());
            if ($meses < 6) $rangos['< 6 meses']++;
            elseif ($meses <= 24) $rangos['6m - 2 años']++;
            else $rangos['+ 2 años']++;
        }

        return [
            'labels' => array_keys($rangos),
            'data'   => array_values($rangos),
        ];
    }

    public function render()
    {
        return view('livewire.estadisticas.estadisticas-administracion.atletas')->layout('layouts.app');
    }
}