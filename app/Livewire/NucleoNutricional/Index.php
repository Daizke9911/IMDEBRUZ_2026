<?php

namespace App\Livewire\NucleoNutricional;

use Livewire\Component;
use App\Models\Entrenador;
use App\Models\Atleta;
use Livewire\Attributes\Computed;
use App\Models\EvaluacionAntropometrica;
use App\Models\PlanNutricional;

class Index extends Component
{
    public $search = '';
    public $entrenador_id = '';
    public $atleta_id = '';

    public $modalMostrarEvaluacion = false;
    public $evaluacion_seleccionada = null;

    public $modalEliminarEvaluacion = false;
    public $evaluacion_a_eliminar_id = null;
    public $modalEliminarPlan = false;
    public $plan_a_eliminar_id = null;

    public function updatedEntrenadorId()
    {
        $this->atleta_id = '';
    }

    public function updatedAtletaId($value)
    {
        if (!empty($value) && empty($this->entrenador_id)) {
            $atleta = Atleta::find($value);
            $entrenador = $atleta->entrenadores()->first();
            
            if ($entrenador) {
                $this->entrenador_id = $entrenador->id;
            }
        }
    }

    #[Computed]
    public function entrenadores()
    {
        return Entrenador::with('persona')
            ->when($this->search, function ($query) {
                $searchTerm = '%' . $this->search . '%';
                
                $query->whereHas('persona', function ($q) use ($searchTerm) {
                    $q->whereRaw("unaccent(nombre) ILIKE unaccent(?)", [$searchTerm])
                      ->orWhereRaw("unaccent(apellido) ILIKE unaccent(?)", [$searchTerm])
                      ->orWhereRaw("unaccent(cedula) ILIKE unaccent(?)", [$searchTerm]);
                });
            })
            ->get();
    }

#[Computed]
    public function atletas()
    {
        return Atleta::with('persona')
            ->when($this->entrenador_id, function ($query) {
                $query->whereHas('entrenadores', function ($q) {
                    $q->where('entrenadors.id', $this->entrenador_id);
                });
            })
            ->when($this->search, function ($query) {
                $searchTerm = '%' . $this->search . '%';
                
                $query->whereHas('persona', function ($q) use ($searchTerm) {
                    $q->whereRaw("unaccent(nombre) ILIKE unaccent(?)", [$searchTerm])
                      ->orWhereRaw("unaccent(apellido) ILIKE unaccent(?)", [$searchTerm])
                      ->orWhereRaw("unaccent(cedula) ILIKE unaccent(?)", [$searchTerm]);
                });
            })
            ->get();
    }

    public function confirmarEliminacionPlan($id)
    {
        $this->plan_a_eliminar_id = $id;
        $this->modalEliminarPlan = true;
    }

    public function eliminarPlan()
    {
        if ($this->plan_a_eliminar_id) {
            $plan = PlanNutricional::find($this->plan_a_eliminar_id);
            if ($plan) {
                $plan->delete();
            }
        }
        
        $this->modalEliminarPlan = false;
        $this->plan_a_eliminar_id = null;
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
            $evaluacion = EvaluacionAntropometrica::find($this->evaluacion_a_eliminar_id);
            if ($evaluacion) {
                $evaluacion->delete();
            }
        }
        
        $this->modalEliminarEvaluacion = false;
        $this->evaluacion_a_eliminar_id = null;
    }

    public $modalEvaluacion = false;
    public $peso_kg;
    public $estatura_cm;
    public $pliegue_tricipital;
    public $pliegue_subescapular;
    public $pliegue_supraespinal;
    public $pliegue_abdominal;
    public $fecha_evaluacion;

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

        $porcentaje_grasa = null;

        if ($this->pliegue_tricipital && $this->pliegue_subescapular && $this->pliegue_supraespinal && $this->pliegue_abdominal) {
            
            $suma_pliegues = $this->pliegue_tricipital + $this->pliegue_subescapular + $this->pliegue_supraespinal + $this->pliegue_abdominal;
            
            $atleta = Atleta::with('persona.genero')->find($this->atleta_id);
            
            $es_masculino = $atleta->persona->genero_id == 2; 

            if ($es_masculino) {
                $porcentaje_grasa = ($suma_pliegues * 0.153) + 5.783;
            } else {
                $porcentaje_grasa = ($suma_pliegues * 0.153) + 8.125;
            }
        }

        EvaluacionAntropometrica::create([
            'atleta_id' => $this->atleta_id,
            'peso_kg' => $this->peso_kg,
            'estatura_cm' => $this->estatura_cm,
            'pliegue_tricipital' => $this->pliegue_tricipital,
            'pliegue_subescapular' => $this->pliegue_subescapular,
            'pliegue_supraespinal' => $this->pliegue_supraespinal,
            'pliegue_abdominal' => $this->pliegue_abdominal,
            'porcentaje_grasa' => $porcentaje_grasa ? round($porcentaje_grasa, 2) : null,
            'fecha_evaluacion' => $this->fecha_evaluacion,
        ]);

        $this->modalEvaluacion = false;
        
    }

    #[Computed]
    public function atletaSeleccionado()
    {
        if (!$this->atleta_id) return null;
        return Atleta::with('persona')->find($this->atleta_id);
    }

    #[Computed]
    public function planActivo()
    {
        if (!$this->atleta_id) return null;
        
        $hoy = date('Y-m-d');

        $planHoy = PlanNutricional::where('atleta_id', $this->atleta_id)
            ->where('fecha_inicio', '<=', $hoy)
            ->where('fecha_fin', '>=', $hoy)
            ->first();
            
        if ($planHoy) {
            return $planHoy;
        }

        $planEnCola = PlanNutricional::where('atleta_id', $this->atleta_id)
            ->where('fecha_inicio', '>', $hoy)
            ->orderBy('fecha_inicio', 'asc')
            ->first();

        return $planEnCola;
    }

    #[Computed]
    public function planesEnCola()
    {
        if (!$this->atleta_id) return collect();

        $planActivo = $this->planActivo;
        $hoy = date('Y-m-d');

        return PlanNutricional::where('atleta_id', $this->atleta_id)
            ->where('fecha_inicio', '>', $hoy)
            ->when($planActivo, function ($query) use ($planActivo) {
                $query->where('id', '!=', $planActivo->id);
            })
            ->orderBy('fecha_inicio', 'asc')
            ->get();
    }

    #[Computed]
    public function historialMedidas()
    {
        if (!$this->atleta_id) return collect();
        
        return EvaluacionAntropometrica::where('atleta_id', $this->atleta_id)
            ->orderBy('fecha_evaluacion', 'desc')
            ->take(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.nucleo-nutricional.index')->layout('layouts.app');
    }
}