<?php

namespace App\Livewire\Personas\Usuario;

use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\User;
use App\Models\Persona;
use App\Models\Prefijo;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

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

    #[On('editar-administrador')]
    public function cargarDatos($id)
    {
        $persona = Persona::with('user')->findOrFail($id);
        
        $this->personaId = $persona->id;
        $this->userId = $persona->user->id;
        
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

        $this->collections();

        $this->abierto = true;
    }

    public function actualizar()
    {
        $this->validate([
            'nacionalidad_id' => 'required|exists:nacionalidads,id',
            'cedula' => 'required|numeric|unique:personas,cedula,' . $this->personaId,
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'correo' => 'required|email|unique:personas,correo,' . $this->personaId,
            'fecha_nacimiento' => 'required|date|before:today',
            'genero_id' => 'required|exists:generos,id',
            'prefijo_id' => 'nullable|exists:prefijos,id',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'foto_perfil_nueva' => 'nullable|image|max:2048',
        ]);

        $persona = Persona::with('administrador')->findOrFail($this->personaId);

        if (! $persona->user || ! $persona->administrador) {
            abort(403, 'La persona seleccionada no es un administrador.');
        }

        if ($this->foto_perfil_nueva) {
            $rutaFoto = $this->foto_perfil_nueva->store('perfiles/administradores', 'public');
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

        $persona->administrador->update([
            'cargo' => 'papa'
        ]);

        $this->abierto = false;

        $this->dispatch('administrador-actualizado');
        
        session()->flash('status', 'Administrador actualizado correctamente.');
    }

    public function render()
    {
        return view('livewire.personas.usuario.edit')->layout('layouts.app');
    }
}
