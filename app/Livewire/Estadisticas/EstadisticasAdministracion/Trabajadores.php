<?php

namespace App\Livewire\Estadisticas\EstadisticasAdministracion;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Carbon;
use OwenIt\Auditing\Models\Audit;
use App\Models\Trabajador;
use App\Models\Cargo;
use App\Models\Genero;

class Trabajadores extends Component
{
    public string $context = 'modulo'; 

    public string $rangoTiempo = 'siempre';

    #[Computed]
    public function topTrabajadoresActivos()
    {
        return Audit::selectRaw('user_type, user_id, count(*) as total_acciones')
            ->whereNotNull('user_id')
            ->where('user_type', \App\Models\User::class)
            ->whereHas('user', function ($query) {
                $query->whereHas('persona', function ($q) {
                    $q->has('trabajador');
                });
            })
            ->with(['user.persona.trabajador.cargo'])
            ->groupBy('user_type', 'user_id')
            ->orderByDesc('total_acciones')
            ->take(5)
            ->get();
    }

    #[Computed]
    public function totalTrabajadores()
    {
        return Trabajador::count();
    }

    #[Computed]
    public function porCargo()
    {
        return Cargo::withCount('trabajadores')
            ->has('trabajadores')
            ->orderByDesc('trabajadores_count')
            ->get();
    }

    #[Computed]
    public function porGenero()
    {
        return Genero::withCount(['personas' => function ($query) {
            $query->has('trabajador');
        }])
        ->whereHas('personas', function ($query) {
            $query->has('trabajador');
        })
        ->get();
    }

    #[Computed]
    public function chartDataCargos()
    {
        $cargos = $this->porCargo(); 

        return [
            'labels' => $cargos->pluck('nombre_cargo')->toArray(), 
            'data'   => $cargos->pluck('trabajadores_count')->toArray(),
        ];
    }

    public function updatedRangoTiempo()
    {
        $this->dispatch('actualizar-linea', data: $this->chartDataTimeline);
    }

    #[Computed]
    public function chartDataTimeline()
    {
        $query = Trabajador::query();
        
        // Variables por defecto (para 'siempre' u opciones largas)
        $tipoGrafico = 'line';
        $trunc = 'month';
        $formatoFecha = 'M Y'; // Ej: Jun 2026

        switch ($this->rangoTiempo) {
            case 'hoy':
                $query->whereDate('created_at', now()->toDateString());
                $trunc = 'hour'; // Agrupamos por hora en PostgreSQL
                $formatoFecha = 'h:i A'; // Ej: 02:00 PM
                $tipoGrafico = 'bar'; // Cambiamos a gráfico de barras
                break;
                
            case 'esta_semana':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                $trunc = 'day'; // Agrupamos por día
                $formatoFecha = 'd M';
                break;
                
            case 'este_mes':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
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

    public function render()
    {
        return view('livewire.estadisticas.estadisticas-administracion.trabajadores');
    }
}
