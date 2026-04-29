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

class Edit extends Component
{
    use WithFileUploads;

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

    // Variables Modal Comunidad
    public $modalComunidad = false;
    public $mostrarFormParroquia = false;
    public $parroquias_collection = [];
    public $nueva_parroquia_nombre = '';
    public $nueva_parroquia_descripcion = '';
    public $nueva_parroquia_id = '';
    public $nueva_comunidad_nombre = '';
    public $nueva_comunidad_descripcion = '';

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

    #[Computed]
    public function comunidades()
    {
        return Comunidad::with('parroquia')->when($this->searchComunidad, function($query) {
            $query->whereRaw('LOWER(comunidad) LIKE ?', ['%' . strtolower($this->searchComunidad) . '%']);
        })->orderBy('comunidad', 'asc')->get();
    }

    public function abrirModalComunidad()
    {
        $this->parroquias_collection = Parroquia::orderBy('parroquia', 'asc')->get();
        $this->reset(['nueva_parroquia_nombre', 'nueva_parroquia_descripcion', 'nueva_parroquia_id', 'nueva_comunidad_nombre', 'nueva_comunidad_descripcion', 'mostrarFormParroquia']);
        $this->resetErrorBag();
        $this->modalComunidad = true;
    }

    public function guardarParroquiaRapida()
    {
        $this->validate([
            'nueva_parroquia_nombre' => 'required|string|max:100|unique:parroquias,parroquia',
            'nueva_parroquia_descripcion' => 'nullable|string|max:255',
        ]);

        $parroquia = Parroquia::create(['parroquia' => $this->nueva_parroquia_nombre, 'descripcion' => $this->nueva_parroquia_descripcion]);

        $this->parroquias_collection = Parroquia::orderBy('parroquia', 'asc')->get();
        $this->nueva_parroquia_id = $parroquia->id;
        $this->mostrarFormParroquia = false;
        $this->reset(['nueva_parroquia_nombre', 'nueva_parroquia_descripcion']);
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Parroquia creada y seleccionada.');
    }

    public function guardarComunidadRapida()
    {
        $this->validate([
            'nueva_parroquia_id' => 'required|exists:parroquias,id',
            'nueva_comunidad_nombre' => 'required|string|max:100|unique:comunidads,comunidad',
            'nueva_comunidad_descripcion' => 'nullable|string|max:255',
        ]);

        $comunidad = Comunidad::create(['parroquia_id' => $this->nueva_parroquia_id, 'comunidad' => $this->nueva_comunidad_nombre, 'descripcion' => $this->nueva_comunidad_descripcion]);

        $this->comunidad_id = $comunidad->id;
        $this->searchComunidad = ''; 
        $this->modalComunidad = false;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Comunidad registrada exitosamente.');
    }

    #[On('editar-trabajador')]
    public function cargarDatos($id)
    {
        $persona = Persona::with(['user', 'trabajador', 'telefono'])->findOrFail($id);
        
        if (!$persona->trabajador) {
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'El registro seleccionado no pertenece a un trabajador válido.');
            return;
        }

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

    public function actualizar()
    {
        $persona = Persona::with('trabajador')->findOrFail($this->personaId);

        if (!$persona->trabajador) {
            abort(403, 'La persona seleccionada no es un trabajador.');
        }

        $this->validate([
            'nacionalidad_id' => 'required|exists:nacionalidads,id',
            'cedula' => ['required','numeric','digits_between:6,11', Rule::unique('personas', 'cedula')->ignore($this->personaId)->withoutTrashed()],
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'correo' => ['required','email', Rule::unique('personas', 'correo')->ignore($this->personaId)->withoutTrashed()],
            'fecha_nacimiento' => 'required|date|before:today',
            'genero_id' => 'required|exists:generos,id',
            'prefijo_id' => 'nullable|exists:prefijos,id',
            'telefono' => 'nullable|string|digits_between:6,8',
            
            'comunidad_id' => 'nullable|exists:comunidads,id',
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
                $rutaFoto = $this->foto_perfil_nueva->store('perfiles/trabajadores', 'public');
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