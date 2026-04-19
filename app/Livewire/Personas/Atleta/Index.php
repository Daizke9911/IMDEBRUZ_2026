<?php

namespace App\Livewire\Personas\Atleta;

use App\Models\Atleta;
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
    public $atletaAEliminar = null;
    public $nombreAtletaAEliminar = null;
    public $search = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    #[On('atleta-actualizado')]
    public function recargarTabla()
    {
        // :)
    }

    public function confirmarEliminacion($id)
    {
        $this->atletaAEliminar = $id;
        $user = User::findOrFail($id);
        $persona = $user->persona;
        $this->nombreAtletaAEliminar = $persona->nombre . ' ' . $persona->apellido;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        if ($this->atletaAEliminar == Auth::id()) {
            $this->modalEliminar = false;
            session()->flash('status', 'Por seguridad, no puedes eliminar tu propia cuenta mientras tienes sesión iniciada.');
            return;
        }

        $user = User::findOrFail($this->atletaAEliminar);
        
        $personaId = $user->persona_id;

        $user->delete();
        
        Persona::findOrFail($personaId)->delete();
        /* Atleta::findOrFail($personaId)->delete(); */

        $this->modalEliminar = false;
        $this->atletaAEliminar = null;
        $this->nombreAtletaAEliminar = null;

        session()->flash('status', 'Atleta eliminado del sistema correctamente.');
    }

    protected function aunteticacion()
    {
        Auth::user()->hasRole('administrador');
    }
    
    public function render()
    {
        $atletas = User::with(['persona.prefijo', 'persona.nacionalidad', 'persona.genero', 'persona.atleta', 'rol'])
            ->whereHas('rol', function ($query) {
                $query->where('sigla_rol', 'atl');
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
        
        return view('livewire.personas.atleta.index', [
            'atletas' => $atletas
        ])->layout('layouts.app');
    }
}
