<?php

namespace App\Livewire\Personas\Entrenador;

use App\Models\Entrenador;
use App\Models\Persona;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
        use WithPagination;

    public $modalEliminar = false;
    public $entrenadorAEliminar = null;
    public $nombreEntrenadorAEliminar = null;
    public $search = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    #[On('entrenador-actualizado')]
    public function recargarTabla()
    {
        // :)
    }

        public function confirmarEliminacion($id)
    {
        $this->entrenadorAEliminar = $id;
        $user = User::findOrFail($id);
        $persona = $user->persona;
        $this->nombreEntrenadorAEliminar = $persona->nombre . ' ' . $persona->apellido;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        if ($this->entrenadorAEliminar == Auth::id()) {
            $this->modalEliminar = false;
            session()->flash('status', 'Por seguridad, no puedes eliminar tu propia cuenta mientras tienes sesión iniciada.');
            return;
        }

        $user = User::findOrFail($this->entrenadorAEliminar);
        
        $personaId = $user->persona_id;

        $user->delete();
        
        Persona::findOrFail($personaId)->delete();
        /* Entrenador::findOrFail($personaId)->delete(); */

        $this->modalEliminar = false;
        $this->entrenadorAEliminar = null;
        $this->nombreEntrenadorAEliminar = null;

        session()->flash('status', 'Entrenador eliminado del sistema correctamente.');
    }


    
    public function render()
    {
        $entrenadores = User::with(['persona.prefijo', 'persona.nacionalidad', 'persona.genero', 'persona.entrenador', 'rol'])
            ->whereHas('rol', function ($query) {
                $query->where('sigla_rol', 'ent');
            })
            ->when($this->search, function ($query) {
                $query->whereHas('persona', function ($personaQuery) {
                    $personaQuery->where('nombre', 'like', '%' . $this->search . '%')
                        ->orWhere('apellido', 'like', '%' . $this->search . '%')
                        ->orWhere('cedula', 'like', '%' . $this->search . '%')
                        ->orWhere('correo', 'like', '%' . $this->search . '%');
                });
            })
            ->paginate(10);
        
        return view('livewire.personas.entrenador.index', [
            'entrenadores' => $entrenadores
        ])->layout('layouts.app');
    }
}
