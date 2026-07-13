<?php

namespace App\Livewire\NucleoNutricional;

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Services\NucleoNutricional\NucleoNutricionalService;
use App\Models\EvaluacionAntropometrica;
use Barryvdh\DomPDF\Facade\Pdf;

class Index extends Component
{
    // Búsqueda y Filtros
    public $search = '';
    public $searchEntrenador = '';
    public $searchAtleta = '';
    public $entrenador_id = '';
    public $atleta_id = '';

    // Modales de Evaluación
    public $modalMostrarEvaluacion = false;
    public $evaluacion_seleccionada = null;
    
    public $modalEliminarEvaluacion = false;
    public $evaluacion_a_eliminar_id = null;
    
    // Modal de Planes (Limpio y unificado)
    public $modalEliminarPlan = false;
    public $plan_a_eliminar_id = null;

    // Formulario de Nueva Evaluación
    public $modalEvaluacion = false;
    public $peso_kg;
    public $estatura_cm;
    public $pliegue_tricipital;
    public $pliegue_subescapular;
    public $pliegue_supraespinal;
    public $pliegue_abdominal;
    public $fecha_evaluacion;

    /**
     * Resetea el atleta cuando se cambia el entrenador.
     */
    public function updatedEntrenadorId()
    {
        $this->atleta_id = '';
    }

    /**
     * Autocompleta el entrenador si se selecciona un atleta directamente.
     */
    public function updatedAtletaId($value)
    {
        if (!empty($value) && empty($this->entrenador_id)) {
            $atleta = $this->atletaSeleccionado;
            $entrenador = $atleta->entrenadores()->first();
            
            if ($entrenador) {
                $this->entrenador_id = $entrenador->id;
            }
        }
    }

    #[Computed]
    public function entrenadores()
    {
        return app(NucleoNutricionalService::class)->getEntrenadores(
            $this->searchEntrenador ?: $this->search
        );
    }

    #[Computed]
    public function atletas()
    {
        return app(NucleoNutricionalService::class)->getAtletas(
            $this->searchAtleta ?: $this->search,
            $this->entrenador_id ?: null
        );
    }

    #[Computed]
    public function atletaSeleccionado()
    {
        if (!$this->atleta_id) return null;
        $dashboard = app(NucleoNutricionalService::class)->getDashboardAtleta($this->atleta_id);
        return $dashboard ? $dashboard['atleta'] : null;
    }

    #[Computed]
    public function planActivo()
    {
        if (!$this->atleta_id) return null;
        return app(NucleoNutricionalService::class)->getPlanActivo($this->atleta_id);
    }

    #[Computed]
    public function planesEnCola()
    {
        if (!$this->atleta_id) return collect();
        $planActivo = $this->planActivo;
        return app(NucleoNutricionalService::class)->getPlanesEnCola(
            $this->atleta_id, 
            $planActivo ? $planActivo->id : null
        );
    }

    #[Computed]
    public function historialMedidas()
    {
        if (!$this->atleta_id) return collect();
        return app(NucleoNutricionalService::class)->getHistorialMedidas($this->atleta_id);
    }

    #[Computed]
    public function cumplimientoSemanal()
    {
        if (!$this->atleta_id) return [];
        return app(NucleoNutricionalService::class)->getCumplimientoSemanal($this->atleta_id);
    }

    public function confirmarEliminacionPlan($id)
    {
        $this->plan_a_eliminar_id = $id;
        $this->modalEliminarPlan = true;
    }

    public function eliminarPlan()
    {
        if ($this->plan_a_eliminar_id) {
            $plan = \App\Models\PlanNutricional::find($this->plan_a_eliminar_id);
            
            if ($plan) {
                $plan->delete();
                session()->flash('message', 'Plan nutricional descartado exitosamente.');
            }

            $this->modalEliminarPlan = false;
            $this->plan_a_eliminar_id = null;
        }
    }

    public function verEvaluacion($id)
    {
        $this->evaluacion_seleccionada = EvaluacionAntropometrica::find($id);
        
        if ($this->evaluacion_seleccionada) {
            $this->modalMostrarEvaluacion = true;
        }
    }

    public function confirmarEliminacionEvaluacion($id)
    {
        $this->evaluacion_a_eliminar_id = $id;
        $this->modalEliminarEvaluacion = true;
    }

    public function eliminarEvaluacion()
    {
        if ($this->evaluacion_a_eliminar_id) {
            app(NucleoNutricionalService::class)->eliminarEvaluacion($this->evaluacion_a_eliminar_id);
        }
        
        $this->modalEliminarEvaluacion = false;
        $this->evaluacion_a_eliminar_id = null;
    }

    public function abrirModalEvaluacion()
    {
        $this->reset([
            'peso_kg', 'estatura_cm', 'pliegue_tricipital',
            'pliegue_subescapular', 'pliegue_supraespinal', 'pliegue_abdominal'
        ]);
        $this->fecha_evaluacion = date('Y-m-d');
        $this->resetValidation();
        $this->modalEvaluacion = true;
    }

    public function guardarEvaluacion()
    {
        $this->validate([
            'atleta_id' => 'required|exists:atletas,id',
            'peso_kg' => 'required|numeric|min:20|max:250',
            'estatura_cm' => 'required|numeric|min:100|max:250',
            'fecha_evaluacion' => 'required|date',
            'pliegue_tricipital' => 'nullable|numeric|min:1|max:100',
            'pliegue_subescapular' => 'nullable|numeric|min:1|max:100',
            'pliegue_supraespinal' => 'nullable|numeric|min:1|max:100',
            'pliegue_abdominal' => 'nullable|numeric|min:1|max:100',
        ]);

        app(NucleoNutricionalService::class)->guardarEvaluacion([
            'atleta_id' => $this->atleta_id,
            'peso_kg' => $this->peso_kg,
            'estatura_cm' => $this->estatura_cm,
            'pliegue_tricipital' => $this->pliegue_tricipital,
            'pliegue_subescapular' => $this->pliegue_subescapular,
            'pliegue_supraespinal' => $this->pliegue_supraespinal,
            'pliegue_abdominal' => $this->pliegue_abdominal,
            'fecha_evaluacion' => $this->fecha_evaluacion,
        ]);

        $this->modalEvaluacion = false;
    }

    public function generarReporte()
    {
        if (!$this->atleta_id) return;

        $dashboard = app(NucleoNutricionalService::class)->getDashboardAtleta($this->atleta_id);
        
        if (!$dashboard) return;

        $data = [
            'atleta' => $dashboard['atleta'],
            'plan' => $dashboard['plan_activo'],
            'evaluacion' => collect($dashboard['historial_medidas'])->first(),
            'adherencia' => $dashboard['cumplimiento_semanal'],
            'fecha_impresion' => date('d/m/Y h:i A'),
        ];

        $pdf = Pdf::loadView('pdf.reporteNutricionalIndividual', $data);
        $pdf->setPaper('A4', 'portrait');

        $nombreArchivo = 'Reporte_Nutricional_' . str_replace(' ', '_', $dashboard['atleta']->persona->nombre_comun ?? 'Atleta') . '_' . date('Ymd') . '.pdf';

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $nombreArchivo);
    }

    public function render()
    {
        return view('livewire.nucleo-nutricional.index')->layout('layouts.app');
    }
}