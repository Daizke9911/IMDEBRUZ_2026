<?php

namespace App\Livewire\Personas\Usuario;

use App\Models\Persona;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class Index extends Component
{
    use WithPagination;

    public $modalEliminar = false;
    public $adminAEliminar = null;
    public $nombreAdminAEliminar = null;
    public $search = '';

    #[On('administrador-actualizado')]
    public function recargarTabla()
    {
        // :)
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmarEliminacion($id)
    {
        $this->adminAEliminar = $id;
        $user = User::findOrFail($id);
        $persona = $user->persona;
        $this->nombreAdminAEliminar = $persona->nombre . ' ' . $persona->apellido;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        if ($this->adminAEliminar == Auth::id()) {
            $this->modalEliminar = false;
            session()->flash('status', 'Por seguridad, no puedes eliminar tu propia cuenta mientras tienes sesión iniciada.');
            return;
        }

        $user = User::findOrFail($this->adminAEliminar);
        
        $personaId = $user->persona_id;

        $user->delete();
        
        Persona::findOrFail($personaId)->delete();

        $this->modalEliminar = false;
        $this->adminAEliminar = null;
        $this->nombreAdminAEliminar = null;

        session()->flash('status', 'Administrador eliminado del sistema correctamente.');
    }

    public function render()
    {
        $administradores = User::with(['persona.prefijo', 'persona.nacionalidad', 'persona.genero', 'rol'])
            ->whereHas('rol', function ($query) {
                $query->where('sigla_rol', 'admin');
            })
            ->when($this->search, function ($query) {
                $query->whereHas('persona', function ($subQuery) {
                    $subQuery->where('nombre', 'like', '%' . $this->search . '%')
                        ->orWhere('apellido', 'like', '%' . $this->search . '%')
                        ->orWhere('cedula', 'like', '%' . $this->search . '%')
                        ->orWhere('correo', 'like', '%' . $this->search . '%');
                });
            })
            ->paginate(10);

        return view('livewire.personas.usuario.index', [
            'administradores' => $administradores
        ])->layout('layouts.app');
    }
}
