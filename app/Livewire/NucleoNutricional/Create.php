<?php

namespace App\Livewire\NucleoNutricional;

use Livewire\Component;
use App\Models\Entrenador;
use App\Models\Atleta;
use App\Models\Persona;
use App\Models\PlanNutricional;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;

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

    public function mount($atleta = null)
    {
        $this->fecha_inicio = date('Y-m-d');

        if ($this->clone) {
            $planOriginal = PlanNutricional::find($this->clone);
            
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
        return Atleta::with('persona')
            ->when($this->searchAtleta, function ($query) {
                $searchTerm = '%' . $this->searchAtleta . '%';
                $query->whereHas('persona', function ($q) use ($searchTerm) {
                    $q->whereRaw("unaccent(nombre) ILIKE unaccent(?)", [$searchTerm])
                      ->orWhereRaw("unaccent(apellido) ILIKE unaccent(?)", [$searchTerm])
                      ->orWhereRaw("unaccent(cedula) ILIKE unaccent(?)", [$searchTerm]);
                });
            })
            ->get();
    }

    #[Computed]
    public function entrenadores()
    {
        return Entrenador::with('persona')
            ->when($this->searchEntrenador, function ($query) {
                $searchTerm = '%' . $this->searchEntrenador . '%';
                $query->whereHas('persona', function ($q) use ($searchTerm) {
                    $q->whereRaw("unaccent(nombre) ILIKE unaccent(?)", [$searchTerm])
                      ->orWhereRaw("unaccent(apellido) ILIKE unaccent(?)", [$searchTerm])
                      ->orWhereRaw("unaccent(cedula) ILIKE unaccent(?)", [$searchTerm]);
                });
            })
            ->get();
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

        DB::transaction(function () {
            $persona = Persona::create([
                'nombre' => $this->nuevo_atleta_nombre,
                'apellido' => $this->nuevo_atleta_apellido,
                'cedula' => $this->nuevo_atleta_cedula,
            ]);

            $atleta = Atleta::create([
                'persona_id' => $persona->id,
            ]);

            $this->atleta_id = $atleta->id;
        });

        $this->modalNuevoAtleta = false;
    }

    public function guardar()
    {
        $this->validate([
            'titulo_plan' => 'required|string|max:255',
            'atleta_id' => 'required|exists:atletas,id',
            'entrenador_id' => 'required|exists:entrenadors,id',
            'tipo_dieta' => 'required|string',
            'calorias_diarias' => 'required|integer|min:1001',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'observaciones' => 'nullable|string',
        ]);

        $existeChoque = PlanNutricional::where('atleta_id', $this->atleta_id)
            ->where('fecha_inicio', '<=', $this->fecha_fin)
            ->where('fecha_fin', '>=', $this->fecha_inicio)
            ->exists();

        if ($existeChoque) {
            $this->addError('fecha_inicio', 'Ya existe un plan programado para este atleta que choca con este rango de fechas.');
            $this->addError('fecha_fin', 'Intente colocar fechas que no se superpongan con la cola actual.');
            return;
        }

        // Cálculo matemático de macronutrientes 
        // 1g Proteína = 4 kcal | 1g Grasa = 9 kcal | 1g Carbohidrato = 4 kcal
        $kcal_proteinas = $this->calorias_diarias * 0.25;
        $kcal_grasas = $this->calorias_diarias * 0.25;
        $kcal_carbohidratos = $this->calorias_diarias * 0.50;

        PlanNutricional::create([
            'titulo_plan' => $this->titulo_plan,
            'atleta_id' => $this->atleta_id,
            'entrenador_id' => $this->entrenador_id,
            'tipo_dieta' => $this->tipo_dieta,
            'calorias_objetivo' => $this->calorias_diarias,
            'proteinas_g' => round($kcal_proteinas / 4),
            'grasas_g' => round($kcal_grasas / 9),
            'carbohidratos_g' => round($kcal_carbohidratos / 4),
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'observaciones' => $this->observaciones,
            'activo' => true,
        ]);

        // Redirigimos usando navegación tipo SPA de Livewire
        $this->redirectRoute('nucleo-nutricional.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.nucleo-nutricional.create')->layout('layouts.app');
    }
}