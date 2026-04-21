<?php

namespace App\Livewire\Personas\Trabajador;

use App\Models\Trabajador;
use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\Persona;
use App\Models\Prefijo;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;
use Livewire\Component;
use Illuminate\Validation\Rule;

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

    public $cargo;
    public $crearUsuario = false;

    public $personaExiste = false;
    public $personaId = null;
    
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
                Rule::unique('personas', 'cedula')->ignore($this->personaId)->withoutTrashed()
            ],
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'correo' => [
                'required',
                'email',
                Rule::unique('personas', 'correo')->ignore($this->personaId)->withoutTrashed()
            ],
            'fecha_nacimiento' => 'required|date|before:today',
            'genero_id' => 'required|exists:generos,id',
            'prefijo_id' => 'nullable|exists:prefijos,id',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'foto_perfil' => 'nullable|image|max:2048',
            
            'cargo' => 'required|string|max:255',
            'crearUsuario' => 'boolean',
        ];
    }

    public function updatedCedula($value)
    {
        if (empty($value)) {
            $this->resetPersonaData();
            return;
        }

        $persona = Persona::with('trabajador')->where('cedula', $value)->first();

        if ($persona) {
            
            if ($persona->trabajador) {
                $this->resetPersonaData();
                $this->addError('cedula', 'Esta persona ya se encuentra registrada como Trabajador activo en el sistema.');
                return;
            }

            $this->personaExiste = true;
            $this->personaId = $persona->id;
            
            $this->nacionalidad_id = $persona->nacionalidad_id;
            $this->nombre = $persona->nombre;
            $this->apellido = $persona->apellido;
            $this->correo = $persona->correo;
            $this->fecha_nacimiento = $persona->fecha_nacimiento->format('Y-m-d');
            $this->genero_id = $persona->genero_id;
            $this->prefijo_id = $persona->prefijo_id;
            $this->telefono = $persona->telefono;
            $this->direccion = $persona->direccion;

            $this->dispatch('mostrar-alerta', tipo: 'info', mensaje: 'Persona encontrada en el sistema. Datos autocompletados.');
        } else {
            $this->resetPersonaData();
        }
    }

    protected function resetPersonaData()
    {
        $this->personaExiste = false;
        $this->personaId = null;
        $this->reset([
            'nacionalidad_id', 'nombre', 'apellido', 'correo', 
            'fecha_nacimiento', 'genero_id', 'prefijo_id', 
            'telefono', 'direccion'
        ]);
        $this->resetErrorBag('cedula');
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
            $rutaFoto = $this->foto_perfil->store('perfiles/trabajadores', 'public');
        }

        $datosPersona = [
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
        ];

        if ($rutaFoto) {
            $datosPersona['foto_perfil'] = $rutaFoto;
        }

        if ($this->personaExiste) {
            $persona = Persona::find($this->personaId);
            $persona->update($datosPersona);
        } else {
            $persona = Persona::create($datosPersona);
        }

        if($this->crearUsuario){
            if (!$persona->user) {
                User::create([
                    'persona_id' => $persona->id,
                    'password' => Hash::make($this->cedula),
                    'primera_sesion' => false,
                    'cambiar_contrasena' => false
                ]);
            }
            
            if (!$persona->user->hasRole('administrador')) {
                $persona->user->assignRole('administrador');
            }
            
        }
 
        Trabajador::create([
            'persona_id' => $persona->id,
            'cargo' => $this->cargo
        ]);

        $mensaje = $this->crearUsuario 
            ? 'Trabajador registrado. Se le ha creado acceso al sistema (Clave: Cédula).' 
            : 'Trabajador registrado exitosamente (Sin acceso al sistema).';

        session()->flash('status', $mensaje);
        $this->redirectRoute('personas.trabajadores.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.personas.trabajador.create')->layout('layouts.app');
    }
}