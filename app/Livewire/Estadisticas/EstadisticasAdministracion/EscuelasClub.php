<?php

namespace App\Livewire\Estadisticas\EstadisticasAdministracion;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Carbon;
use App\Models\EscuelasClubes;
use App\Models\TipoOrganizacion;
use App\Models\ClubVerificacion;
use Illuminate\Support\Facades\DB;

class EscuelasClub extends Component
{
    public string $context = 'modulo'; 
    public string $rangoTiempo = 'siempre';

    #[Computed]
    public function totalClubes()
    {
        return EscuelasClubes::count(); //[cite: 22]
    }

    #[Computed]
    public function statsLegalidad()
    {
        $total = $this->totalClubes();
        // Contamos las organizaciones que tienen el check de club_legal[cite: 22]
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
        // Agrupamos por estatus (ej. 'activo', 'inactivo')[cite: 22]
        return EscuelasClubes::selectRaw('estatus, count(*) as total')
            ->groupBy('estatus')
            ->orderByDesc('total')
            ->get();
    }

    #[Computed]
    public function chartDataTipos()
    {
        // Distribución por Tipo de Organización (Escuela, Club, Liga, etc.)[cite: 21, 22]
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

    // Línea de tiempo basada en las supervisiones/verificaciones realizadas a los clubes[cite: 18]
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

        // Agrupamos usando la fecha_visita[cite: 18]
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

    // Presencia geográfica: Clubes por Comunidad
    #[Computed]
    public function topComunidades()
    {
        // Traemos los clubes con sus relaciones de instalación y comunidad[cite: 20, 22]
        $clubes = EscuelasClubes::with('instalacion.comunidad')->get();
        
        $conteoComunidades = [];

        foreach ($clubes as $club) {
            $comunidadNombre = $club->instalacion?->comunidad?->comunidad ?? 'Sin Comunidad Asignada'; //[cite: 19]
            
            if (!isset($conteoComunidades[$comunidadNombre])) {
                $conteoComunidades[$comunidadNombre] = 0;
            }
            $conteoComunidades[$comunidadNombre]++;
        }

        // Ordenamos de mayor a menor y tomamos el Top 5
        arsort($conteoComunidades);
        
        return collect(array_slice($conteoComunidades, 0, 5, true))->map(function($total, $nombre) {
            return (object) ['nombre' => $nombre, 'total' => $total];
        });
    }

    public function render()
    {
        return view('livewire.estadisticas.estadisticas-administracion.escuelas-club');
    }
}