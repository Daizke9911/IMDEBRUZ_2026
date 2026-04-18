<?php

namespace App\Livewire\Personas\Entrenador;

use App\Models\Entrenador;
use App\Models\Persona;
use App\Models\Role;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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

    public function regenerarAcceso($personaId)
    {
        $persona = Persona::findOrFail($personaId);
        $user = User::withTrashed()->where('persona_id', $personaId)->first();

        $rolEntrenador = Role::where('sigla_rol', 'ent')->first();

        if (!$user) {
            User::create([
                'persona_id' => $persona->id,
                'role_id' => $rolEntrenador->id,
                'password' => Hash::make($persona->cedula),
                'primera_sesion' => false,
                'cambiar_contrasena' => false,
                'perfil_completo' => false
            ]);
        } elseif ($user->trashed()) {
            $user->restore();
            $user->update([
                'created_at' => now(),
                'password' => Hash::make($persona->cedula)
            ]);
        }

        session()->flash('status', 'Acceso regenerado exitosamente. La contraseña temporal es la cédula del entrenador.');
    }

    public function render()
    {
        $entrenadores = Persona::with(['prefijo', 'nacionalidad', 'genero', 'entrenador.disciplina', 'user.rol'
            ])->has('entrenador')->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nombre', 'like', '%' . $this->search . '%')
                      ->orWhere('apellido', 'like', '%' . $this->search . '%')
                      ->orWhere('cedula', 'like', '%' . $this->search . '%')
                      ->orWhereHas('entrenador.disciplina', function ($disciplinaQuery) {
                          $disciplinaQuery->where('nombre_disciplina', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->paginate(10);
        
        return view('livewire.personas.entrenador.index', [
            'entrenadores' => $entrenadores
        ])->layout('layouts.app');
    }
}
