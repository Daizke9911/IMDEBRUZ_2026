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

    #[On('administrador-actualizado')]
    public function recargarTabla()
    {
        // :)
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
                $query->where('nombre_rol', 'admin');
            })
            ->paginate(10);

        return view('livewire.personas.usuario.index', [
            'administradores' => $administradores
        ])->layout('layouts.app');
    }
}
