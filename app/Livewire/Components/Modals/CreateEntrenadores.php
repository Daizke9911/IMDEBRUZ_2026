<?php

namespace App\Livewire\Components\Modals;

use App\Models\Entrenador;
use App\Models\Persona;
use App\Models\Nacionalidad;
use App\Models\Disciplina;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;

class CreateEntrenadores extends Component
{
    public $abierto = false;
    
    public $nacionalidad_id = '1';
    public $cedula = '';
    public $nombre = '';
    public $apellido = '';
    public $disciplina_id = '';
    
    public $searchDisciplina = '';
    public $nacionalidad_collection = [];
    
    public $persona_encontrada = false; // Nuevo: indica si la cédula existe

    public function mount()
    {
        $this->nacionalidad_collection = Nacionalidad::all();
    }

    #[On('abrir-modal-entrenador')]
    public function abrir()
    {
        $this->reset(['nacionalidad_id', 'cedula', 'nombre', 'apellido', 'disciplina_id', 'searchDisciplina', 'persona_encontrada']);
        $this->resetErrorBag();
        $this->abierto = true;
    }

    // Escucha al modal de Disciplinas
    #[On('disciplina-creada')]
    public function actualizarDisciplina($id)
    {
        $this->searchDisciplina = ''; 
        $this->disciplina_id = $id;
    }

    #[Computed]
    public function disciplinasFiltradas()
    {
        return Disciplina::when($this->searchDisciplina, function($query) {
            $query->whereRaw('LOWER(nombre_disciplina) LIKE ?', ['%' . strtolower($this->searchDisciplina) . '%']);
        })->orderBy('nombre_disciplina', 'asc')->get();
    }

    // Método que se ejecuta cada vez que cambia la cédula
    public function updatedCedula()
    {
        if (strlen($this->cedula) >= 6) {
            $this->buscarPersona();
        } else {
            $this->persona_encontrada = false;
            $this->nombre = '';
            $this->apellido = '';
        }
    }

    public function buscarPersona()
    {
        $persona = Persona::where('cedula', $this->cedula)->first();
        if ($persona) {
            $this->nombre = $persona->nombre;
            $this->apellido = $persona->apellido;
            $this->nacionalidad_id = $persona->nacionalidad_id ?? '';
            $this->persona_encontrada = true;
            
            // Opcional: Verificar si ya es entrenador
            $yaEsEntrenador = Entrenador::where('persona_id', $persona->id)->exists();
            if ($yaEsEntrenador) {
                $this->dispatch('mostrar-alerta', tipo: 'warning', mensaje: 'Esta persona ya está registrada como entrenador. Si continúa, se creará un duplicado (no recomendado).');
            }
        } else {
            $this->persona_encontrada = false;
            $this->nombre = '';
            $this->apellido = '';
            // No limpiamos nacionalidad para que el usuario pueda seleccionarla
        }
    }

    public function guardar()
    {
        // Validación de campos
        $this->validate([
            'nacionalidad_id' => 'required|exists:nacionalidads,id|required_with:cedula',
            'cedula' => 'required|numeric|digits_between:6,11|required_with:nacionalidad_id',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'disciplina_id' => 'required|exists:disciplinas,id',
        ], [
            'cedula.unique' => 'Esta cédula ya está registrada. Si la persona existe, búsquela desde el módulo principal de Entrenadores.',
            'disciplina_id.required' => 'Debe asignarle una disciplina al entrenador.',
            'cedula.required_with' => 'Si ingresas la cédula, debes seleccionar la nacionalidad.',
            'nacionalidad_id.required_with' => 'Si seleccionas nacionalidad, debes ingresar la cédula.'
        ]);

        // Validar unicidad de cédula en la tabla personas
        $existePersona = Persona::where('cedula', $this->cedula)->exists();
        if ($existePersona) {
            $this->addError('cedula', 'Ya existe una persona con esta cédula.');
            return;
        }

        DB::transaction(function () {
            $persona = Persona::create([
                'nacionalidad_id' => $this->nacionalidad_id,
                'cedula' => $this->cedula,
                'nombre' => $this->nombre,
                'apellido' => $this->apellido,
            ]);

            $entrenador = Entrenador::create([
                'persona_id' => $persona->id,
                'disciplina_id' => $this->disciplina_id,
            ]);

            $this->dispatch('entrenador-creado', id: $entrenador->id);
        });

        $this->abierto = false;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Entrenador registrado exitosamente.');
    }

    public function render()
    {
        return view('livewire.components.modals.create-entrenadores');
    }
}