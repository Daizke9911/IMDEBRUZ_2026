<?php

namespace App\Livewire\Personas\Entrenador;

use App\Models\Disciplina;
use App\Models\Entrenador;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\Persona;
use App\Models\Prefijo;
use App\Models\Role;
use App\Models\User;

class Create extends Component
{
    use WithFileUploads;

    public $nacionalidad_id;
    public $cedula;
    public $nombre;
    public $apellido;
    public $disciplina_id;

    public $nacionalidad_collection;
    public $genero_collection;
    public $prefijo_collection;
    public $disciplina_collection;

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

    public function rules()
    {
        return [
            'nacionalidad_id' => 'required|exists:nacionalidads,id',
            'cedula' => [
                'required',
                'numeric',
                'digits_between:6,11',
                Rule::unique('personas', 'cedula')->withoutTrashed()
            ],
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'disciplina_id' => 'required|exists:disciplinas,id'
        ];
    }

    public function guardar()
    {
        $this->store();
    }

    protected function store()
    {
        $this->validate();

        $persona = Persona::create([
            'nacionalidad_id' => $this->nacionalidad_id,
            'cedula' => $this->cedula,
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
        ]);

        $rolEntrenador = Role::where('sigla_rol', 'ent')->first();

        User::create([
            'persona_id' => $persona->id,
            'role_id' => $rolEntrenador->id,
            'password' => Hash::make($this->cedula),
            'primera_sesion' => false,
            'cambiar_contrasena' => false,
            'perfil_completado' => false
        ]);

        Entrenador::create([
            'persona_id' => $persona->id,
            'disciplina_id' => $this->disciplina_id
        ]);

        session()->flash('status', 'Entrenador registrado con éxito. Su contraseña temporal es su número de cédula.');
        $this->redirectRoute('personas.entrenadores.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.personas.entrenador.create')->layout('layouts.app');
    }
}
