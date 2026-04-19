<?php

namespace App\Livewire\Personas\Atleta;

use App\Models\Atleta;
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
    public $correo;
    public $fecha_nacimiento;
    public $genero_id;
    public $prefijo_id;
    public $telefono;
    public $direccion;
    public $foto_perfil;

    public $nacionalidad_collection;
    public $genero_collection;
    public $prefijo_collection;

        public function mount()
    {
        $this->collections();
    }

    protected function collections()
    {
        $this->nacionalidad_collection = Nacionalidad::all();
        $this->genero_collection = Genero::all();
        $this->prefijo_collection = Prefijo::all();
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
            'correo' => [
                'required',
                'email',
                Rule::unique('personas', 'correo')->withoutTrashed()
            ],
            'fecha_nacimiento' => 'required|date|before:today',
            'genero_id' => 'required|exists:generos,id',
            'prefijo_id' => 'nullable|exists:prefijos,id',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'foto_perfil' => 'nullable|image|max:2048'
        ];
    }

    public function guardar()
    {
        $this->store();
    }

    protected function store()
    {
        $this->validate();

        $rutaFoto = null;
        if ($this->foto_perfil) {
            // Se guarda en storage/app/public/fotos_perfil y devuelve la ruta
            $rutaFoto = $this->foto_perfil->store('fotos_perfil', 'public');
        }

        $persona = Persona::create([
            'nacionalidad_id' => $this->nacionalidad_id,
            'cedula' => $this->cedula,
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'correo' => $this->correo,
            'fecha_nacimiento' => $this->fecha_nacimiento,
            'genero_id' => $this->genero_id,
            'prefijo_id' => $this->prefijo_id,
            'telefono' => $this->telefono,
            'direccion' => $this->direccion,
            'foto_perfil' => $rutaFoto
        ]);

        $rolAtleta = Role::where('sigla_rol', 'atl')->first();

        User::create([
            'persona_id' => $persona->id,
            'role_id' => $rolAtleta->id,
            'password' => Hash::make($this->cedula),
            'primera_sesion' => false,
            'cambiar_contrasena' => false
        ]);

/*         Atleta::create([
            'persona_id' => $persona->id,
        ]); */

        $persona->user->assignRole('atleta');

        session()->flash('status', 'Atleta registrado con éxito. Su contraseña temporal es su número de cédula.');
        $this->redirectRoute('personas.atletas.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.personas.atleta.create')->layout('layouts.app');
    }
}
