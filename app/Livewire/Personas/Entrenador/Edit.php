<?php

namespace App\Livewire\Personas\Entrenador;

use Illuminate\Support\Facades\Storage;
use App\Models\Disciplina;
use App\Models\Entrenador;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\User;
use App\Models\Persona;
use App\Models\Prefijo;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Hash;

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
    public $disciplina_id;
    public $foto_perfil;
    public $foto_perfil_nueva;
    public $perfil_completo;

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

    #[On('editar-entrenador')]
    public function cargarDatos($id)
    {
        $persona = Persona::with(['user', 'entrenador'])->findOrFail($id);
        
        $this->personaId = $persona->id;
        
        $this->userId = $persona->user ? $persona->user->id : null; 
        
        $this->nacionalidad_id = $persona->nacionalidad_id;
        $this->cedula = $persona->cedula;
        $this->nombre = $persona->nombre;
        $this->apellido = $persona->apellido;
        $this->disciplina_id = $persona->entrenador->disciplina_id;
        $this->perfil_completo = $persona->user->perfil_completo ?? null;

        if ($persona->user && $persona->user->perfil_completo) {
            
            $this->correo = $persona->correo;
            
            $this->fecha_nacimiento = $persona->fecha_nacimiento 
                ? $persona->fecha_nacimiento->format('Y-m-d') 
                : null;
                
            $this->genero_id = $persona->genero_id;
            $this->prefijo_id = $persona->prefijo_id;
            $this->telefono = $persona->telefono;
            $this->direccion = $persona->direccion;
            $this->foto_perfil = $persona->foto_perfil;
            
        } else {
            $this->reset([
                'correo', 
                'fecha_nacimiento', 
                'genero_id', 
                'prefijo_id', 
                'telefono', 
                'direccion', 
                'foto_perfil'
            ]);
        }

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
            'correo' => 'nullable|email|unique:personas,correo,' . $this->personaId,
            'fecha_nacimiento' => 'nullable|date|before:today',
            'genero_id' => 'nullable|exists:generos,id',
            'prefijo_id' => 'nullable|exists:prefijos,id',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'foto_perfil_nueva' => 'nullable|image|max:2048',
        ]);

        $persona = Persona::with('user')->findOrFail($this->personaId);

        if (! $persona->entrenador()->exists() || ! $persona->user->hasRole('entrenador')) {
            abort(403, 'La persona seleccionada no es un entrenador.');
        }

        if ($this->foto_perfil_nueva) {
            if ($persona->foto_perfil) {
                Storage::disk('public')->delete($persona->foto_perfil);
            }
            $rutaFoto = $this->foto_perfil_nueva->store('perfiles/entrenadores', 'public');
            $persona->foto_perfil = $rutaFoto;
        }
        
        $cedulaCambiada = $persona->cedula !== $this->cedula;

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

        $persona->entrenador->update([
            'disciplina_id' => $this->disciplina_id
        ]);

        if ($cedulaCambiada && $persona->user && ! $persona->user->perfil_completo) {
            $persona->user->update([
                'password' => Hash::make($this->cedula)
            ]);
        }

        $this->abierto = false;

        $this->dispatch('entrenador-actualizado');
        
        session()->flash('status', 'Entrenador actualizado correctamente.');
    }

    public function render()
    {
        return view('livewire.personas.entrenador.edit')->layout('layouts.app');
    }
}
