<?php

namespace App\Livewire\Personas\Entrenador;

use App\Models\Entrenador;
use App\Models\Persona;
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
        
        $persona = Persona::findOrFail($id);
        
        $this->nombreEntrenadorAEliminar = $persona->nombre . ' ' . $persona->apellido;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        $persona = Persona::with(['user', 'entrenador'])->findOrFail($this->entrenadorAEliminar);

        if ($persona->user && $persona->user->id === Auth::id()) {
            $this->modalEliminar = false;
            session()->flash('status', 'Por seguridad, no puedes eliminar tu propia cuenta mientras tienes sesión iniciada.');
            return;
        }

        if ($persona->user) {
            $persona->user->delete();
        }

        if ($persona->entrenador) {
            $persona->entrenador->delete();
        }

        $persona->delete();

        $this->modalEliminar = false;
        $this->entrenadorAEliminar = null;
        $this->nombreEntrenadorAEliminar = null;

        session()->flash('status', 'Entrenador y todos sus accesos han sido eliminados correctamente.');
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
        $entrenadores = Persona::with(['prefijo', 'nacionalidad', 'genero', 'entrenador.disciplina', 'user'
            ])->has('entrenador')->when($this->search, function ($query) {
                $termino = strtolower($this->search);

                $query->where(function ($q) use ($termino) {
                    $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%'])
                      ->orWhereRaw('LOWER(apellido) LIKE ?', ['%' . $termino . '%'])
                      ->orWhere('cedula', 'like', '%' . $this->search . '%')
                      ->orWhereHas('entrenador.disciplina', function ($disciplinaQuery) use ($termino) {
                          $disciplinaQuery->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%']);
                      });
                });
            })
            ->paginate(10);
        
        return view('livewire.personas.entrenador.index', [
            'entrenadores' => $entrenadores
        ])->layout('layouts.app');
    }
}
