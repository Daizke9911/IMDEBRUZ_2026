<?php

namespace App\Livewire\PlanFisico;

use App\Models\PlanFisico;
use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;

class Show extends Component
{
    public int $planId;

    public function mount(int $id): void
    {
        $this->planId = $id;
    }

    public function generarReportePDF()
    {
        $plan = PlanFisico::with(['atleta.persona', 'entrenador.persona', 'pruebas.resultados'])
            ->findOrFail($this->planId);

        // Calcular Estadísticas
        $totalPruebas = $plan->pruebas->count();
        $pruebasCompletadas = 0;

        foreach ($plan->pruebas as $prueba) {
            if ($prueba->resultados->count() > 0) {
                $pruebasCompletadas++;
            }
        }

        $progreso = $totalPruebas > 0 ? round(($pruebasCompletadas / $totalPruebas) * 100) : 0;
        $pruebasPendientes = $totalPruebas - $pruebasCompletadas;

        $data = [
            'plan' => $plan,
            'totalPruebas' => $totalPruebas,
            'pruebasCompletadas' => $pruebasCompletadas,
            'pruebasPendientes' => $pruebasPendientes,
            'progreso' => $progreso,
            'fecha_impresion' => date('d/m/Y h:i A'),
        ];

        $pdf = Pdf::loadView('pdf.planFisicoPDFIndividual', $data);
        $pdf->setPaper('A4', 'portrait');

        $nombreArchivo = 'Plan_Fisico_' . str_replace(' ', '_', $plan->nombre_plan) . '_' . date('Ymd') . '.pdf';

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $nombreArchivo);
    }

    public function render()
    {
        $plan = PlanFisico::with(['atleta.persona', 'entrenador.persona', 'pruebas.resultados'])
            ->findOrFail($this->planId);

        // Calcular Estadísticas
        $totalPruebas = $plan->pruebas->count();
        $pruebasCompletadas = 0;

        foreach ($plan->pruebas as $prueba) {
            // Como revertimos la db a 1 atleta por plan, podemos simplemente ver si hay resultados
            if ($prueba->resultados->count() > 0) {
                $pruebasCompletadas++;
            }
        }

        $progreso = $totalPruebas > 0 ? round(($pruebasCompletadas / $totalPruebas) * 100) : 0;
        $pruebasPendientes = $totalPruebas - $pruebasCompletadas;

        return view('livewire.plan-fisico.show', compact('plan', 'totalPruebas', 'pruebasCompletadas', 'pruebasPendientes', 'progreso'))
            ->layout('layouts.app');
    }
}
