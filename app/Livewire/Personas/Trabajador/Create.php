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
use Illuminate\Support\Facades\DB;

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
    public $direccion;
    public $foto_perfil;

    public $prefijo_id;
    public $telefono;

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
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'correo' => [
                'required',
                'email',
                Rule::unique('personas', 'correo')->ignore($this->personaId)->withoutTrashed()
            ],
            'fecha_nacimiento' => 'required|date|before:today',
            'genero_id' => 'required|exists:generos,id',
            
            'prefijo_id' => 'nullable|exists:prefijos,id',
            'telefono' => 'nullable|numeric|digits_between:6,8',
            
            'direccion' => 'nullable|string|max:150',
            'foto_perfil' => 'nullable|image|max:2048',
            
            'cargo' => 'required|string|max:50',
            'crearUsuario' => 'boolean',
        ];
    }

    public function updatedCedula($value)
    {
        if (empty($value)) {
            $this->resetPersonaData();
            return;
        }

        $persona = Persona::with(['trabajador', 'telefono'])->where('cedula', $value)->first();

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
            $this->direccion = $persona->direccion;

            $telefonos = $persona->telefono;
            if ($telefonos->isNotEmpty()) {
                $this->prefijo_id = $telefonos->first()->prefijo_id;
                $this->telefono = $telefonos->first()->numero;
            }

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
            'fecha_nacimiento', 'genero_id', 'direccion',
            'prefijo_id', 'telefono'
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

        DB::transaction(function () {
            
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
                'direccion' => $this->direccion,
            ];

            if ($rutaFoto) {
                $datosPersona['foto_perfil'] = $rutaFoto;
            }

            if ($this->personaExiste) {
                $persona = Persona::findOrFail($this->personaId);
                $persona->update($datosPersona);
                
                $persona->telefono()->delete();
            } else {
                $persona = Persona::create($datosPersona);
            }

            if (!empty($this->telefono) && !empty($this->prefijo_id)) {
                $persona->telefono()->create([
                    'prefijo_id' => $this->prefijo_id, 
                    'numero' => $this->telefono
                ]);
            }

            if ($this->crearUsuario) {
                $user = $persona->user; 

                if (!$user) {
                    $user = User::create([
                        'persona_id' => $persona->id,
                        'password' => Hash::make($this->cedula),
                        'primera_sesion' => false,
                        'cambiar_contrasena' => false
                    ]);
                }
                
                if (!$user->hasRole('administrador')) {
                    $user->assignRole('administrador');
                }
            }
     
            Trabajador::create([
                'persona_id' => $persona->id,
                'cargo' => $this->cargo
            ]);

        });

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