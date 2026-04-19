<?php

namespace App\Livewire\Personas\Usuario;

use App\Models\Persona;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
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
        $persona = Persona::findOrFail($id);
        $user = $persona->user;
        $this->adminAEliminar = $user->id;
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
        
        $persona = Persona::findOrFail($personaId);
        if ($persona->administrador) {
            $persona->administrador->delete();
        }
        $persona->delete();

        $this->modalEliminar = false;
        $this->adminAEliminar = null;
        $this->nombreAdminAEliminar = null;

        session()->flash('status', 'Administrador eliminado del sistema correctamente.');
    }
        
    public function regenerarAcceso($personaId)
    {
        $persona = Persona::findOrFail($personaId);
        $user = User::withTrashed()->where('persona_id', $personaId)->first();

        if (!$user) {
            User::create([
                'persona_id' => $persona->id,
                'password' => Hash::make($persona->cedula),
                'primera_sesion' => false,
                'cambiar_contrasena' => false,
                'perfil_completo' => true
            ]);
        } elseif ($user->trashed()) {
            $user->restore();
            $user->update([
                'created_at' => now(),
                'password' => Hash::make($persona->cedula)
            ]);
        }

        session()->flash('status', 'Acceso regenerado exitosamente. La contraseña temporal es la cédula del administrador.');
    }

    public function render()
    {
        $administradores = Persona::with(['prefijo', 'nacionalidad', 'genero', 'user', 'administrador'])
            ->has('administrador')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nombre', 'like', '%' . $this->search . '%')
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
