<?php

namespace App\Livewire\Estadisticas\EstadisticasGestionDeportiva;

use Livewire\Component;
use App\Models\Atleta;
use App\Models\ConsumoDiario;
use App\Models\PlanNutricional;
use App\Models\EvaluacionAntropometrica;
use Carbon\Carbon;

class NucleoNutricional extends Component
{
public function render()
    {// ==========================================
        // KPIs SUPERIORES
        // ==========================================
        $totalAtletas = Atleta::count();
        
        $planesActivos = PlanNutricional::where('activo', true)
            ->where('fecha_inicio', '<=', now())
            ->where('fecha_fin', '>=', now())
            ->count();
            
        $totalEvaluaciones = EvaluacionAntropometrica::count();
        $cobertura = $totalAtletas > 0 ? round(($planesActivos / $totalAtletas) * 100) : 0;

        // ==========================================
        // GRÁFICA 1: Adherencia Global (Últimos 7 días)
        // ==========================================
        $labelsAdherencia = [];
        $dataAdherencia = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $fecha = now()->subDays($i)->format('Y-m-d');
            $diaNombre = ucfirst(now()->subDays($i)->locale('es')->isoFormat('ddd'));
            
            // Suma de todas las calorías objetivo de todos los planes activos ese día
            $metaGlobal = PlanNutricional::where('activo', true)
                ->where('fecha_inicio', '<=', $fecha)
                ->where('fecha_fin', '>=', $fecha)
                ->sum('calorias_objetivo');
                
            // Suma de todas las calorías consumidas por todos los atletas ese día
            $consumoGlobal = ConsumoDiario::whereDate('fecha_consumo', $fecha)->sum('kcal_totales');
            
            $porcentaje = $metaGlobal > 0 ? round(($consumoGlobal / $metaGlobal) * 100) : 0;
            
            $labelsAdherencia[] = $diaNombre;
            $dataAdherencia[] = $porcentaje > 100 ? 100 : $porcentaje; // Tope visual al 100%
        }

        // ==========================================
        // GRÁFICA 2: Top 5 Alimentos Más Consumidos
        // ==========================================
        // Agrupamos en DB para saber qué alimento se registra más veces
        $topAlimentosQuery = ConsumoDiario::selectRaw('alimento_id, count(*) as total_veces')
            ->groupBy('alimento_id')
            ->orderByDesc('total_veces')
            ->limit(5)
            ->with('alimento')
            ->get();

        if ($topAlimentosQuery->isEmpty()) {
            $dataTopAlimentos = ['labels' => ['Sin Registros'], 'data' => [0]];
        } else {
            $dataTopAlimentos = [
                'labels' => $topAlimentosQuery->map(fn($item) => $item->alimento->nombre ?? 'Desconocido')->toArray(),
                'data' => $topAlimentosQuery->map(fn($item) => $item->total_veces)->toArray()
            ];
        }

        // ==========================================
        // GRÁFICA 3: Cobertura por Objetivo (Polar Area)
        // ==========================================
        $dietasQuery = PlanNutricional::selectRaw('tipo_dieta, COUNT(*) as total')
            ->groupBy('tipo_dieta')
            ->pluck('total', 'tipo_dieta')
            ->toArray();
            
        $dataDietasPolar = [
            'labels' => empty($dietasQuery) ? ['Sin Registros'] : array_keys($dietasQuery),
            'data' => empty($dietasQuery) ? [1] : array_values($dietasQuery)
        ];

        // ==========================================
        // GRÁFICA 4: Evolución Promedio de Grasa (Últimos 6 meses)
        // ==========================================
        $evaluacionesGrasa = EvaluacionAntropometrica::whereNotNull('porcentaje_grasa')
            ->where('fecha_evaluacion', '>=', now()->subMonths(6))
            ->orderBy('fecha_evaluacion', 'asc')
            ->get()
            ->groupBy(function($date) {
                return Carbon::parse($date->fecha_evaluacion)->locale('es')->isoFormat('MMM YY');
            });
            
        $grasaPromedioMes = [];
        foreach ($evaluacionesGrasa as $mes => $registros) {
            $grasaPromedioMes[ucfirst($mes)] = round($registros->avg('porcentaje_grasa'), 2);
        }
        
        $dataGrasa = [
            'labels' => empty($grasaPromedioMes) ? ['Sin Registros'] : array_keys($grasaPromedioMes),
            'data' => empty($grasaPromedioMes) ? [0] : array_values($grasaPromedioMes)
        ];

        return view('livewire.estadisticas.estadisticas-gestion-deportiva.nucleo-nutricional',
        compact(
            'totalAtletas', 
            'planesActivos', 
            'totalEvaluaciones',
            'cobertura',
            'labelsAdherencia', 'dataAdherencia',
            'dataTopAlimentos',
            'dataDietasPolar',
            'dataGrasa'
        ));
    }
}
