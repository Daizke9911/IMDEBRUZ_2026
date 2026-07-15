<?php

namespace App\Livewire\Estadisticas\EstadisticasGestionDeportiva;

use App\Models\PlanFisico;
use App\Models\PlanFisicoPrueba;
use App\Models\PlanFisicoResultado;
use Carbon\Carbon;
use Livewire\Component;

class PlanFisicoEstadisticas extends Component
{
            public function render()
    {
        // 1. KPIs Superiores
        $totalPlanes = PlanFisico::count();
        $planesActivos = PlanFisico::where('estado', 'activo')->count();
        $planesCompletados = PlanFisico::whereIn('estado', ['completado', 'finalizado'])->count();
        $totalPruebasEvaluadas = PlanFisicoResultado::count();

        // 2. Gráfica 1: Evolución de Planes Creados (Últimos 6 meses)
        $planesData = PlanFisico::where('created_at', '>=', now()->subMonths(6))
            ->orderBy('created_at', 'asc')
            ->get()
            ->groupBy(function ($plan) {
                return Carbon::parse($plan->created_at)->format('Y-m');
            });

        $planesMesLabels = [];
        $planesMesData = [];
        foreach ($planesData as $mes => $planes) {
            $planesMesLabels[] = Carbon::createFromFormat('Y-m', $mes)->locale('es')->isoFormat('MMM YY');
            $planesMesData[] = $planes->count();
        }

        $dataPlanesMes = [
            'labels' => empty($planesMesLabels) ? ['Sin Registros'] : $planesMesLabels,
            'data' => empty($planesMesData) ? [0] : $planesMesData
        ];

        // 3. Gráfica 2: Top 5 Pruebas Más Frecuentes (por plan)
        // GROUP BY es estándar en SQL, por lo que count(id) y group by funcionan bien en PgSQL y MySQL.
        $topPruebasQuery = PlanFisicoPrueba::selectRaw('nombre_prueba, COUNT(id) as total_veces')
            ->groupBy('nombre_prueba')
            ->orderByDesc('total_veces')
            ->limit(5)
            ->get();

        $dataTopPruebas = [
            'labels' => $topPruebasQuery->isEmpty() ? ['Sin Registros'] : $topPruebasQuery->pluck('nombre_prueba')->toArray(),
            'data' => $topPruebasQuery->isEmpty() ? [0] : $topPruebasQuery->pluck('total_veces')->toArray()
        ];

        // 4. Gráfica 3: Estado Global de los Planes (Polar Area)
        $estadosQuery = PlanFisico::selectRaw('estado, COUNT(id) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado')
            ->toArray();

        $dataEstadosPolar = [
            'labels' => empty($estadosQuery) ? ['Sin Registros'] : array_map('ucfirst', array_keys($estadosQuery)),
            'data' => empty($estadosQuery) ? [1] : array_values($estadosQuery)
        ];

        // 5. Gráfica 4: Volumen de Evaluaciones (Últimos 6 meses)
        $resultadosData = PlanFisicoResultado::where('fecha_registro', '>=', now()->subMonths(6))
            ->orderBy('fecha_registro', 'asc')
            ->get()
            ->groupBy(function ($resultado) {
                return Carbon::parse($resultado->fecha_registro)->format('Y-m');
            });

        $evaluacionesMesLabels = [];
        $evaluacionesMesData = [];
        foreach ($resultadosData as $mes => $resultados) {
            $evaluacionesMesLabels[] = Carbon::createFromFormat('Y-m', $mes)->locale('es')->isoFormat('MMM YY');
            $evaluacionesMesData[] = $resultados->count();
        }

        $dataEvaluacionesMes = [
            'labels' => empty($evaluacionesMesLabels) ? ['Sin Registros'] : $evaluacionesMesLabels,
            'data' => empty($evaluacionesMesData) ? [0] : $evaluacionesMesData
        ];

        return view('livewire.estadisticas.estadisticas-gestion-deportiva.plan-fisico-estadisticas', compact(
            'totalPlanes', 'planesActivos', 'planesCompletados', 'totalPruebasEvaluadas',
            'dataPlanesMes', 'dataTopPruebas', 'dataEstadosPolar', 'dataEvaluacionesMes'
        ));
    }
}
