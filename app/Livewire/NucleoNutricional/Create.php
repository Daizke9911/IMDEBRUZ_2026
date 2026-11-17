<?php

namespace App\Livewire\NucleoNutricional;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Attributes\On;
use App\Services\NucleoNutricional\NucleoNutricionalService;

class Create extends Component
{
    #[Url]
    public $clone = null;

    public $titulo_plan;
    public $atleta_id = '';
    public $entrenador_id = '';
    public $tipo_dieta = 'Mantenimiento';
    public $calorias_diarias;
    public $fecha_inicio;
    public $fecha_fin;
    public $observaciones;

    public $modalNuevoAtleta = false;
    public $nuevo_atleta_nombre;
    public $nuevo_atleta_apellido;
    public $nuevo_atleta_cedula;

    public $searchEntrenador = '';
    public $searchAtleta = '';

    public function mount()
    {
        $this->fecha_inicio = date('Y-m-d');

        if ($this->clone) {
            $planOriginal = app(NucleoNutricionalService::class)->getPlanById($this->clone);
            
            if ($planOriginal) {
                $this->titulo_plan = $planOriginal->titulo_plan . ' (Copia)';
                $this->tipo_dieta = $planOriginal->tipo_dieta;
                $this->calorias_diarias = $planOriginal->calorias_objetivo; 
            }
        }
    }

    #[Computed]
    public function atletas()
    {
        return app(NucleoNutricionalService::class)->getAtletas($this->searchAtleta);
    }

    #[Computed]
    public function entrenadores()
    {
        return app(NucleoNutricionalService::class)->getEntrenadores($this->searchEntrenador);
    }

    public function abrirModalNuevoAtleta()
    {
        $this->reset(['nuevo_atleta_nombre', 'nuevo_atleta_apellido', 'nuevo_atleta_cedula']);
        $this->resetValidation();
        $this->modalNuevoAtleta = true;
    }

    public function guardarNuevoAtleta()
    {
        $this->validate([
            'nuevo_atleta_nombre' => 'required|string|max:255',
            'nuevo_atleta_apellido' => 'required|string|max:255',
            'nuevo_atleta_cedula' => 'required|numeric|digits_between:6,10|unique:personas,cedula',
        ]);

        $atleta = app(NucleoNutricionalService::class)->crearAtletaRapido([
            'nombre' => $this->nuevo_atleta_nombre,
            'apellido' => $this->nuevo_atleta_apellido,
            'cedula' => $this->nuevo_atleta_cedula,
        ]);

        $this->atleta_id = $atleta->id;
        unset($this->atletas);
        $this->modalNuevoAtleta = false;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Atleta registrado y seleccionado exitosamente.');
    }

    #[On('atleta-creado')]
    public function onAtletaCreado($id)
    {
        unset($this->atletas);
        $this->atleta_id = $id;
    }

    #[On('entrenador-creado')]
    public function onEntrenadorCreado($id)
    {
        unset($this->entrenadores);
        $this->entrenador_id = $id;
    }

    public function guardar()
    {
        $validatedData = $this->validate([
            'titulo_plan' => 'required|string|max:255',
            'atleta_id' => 'required|exists:atletas,id',
            'entrenador_id' => 'required|exists:entrenadores,id',
            'tipo_dieta' => 'required|string',
            'calorias_diarias' => 'required|integer|min:1001',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'observaciones' => 'nullable|string',
        ]);

        try {
            app(NucleoNutricionalService::class)->crearPlanNutricional($validatedData);
            
            $this->redirectRoute('nucleo-nutricional.index', navigate: true);
            
        } catch (\Exception $e) {
            $this->addError('fecha_inicio', $e->getMessage());
            $this->addError('fecha_fin', 'Intente colocar fechas que no se superpongan con la cola actual.');
        }
    }

    public function render()
    {
        return view('livewire.nucleo-nutricional.create')->layout('layouts.app');
    }
}