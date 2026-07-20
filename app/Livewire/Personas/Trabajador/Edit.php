<?php

namespace App\Livewire\Personas\Trabajador;

use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\User;
use App\Models\Persona;
use App\Models\Prefijo;
use App\Models\Cargo;
use App\Models\Comunidad;
use App\Models\Parroquia;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Edit extends Component
{
    use WithFileUploads, AuthorizesRequests;

    public $abierto = false;

    public $userId;
    public $personaId;

    public $nacionalidad_id;
    public $cedula;
    public $nombre;
    public $apellido;
    public $correo;
    public $fecha_nacimiento;
    public $genero_id;
    public $prefijo_id;
    public $telefono;
    public $comunidad_id;
    public $direccion;
    public $cargo_id;
    public $foto_perfil;
    public $foto_perfil_nueva;

    public $nacionalidad_collection;
    public $genero_collection;
    public $prefijo_collection;

    public $searchComunidad = '';
    public $searchCargo = '';

    public $cargo_collection;
    public $existe_presidente = false;

    

    public function mount()
    {
        $this->collections();
    }

    protected function collections()
    {
        $this->nacionalidad_collection = Nacionalidad::all();
        $this->genero_collection = Genero::all();
        $this->prefijo_collection = Prefijo::all();
        $this->cargo_collection = Cargo::all();
        $this->existe_presidente = \App\Models\Trabajador::where('cargo_id', 1)->exists();
    }

    #[On('comunidad-creada')]
    public function actualizarComunidad($id)
    {
        $this->comunidad_id = $id;
        $this->searchComunidad = ''; 
    }

    #[Computed]
    public function comunidades()
    {
        return Comunidad::with('parroquia')->when($this->searchComunidad, function($query) {
            $query->whereRaw('LOWER(comunidad) LIKE ?', ['%' . strtolower($this->searchComunidad) . '%']);
        })->orderBy('comunidad', 'asc')->get();
    }

    #[On('cargo-creado')]
    public function actualizarCargos($id)
    {
        $this->cargo_collection = Cargo::all(); 
        $this->cargo_id = $id;
        $this->searchCargo = ''; 
    }

    #[Computed]
    public function cargosFiltrados()
    {
        return Cargo::when($this->searchCargo, function($query) {
            $query->whereRaw('LOWER(nombre_cargo) LIKE ?', ['%' . strtolower($this->searchCargo) . '%']);
        })->orderBy('nombre_cargo', 'asc')->get();
    }

    #[On('editar-trabajador')]
    public function cargarDatos($id)
    {
        $persona = Persona::with(['user', 'trabajador', 'telefono'])->findOrFail($id);
        
        if (!$persona->trabajador) {
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'El registro seleccionado no pertenece a un trabajador válido.');
            return;
        }

        $this->authorize('update', $persona->trabajador); //POLICY

        $this->personaId = $persona->id;
        $this->userId = $persona->user ? $persona->user->id : null; 
        
        $this->nacionalidad_id = $persona->nacionalidad_id;
        $this->cedula = $persona->cedula;
        $this->nombre = $persona->nombre;
        $this->apellido = $persona->apellido;
        $this->correo = $persona->correo;
        $this->fecha_nacimiento = $persona->fecha_nacimiento->format('Y-m-d');
        $this->genero_id = $persona->genero_id;
        $this->comunidad_id = $persona->comunidad_id;
        $this->direccion = $persona->direccion;
        $this->foto_perfil = $persona->foto_perfil;
        $this->cargo_id = $persona->trabajador->cargo_id;

        $this->searchComunidad = '';

        $relacionTelefono = $persona->telefono;
        $telefonoPrincipal = $relacionTelefono instanceof \Illuminate\Support\Collection 
            ? $relacionTelefono->first() 
            : $relacionTelefono;

        if ($telefonoPrincipal) {
            $this->prefijo_id = $telefonoPrincipal->prefijo_id;
            $this->telefono = $telefonoPrincipal->numero;
        } else {
            $this->prefijo_id = '';
            $this->telefono = '';
        }

        $this->collections();

        $this->abierto = true;
    }

    public function messages()
    {
        return [
            // Búsqueda de Persona
            'nacionalidad_id.required' => 'Debe seleccionar una nacionalidad (V o E).',
            'nacionalidad_id.exists' => 'La nacionalidad seleccionada no es válida.',
            
            'cedula.required' => 'El número de cédula es obligatorio.',
            'cedula.numeric' => 'La cédula debe contener solo números.',
            'cedula.digits_between' => 'La cédula debe tener entre 6 y 11 dígitos.',
            'cedula.unique' => 'Esta cédula ya se encuentra registrada en el sistema.',
            
            // Datos Personales
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto válido.',
            'nombre.max' => 'El nombre no puede exceder los 100 caracteres.',
            
            'apellido.required' => 'El apellido es obligatorio.',
            'apellido.string' => 'El apellido debe ser un texto válido.',
            'apellido.max' => 'El apellido no puede exceder los 100 caracteres.',
            
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'Debe ingresar un formato de correo válido (ejemplo@correo.com).',
            'correo.unique' => 'Este correo electrónico ya está en uso por otra persona.',
            
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date' => 'La fecha de nacimiento no tiene un formato válido.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento no puede ser el día de hoy o una fecha futura.',
            
            'genero_id.required' => 'Debe seleccionar el género de la persona.',
            'genero_id.exists' => 'El género seleccionado no es válido.',
            
            // Teléfono
            'prefijo_id.exists' => 'El código de operadora seleccionado no es válido.',
            'telefono.numeric' => 'El número de teléfono debe contener solo números.',
            'telefono.digits_between' => 'El número de teléfono debe tener entre 6 y 8 dígitos.',
            
            // Ubicación
            'comunidad_id.exists' => 'La comunidad o sector seleccionado no es válido.',
            'direccion.max' => 'La dirección es demasiado larga. Máximo 150 caracteres.',
            
            // Imagen
            'foto_perfil.image' => 'El archivo seleccionado debe ser una imagen válida (JPG, PNG).',
            'foto_perfil.max' => 'La foto de perfil es muy pesada. El tamaño máximo es 2MB.',
            
            // Laborales
            'cargo_id.required' => 'Debe asignar un cargo o puesto de trabajo.',
            'cargo_id.exists' => 'El cargo seleccionado no es válido en el sistema.',
            
            'crearUsuario.boolean' => 'El valor para crear usuario no es válido.',
        ];
    }

    public function actualizar()
    {
        $this->update();
    }

    protected function update()
    {
        $persona = Persona::with('trabajador')->findOrFail($this->personaId);

        if (!$persona->trabajador) {
            abort(403, 'La persona seleccionada no es un trabajador.');
        }

        $this->authorize('update', $persona->trabajador);

        $this->validate([
            'nacionalidad_id' => 'required|exists:nacionalidades,id',
            'cedula' => ['required','numeric','digits_between:6,11', Rule::unique('personas', 'cedula')->ignore($this->personaId)->withoutTrashed()],
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'correo' => ['required','email', Rule::unique('personas', 'correo')->ignore($this->personaId)->withoutTrashed()],
            'fecha_nacimiento' => 'required|date|before:today',
            'genero_id' => 'required|exists:generos,id',
            'prefijo_id' => 'nullable|exists:prefijos,id',
            'telefono' => 'nullable|numeric|digits_between:6,8',
            
            'comunidad_id' => 'nullable|exists:comunidades,id',
            'direccion' => 'nullable|string|max:150',
            'foto_perfil_nueva' => 'nullable|image|max:2048',
            
            'cargo_id' => [
                'required',
                'exists:cargos,id',
                function ($attribute, $value, $fail) use ($persona) {
                    if ($value == 1 && $this->existe_presidente && $persona->trabajador->cargo_id != 1) {
                        $fail('Ya existe un Presidente/a registrado en el sistema. Solo puede haber uno.');
                    }
                }
            ],
        ]);

        DB::transaction(function () use ($persona) {
            
            if ($this->foto_perfil_nueva) {
                $rutaFoto = $this->foto_perfil_nueva->store('fotos_perfil', 'public');
                $persona->foto_perfil = $rutaFoto;
            }

            $persona->update([
                'nacionalidad_id' => $this->nacionalidad_id,
                'cedula' => $this->cedula,
                'nombre' => $this->nombre,
                'apellido' => $this->apellido,
                'correo' => $this->correo,
                'fecha_nacimiento' => $this->fecha_nacimiento,
                'genero_id' => $this->genero_id,
                'comunidad_id' => $this->comunidad_id,
                'direccion' => $this->direccion,
            ]);

            if (!empty($this->telefono) && !empty($this->prefijo_id)) {
                $persona->telefono()->updateOrCreate(
                    ['persona_id' => $persona->id], 
                    ['prefijo_id' => $this->prefijo_id, 'numero' => $this->telefono]
                );
            } elseif (empty($this->telefono) && empty($this->prefijo_id)) {
                $persona->telefono()->delete();
            }

            $persona->trabajador->update([
                'cargo_id' => $this->cargo_id
            ]);
        });

        $this->abierto = false;
        $this->dispatch('trabajador-actualizado');
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Datos del trabajador actualizados correctamente.');
    }

    public function render()
    {
        return view('livewire.personas.trabajador.edit')->layout('layouts.app');
    }
}