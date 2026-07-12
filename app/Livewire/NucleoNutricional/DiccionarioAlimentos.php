<?php

namespace App\Livewire\NucleoNutricional;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use App\Services\NucleoNutricional\DiccionarioAlimentosService;

class DiccionarioAlimentos extends Component
{
    use WithPagination;

    public $search = '';

    // --- PROPIEDADES MODAL: GRUPO ---
    public $modalGrupo = false;
    public $edit_grupo_id = null;
    public $grupo_nombre;
    public $grupo_kcal_promedio;
    public $grupo_proteinas_promedio;
    public $grupo_carbohidratos_promedio;
    public $grupo_grasas_promedio;
    public $grupo_fibra_promedio;
    public $alimento_fibra_reales;

    // --- PROPIEDADES MODAL: ALIMENTO ---
    public $modalAlimento = false;
    public $edit_alimento_id = null;
    public $alimento_grupo_id = '';
    public $alimento_nombre;
    public $alimento_porcion_sugerida;
    public $alimento_unidad_medida = 'g';
    public $alimento_descripcion_casa;
    public $alimento_kcal_reales;
    public $alimento_proteinas_reales;
    public $alimento_carbohidratos_reales;
    public $alimento_grasas_reales;

    // --- PROPIEDADES ELIMINACIÓN ---
    public $modalEliminarGrupo = false;
    public $delete_grupo_id = null;
    public $modalEliminarAlimento = false;
    public $delete_alimento_id = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    #[Computed]
    public function gruposSelect()
    {
        return app(DiccionarioAlimentosService::class)->getGruposList();
    }

    #[Computed]
    public function catalogo()
    {
        return app(DiccionarioAlimentosService::class)->getCatalogo($this->search);
    }

    // ==========================================
    // MÉTODOS PARA GRUPOS
    // ==========================================

    public function abrirModalGrupo()
    {
        $this->reset([
            'edit_grupo_id', 'grupo_nombre', 'grupo_kcal_promedio', 
            'grupo_proteinas_promedio', 'grupo_carbohidratos_promedio', 'grupo_grasas_promedio', 'grupo_fibra_promedio'
        ]);
        $this->resetValidation();
        $this->modalGrupo = true;
    }

    public function editarGrupo($id)
    {
        $this->resetValidation();
        $grupo = app(DiccionarioAlimentosService::class)->getGrupoById($id);
        
        if ($grupo) {
            $this->edit_grupo_id = $grupo->id;
            $this->grupo_nombre = $grupo->nombre;
            $this->grupo_kcal_promedio = $grupo->kcal_promedio;
            $this->grupo_proteinas_promedio = $grupo->proteinas_promedio;
            $this->grupo_carbohidratos_promedio = $grupo->carbohidratos_p;
            $this->grupo_grasas_promedio = $grupo->grasas_promedio;
            $this->grupo_fibra_promedio = $grupo->fibra_promedio;
            
            $this->modalGrupo = true;
        }
    }

    public function guardarGrupo()
    {
        $this->validate([
            'grupo_nombre' => 'required|string|max:255|unique:grupos_alimentos,nombre,' . $this->edit_grupo_id,
            'grupo_kcal_promedio' => 'nullable|numeric|min:0',
            'grupo_proteinas_promedio' => 'nullable|numeric|min:0',
            'grupo_carbohidratos_promedio' => 'nullable|numeric|min:0',
            'grupo_grasas_promedio' => 'nullable|numeric|min:0',
        ]);

        app(DiccionarioAlimentosService::class)->guardarGrupo([
            'nombre' => $this->grupo_nombre,
            'kcal_promedio' => $this->grupo_kcal_promedio,
            'proteinas_promedio' => $this->grupo_proteinas_promedio,
            'carbohidratos_p' => $this->grupo_carbohidratos_promedio,
            'grasas_promedio' => $this->grupo_grasas_promedio,
        ], $this->edit_grupo_id);

        $this->modalGrupo = false;
    }

    public function confirmarEliminacionGrupo($id)
    {
        $this->delete_grupo_id = $id;
        $this->modalEliminarGrupo = true;
    }

    public function eliminarGrupo()
    {
        if ($this->delete_grupo_id) {
            app(DiccionarioAlimentosService::class)->eliminarGrupo($this->delete_grupo_id);
        }
        $this->modalEliminarGrupo = false;
        $this->delete_grupo_id = null;
    }

    // ==========================================
    // MÉTODOS PARA ALIMENTOS
    // ==========================================

    public function abrirModalAlimento()
    {
        $this->reset([
            'edit_alimento_id', 'alimento_grupo_id', 'alimento_nombre', 'alimento_porcion_sugerida',
            'alimento_descripcion_casa', 'alimento_kcal_reales', 'alimento_proteinas_reales',
            'alimento_carbohidratos_reales', 'alimento_grasas_reales'
        ]);
        $this->alimento_unidad_medida = 'g';
        $this->resetValidation();
        $this->modalAlimento = true;
    }

    public function editarAlimento($id)
    {
        $this->resetValidation();
        $alimento = app(DiccionarioAlimentosService::class)->getAlimentoById($id);

        if ($alimento) {
            $this->edit_alimento_id = $alimento->id;
            $this->alimento_grupo_id = $alimento->grupo_id;
            $this->alimento_nombre = $alimento->nombre;
            $this->alimento_porcion_sugerida = $alimento->porcion_sugerida;
            $this->alimento_unidad_medida = $alimento->unidad_medida;
            $this->alimento_descripcion_casa = $alimento->descripcion_casa;
            $this->alimento_kcal_reales = $alimento->kcal_reales;
            $this->alimento_proteinas_reales = $alimento->proteinas_reales;
            $this->alimento_carbohidratos_reales = $alimento->carbohidratos_r;
            $this->alimento_grasas_reales = $alimento->grasas_reales;
            
            $this->modalAlimento = true;
        }
    }

    public function guardarAlimento()
    {
        $this->validate([
            'alimento_grupo_id' => 'required|exists:grupos_alimentos,id',
            'alimento_nombre' => 'required|string|max:255',
            'alimento_porcion_sugerida' => 'required|numeric|min:0.1',
            'alimento_unidad_medida' => 'required|string|max:50',
            'alimento_descripcion_casa' => 'nullable|string|max:255',
            'alimento_kcal_reales' => 'required|numeric|min:0',
            'alimento_proteinas_reales' => 'required|numeric|min:0',
            'alimento_carbohidratos_reales' => 'required|numeric|min:0',
            'alimento_grasas_reales' => 'required|numeric|min:0',
            'alimento_fibra_reales' => 'required|numeric|min:0'
        ]);

        app(DiccionarioAlimentosService::class)->guardarAlimento([
            'grupo_id' => $this->alimento_grupo_id,
            'nombre' => $this->alimento_nombre,
            'porcion_sugerida' => $this->alimento_porcion_sugerida,
            'unidad_medida' => $this->alimento_unidad_medida,
            'descripcion_casa' => $this->alimento_descripcion_casa,
            'kcal_reales' => $this->alimento_kcal_reales,
            'proteinas_reales' => $this->alimento_proteinas_reales,
            'carbohidratos_r' => $this->alimento_carbohidratos_reales,
            'grasas_reales' => $this->alimento_grasas_reales,
            'fibra_reales' => $this->alimento_fibra_reales
        ], $this->edit_alimento_id);

        $this->modalAlimento = false;
    }

    public function confirmarEliminacionAlimento($id)
    {
        $this->delete_alimento_id = $id;
        $this->modalEliminarAlimento = true;
    }

    public function eliminarAlimento()
    {
        if ($this->delete_alimento_id) {
            app(DiccionarioAlimentosService::class)->eliminarAlimento($this->delete_alimento_id);
        }
        $this->modalEliminarAlimento = false;
        $this->delete_alimento_id = null;
    }

    public function render()
    {
        return view('livewire.nucleo-nutricional.diccionario-alimentos')->layout('layouts.app');
    }
}