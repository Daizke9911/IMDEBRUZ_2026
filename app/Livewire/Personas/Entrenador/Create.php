<?php

namespace App\Livewire\Personas\Entrenador;

use App\Models\Disciplina;
use App\Models\Entrenador;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\Persona;
use App\Models\Prefijo;
use App\Models\User;

class Create extends Component
{
    use WithFileUploads;

    // Datos del Formulario
    public $nacionalidad_id;
    public $cedula;
    public $nombre;
    public $apellido;
    public $disciplina_id;

    // Colecciones para los Selects
    public $nacionalidad_collection;
    public $genero_collection;
    public $prefijo_collection;
    public $disciplina_collection;

    // Banderas de control
    public $personaExiste = false;
    public $personaId = null;

    public function mount()
    {
        $this->collections();
    }

    protected function collections()
    {
        $this->nacionalidad_collection = Nacionalidad::all();
        $this->genero_collection = Genero::all();
        $this->prefijo_collection = Prefijo::all();
        $this->disciplina_collection = Disciplina::all();
    }

    public function updatedCedula($value)
    {
        if (empty($value)) {
            $this->resetPersonaData();
            return;
        }

        $persona = Persona::where('cedula', $value)->first();

        if ($persona) {
            $this->personaExiste = true;
            $this->personaId = $persona->id;
            
            $this->nombre = $persona->nombre;
            $this->apellido = $persona->apellido;
            $this->nacionalidad_id = $persona->nacionalidad_id;

            $this->dispatch('mostrar-alerta', tipo: 'info', mensaje: 'Persona encontrada. Autocompletando datos.');
        } else {
            $this->resetPersonaData();
        }
    }

    protected function resetPersonaData()
    {
        $this->personaExiste = false;
        $this->personaId = null;
        $this->reset(['nombre', 'apellido', 'nacionalidad_id']);
    }

    public function rules()
    {
        $reglas = [
            'nacionalidad_id' => 'required|exists:nacionalidads,id',
            'cedula' => ['required', 'numeric', 'digits_between:6,11'],
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'disciplina_id' => 'required|exists:disciplinas,id'
        ];

        if (!$this->personaExiste) {
            $reglas['cedula'][] = Rule::unique('personas', 'cedula')->withoutTrashed();
        }

        return $reglas;
    }

    public function guardar()
    {
        $this->store();
    }

    protected function store()
    {
        $this->validate();

        if ($this->personaExiste && Entrenador::where('persona_id', $this->personaId)->exists()) {
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'Esta persona ya está registrada como entrenador.');
            return;
        }

        DB::transaction(function () {
            
            if ($this->personaExiste) {
                $persona = Persona::findOrFail($this->personaId);
            } else {
                $persona = Persona::create([
                    'nacionalidad_id' => $this->nacionalidad_id,
                    'cedula' => $this->cedula,
                    'nombre' => $this->nombre,
                    'apellido' => $this->apellido,
                ]);
            }

            $user = $persona->user()->first();

            if (!$user) {
                $user = User::create([
                    'persona_id' => $persona->id,
                    'password' => Hash::make($this->cedula),
                    'primera_sesion' => false,
                    'cambiar_contrasena' => false,
                    'perfil_completado' => false
                ]);
            }

            if (!$user->hasRole('entrenador')) {
                $user->assignRole('entrenador');
            }

            Entrenador::create([
                'persona_id' => $persona->id,
                'disciplina_id' => $this->disciplina_id
            ]);
        });

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Entrenador registrado con éxito. Su contraseña temporal es su número de cédula.');
        $this->redirectRoute('personas.entrenadores.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.personas.entrenador.create')->layout('layouts.app');
    }
}