<?php

namespace App\Livewire\Personas\Trabajador;

use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\User;
use App\Models\Persona;
use App\Models\Prefijo;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;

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
    public $direccion;
    public $foto_perfil;
    public $foto_perfil_nueva;

    // Nuevo campo agregado
    public $cargo;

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

    #[On('editar-trabajador')]
    public function cargarDatos($id)
    {
        // Cargamos la persona con su trabajador y su user (si lo tiene)
        $persona = Persona::with(['user', 'trabajador'])->findOrFail($id);
        
        // Verificación de seguridad correcta
        if (!$persona->trabajador) {
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'El registro seleccionado no pertenece a un trabajador válido.');
            return;
        }

        $this->personaId = $persona->id;
        // Asignamos userId SOLO si tiene un usuario asociado
        $this->userId = $persona->user ? $persona->user->id : null; 
        
        $this->nacionalidad_id = $persona->nacionalidad_id;
        $this->cedula = $persona->cedula;
        $this->nombre = $persona->nombre;
        $this->apellido = $persona->apellido;
        $this->correo = $persona->correo;
        $this->fecha_nacimiento = $persona->fecha_nacimiento->format('Y-m-d');
        $this->genero_id = $persona->genero_id;
        $this->prefijo_id = $persona->prefijo_id;
        $this->telefono = $persona->telefono;
        $this->direccion = $persona->direccion;
        $this->foto_perfil = $persona->foto_perfil;
        
        // Cargamos el cargo
        $this->cargo = $persona->trabajador->cargo;

        $this->collections();

        $this->abierto = true;
    }

    public function actualizar()
    {
        $this->validate([
            'nacionalidad_id' => 'required|exists:nacionalidads,id',
            'cedula' => [
                'required',
                'numeric',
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
            'foto_perfil_nueva' => 'nullable|image|max:2048',
            'cargo' => 'required|string|max:255', // Regla del cargo
        ]);

        $persona = Persona::with('trabajador')->findOrFail($this->personaId);

        // Verificamos únicamente que sea un trabajador
        if (!$persona->trabajador) {
            abort(403, 'La persona seleccionada no es un trabajador.');
        }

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
            'prefijo_id' => $this->prefijo_id,
            'telefono' => $this->telefono,
            'direccion' => $this->direccion,
        ]);

        // Actualización dinámica del cargo (Adiós al cargo 'papa')
        $persona->trabajador->update([
            'cargo' => $this->cargo
        ]);

        $this->abierto = false;

        $this->dispatch('trabajador-actualizado');
        
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Datos del trabajador actualizados correctamente.');
    }

    public function render()
    {
        return view('livewire.personas.trabajador.edit')->layout('layouts.app');
    }
}