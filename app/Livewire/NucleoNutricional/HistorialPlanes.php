<?php

namespace App\Livewire\NucleoNutricional;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;
use App\Services\NucleoNutricional\NucleoNutricionalService;

class HistorialPlanes extends Component
{
    public $modalHistorial = false;
    public $atleta_id = null;

    public $modalHistorialPlanDetalle = false;
    public $plan_seleccionado_detalle = null;
    public $consumos_durante_plan = [];
    public $evaluaciones_durante_plan = [];

    #[On('abrir-historial-planes')]
    public function cargarHistorial($id)
    {
        $this->atleta_id = $id;
        $this->modalHistorial = true;
    }

    #[Computed]
    public function planesPasados()
    {
        if (!$this->atleta_id) return collect();

        return app(NucleoNutricionalService::class)->getPlanesPasados($this->atleta_id);
    }

    public function verDetallesHistorialPlan($planId)
    {
        // 1. Encontrar el plan histórico con sus relaciones
        $this->plan_seleccionado_detalle = \App\Models\PlanNutricional::with(['atleta.persona', 'entrenador.persona'])->find($planId);
        
        if ($this->plan_seleccionado_detalle) {
            $fechaInicio = $this->plan_seleccionado_detalle->fecha_inicio;
            $fechaFin = $this->plan_seleccionado_detalle->fecha_fin;
            $atletaId = $this->plan_seleccionado_detalle->atleta_id;

            // 2. Extraer los consumos diarios del atleta registrados únicamente en el rango del plan
            $this->consumos_durante_plan = \App\Models\ConsumoDiario::where('atleta_id', $atletaId)
                ->whereBetween('fecha_consumo', [$fechaInicio, $fechaFin])
                ->orderBy('fecha_consumo', 'desc')
                ->get();

            // 3. Extraer las evaluaciones antropométricas ocurridas en el rango del plan
            $this->evaluaciones_durante_plan = \App\Models\EvaluacionAntropometrica::where('atleta_id', $atletaId)
                ->whereBetween('fecha_evaluacion', [$fechaInicio, $fechaFin])
                ->orderBy('fecha_evaluacion', 'desc')
                ->get();

            // 4. Desplegar el modal secundario de auditoría
            $this->modalHistorialPlanDetalle = true;
        }
    }

    public function render()
    {
        return view('livewire.nucleo-nutricional.historial-planes');
    }
}