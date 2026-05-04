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
    
    public $nacionalidad_id = '';
    public $cedula = '';
    public $nombre = '';
    public $apellido = '';
    public $disciplina_id = '';
    
    public $searchDisciplina = '';
    public $nacionalidad_collection = [];

    public function mount()
    {
        $this->nacionalidad_collection = Nacionalidad::all();
    }

    #[On('abrir-modal-entrenador')]
    public function abrir()
    {
        $this->reset(['nacionalidad_id', 'cedula', 'nombre', 'apellido', 'disciplina_id', 'searchDisciplina']);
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

    public function guardar()
    {
        $this->validate([
            'nacionalidad_id' => 'required|exists:nacionalidads,id',
            'cedula' => 'required|numeric|digits_between:6,11|unique:personas,cedula',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'disciplina_id' => 'required|exists:disciplinas,id',
        ], [
            'cedula.unique' => 'Esta cédula ya está registrada. Si la persona existe, búsquela desde el módulo principal de Entrenadores.',
            'disciplina_id.required' => 'Debe asignarle una disciplina al entrenador.'
        ]);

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

            // Despacha evento al componente padre (Atletas) con el nuevo ID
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
