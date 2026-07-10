<?php

namespace App\Livewire\NucleoNutricional;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\GrupoAlimento;
use App\Models\Alimento;
use Livewire\Attributes\Computed;

class DiccionarioAlimentos extends Component
{
    use WithPagination;

    public $search = '';

    // --- PROPIEDADES MODAL: GRUPO ---
    public $modalGrupo = false;
    public $grupo_nombre;
    public $grupo_kcal_promedio;
    public $grupo_proteinas_promedio;
    public $grupo_carbohidratos_promedio;
    public $grupo_grasas_promedio;

    // --- PROPIEDADES MODAL: ALIMENTO ---
    public $modalAlimento = false;
    public $alimento_grupo_id = '';
    public $alimento_nombre;
    public $alimento_porcion_sugerida;
    public $alimento_unidad_medida = 'g'; // Valor por defecto
    public $alimento_descripcion_casa;
    public $alimento_kcal_reales;
    public $alimento_proteinas_reales;
    public $alimento_carbohidratos_reales;
    public $alimento_grasas_reales;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    /**
     * Lista de grupos para el <select> del modal de alimentos
     */
    #[Computed]
    public function gruposSelect()
    {
        return GrupoAlimento::orderBy('nombre')->get();
    }

    /**
     * El motor del catálogo: Trae los grupos con sus alimentos, 
     * filtrando inteligentemente por la búsqueda.
     */
    #[Computed]
    public function catalogo()
    {
        return GrupoAlimento::with(['alimentos' => function ($query) {
                if ($this->search) {
                    $searchTerm = '%' . $this->search . '%';
                    $query->whereRaw("unaccent(nombre) ILIKE unaccent(?)", [$searchTerm]);
                }
                $query->orderBy('nombre');
            }])
            ->when($this->search, function ($query) {
                $searchTerm = '%' . $this->search . '%';
                $query->whereRaw("unaccent(nombre) ILIKE unaccent(?)", [$searchTerm])
                      ->orWhereHas('alimentos', function ($q) use ($searchTerm) {
                          $q->whereRaw("unaccent(nombre) ILIKE unaccent(?)", [$searchTerm]);
                      });
            })
            ->orderBy('nombre')
            ->paginate(10)->onEachSide(-2);
    }

    // --- MÉTODOS PARA GRUPOS ---

    public function abrirModalGrupo()
    {
        $this->reset([
            'grupo_nombre', 'grupo_kcal_promedio', 'grupo_proteinas_promedio', 
            'grupo_carbohidratos_promedio', 'grupo_grasas_promedio'
        ]);
        $this->resetValidation();
        $this->modalGrupo = true;
    }

    public function guardarGrupo()
    {
        $this->validate([
            'grupo_nombre' => 'required|string|max:255|unique:grupos_alimentos,nombre',
            'grupo_kcal_promedio' => 'nullable|numeric|min:0',
            'grupo_proteinas_promedio' => 'nullable|numeric|min:0',
            'grupo_carbohidratos_promedio' => 'nullable|numeric|min:0',
            'grupo_grasas_promedio' => 'nullable|numeric|min:0',
        ]);

        GrupoAlimento::create([
            'nombre' => $this->grupo_nombre,
            'kcal_promedio' => $this->grupo_kcal_promedio,
            'proteinas_promedio' => $this->grupo_proteinas_promedio,
            'carbohidratos_p' => $this->grupo_carbohidratos_promedio,
            'grasas_promedio' => $this->grupo_grasas_promedio,
        ]);

        $this->modalGrupo = false;
    }

    // --- MÉTODOS PARA ALIMENTOS ---

    public function abrirModalAlimento()
    {
        $this->reset([
            'alimento_grupo_id', 'alimento_nombre', 'alimento_porcion_sugerida',
            'alimento_descripcion_casa', 'alimento_kcal_reales', 'alimento_proteinas_reales',
            'alimento_carbohidratos_reales', 'alimento_grasas_reales'
        ]);
        $this->alimento_unidad_medida = 'g'; // Restaurar por defecto
        $this->resetValidation();
        $this->modalAlimento = true;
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
        ]);

        Alimento::create([
            'grupo_id' => $this->alimento_grupo_id,
            'nombre' => $this->alimento_nombre,
            'porcion_sugerida' => $this->alimento_porcion_sugerida,
            'unidad_medida' => $this->alimento_unidad_medida,
            'descripcion_casa' => $this->alimento_descripcion_casa,
            'kcal_reales' => $this->alimento_kcal_reales,
            'proteinas_reales' => $this->alimento_proteinas_reales,
            'carbohidratos_r' => $this->alimento_carbohidratos_reales,
            'grasas_reales' => $this->alimento_grasas_reales,
        ]);

        $this->modalAlimento = false;
    }

    public function render()
    {
        return view('livewire.nucleo-nutricional.diccionario-alimentos')->layout('layouts.app');
    }
}