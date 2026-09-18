<?php

namespace App\Livewire\Estadisticas\EstadisticasAdministracion;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Carbon;
use OwenIt\Auditing\Models\Audit;
use App\Models\Entrenador;
use App\Models\Disciplina;
use App\Models\Genero;
use App\Models\User;
use App\Models\EscuelasClubes;
use App\Models\Persona;

class Entrenadores extends Component
{
    public string $context = 'modulo'; 

    public string $rangoTiempo = 'siempre';

    #[Computed]
    public function topEntrenadoresActivos()
    {
        $entrenadoresIds = User::role('entrenador')->pluck('id');

        return Audit::selectRaw('user_type, user_id, count(*) as total_acciones')
            ->whereIn('user_id', $entrenadoresIds)
            ->where('url', 'like', '%/api/%')
            ->with(['user.persona.entrenador.disciplina'])
            ->groupBy('user_type', 'user_id')
            ->orderByDesc('total_acciones')
            ->take(5)
            ->get();
    }

    #[Computed]
    public function totalEntrenadores()
    {
        return Entrenador::count();
    }

    #[Computed]
    public function porDisciplina()
    {
        return Disciplina::withCount('entrenador')
            ->has('entrenador')
            ->orderByDesc('entrenador_count')
            ->get();
    }

    #[Computed]
    public function porGenero()
    {
        return Genero::withCount(['personas' => function ($query) {
            $query->has('entrenador');
        }])
        ->whereHas('personas', function ($query) {
            $query->has('entrenador');
        })
        ->get();
    }

    #[Computed]
    public function chartDataDisciplinas()
    {
        $disciplinas = $this->porDisciplina(); 

        return [
            'labels' => $disciplinas->pluck('nombre_disciplina')->toArray(), 
            'data'   => $disciplinas->pluck('entrenador_count')->toArray(),
        ];
    }

    public function updatedRangoTiempo()
    {
        $this->dispatch('actualizar-linea', data: $this->chartDataTimeline);
    }

    #[Computed]
    public function chartDataTimeline()
    {
        $query = Entrenador::query();
        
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

    #[Computed]
    public function chartDataExperiencia()
    {
        $experiencias = Entrenador::pluck('experiencia_anios');
        
        $rangos = [
            'Junior (0-2 años)' => 0,
            'Semi-Senior (3-5 años)' => 0,
            'Senior (6-10 años)' => 0,
            'Máster (+10 años)' => 0,
        ];

        foreach ($experiencias as $exp) {
            if ($exp <= 2) $rangos['Junior (0-2 años)']++;
            elseif ($exp <= 5) $rangos['Semi-Senior (3-5 años)']++;
            elseif ($exp <= 10) $rangos['Senior (6-10 años)']++;
            else $rangos['Máster (+10 años)']++;
        }

        return [
            'labels' => array_keys($rangos),
            'data'   => array_values($rangos),
        ];
    }

    #[Computed]
    public function topEntrenadoresCarga()
    {
        return Entrenador::with(['persona', 'disciplina'])
            ->withCount('atletas')
            ->has('atletas')
            ->orderByDesc('atletas_count')
            ->take(5)
            ->get();
    }

    #[Computed]
    public function topCoberturaEscuelas()
    {
        return EscuelasClubes::withCount('entrenadores') 
            ->has('entrenadores')
            ->orderByDesc('entrenadores_count')
            ->take(5)
            ->get();
    }

    #[Computed]
    public function chartDataEdades()
    {
        $fechasNacimiento = Persona::whereHas('entrenador')->pluck('fecha_nacimiento');
        
        $rangos = [
            '20-30 años' => 0,
            '31-40 años' => 0,
            '41-50 años' => 0,
            '+50 años' => 0,
        ];

        foreach ($fechasNacimiento as $fecha) {
            if (!$fecha) continue;
            
            $edad = Carbon::parse($fecha)->age;
            
            if ($edad <= 30) $rangos['20-30 años']++;
            elseif ($edad <= 40) $rangos['31-40 años']++;
            elseif ($edad <= 50) $rangos['41-50 años']++;
            else $rangos['+50 años']++;
        }

        return [
            'labels' => array_keys($rangos),
            'data'   => array_values($rangos),
        ];
    }

    public function render()
    {
        return view('livewire.estadisticas.estadisticas-administracion.entrenadores');
    }
}