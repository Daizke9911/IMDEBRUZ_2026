<?php

namespace App\Livewire\Personas\Trabajador;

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
    public $trabajadorAEliminar = null;
    public $nombreTrabajadorAEliminar = null;
    public $search = '';

    #[On('entrenador-actualizado')]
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

        $this->trabajadorAEliminar = $persona->id;
        $this->nombreTrabajadorAEliminar = $persona->nombre . ' ' . $persona->apellido;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        $persona = Persona::with(['user.roles', 'trabajador'])->findOrFail($this->adminAEliminar);

        if ($persona->user && $persona->user->id === Auth::id()) {
            $this->modalEliminar = false;
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'Por seguridad, no puedes eliminar tu propio perfil mientras tienes la sesión iniciada.');
            return;
        }

        if ($persona->user) {
            $persona->user->removeRole('administrador');

            if ($persona->user->roles()->count() === 0) {
                $persona->user->delete();
                $persona->delete();
                $mensajeExito = 'Trabajador y todos sus accesos han sido eliminados por completo del sistema.';
            } else {
                $rolesRestantes = $persona->user->roles->pluck('name')->implode(', ');
                $mensajeExito = "Perfil de Trabajador eliminado. El usuario sigue activo en el sistema con el rol de: {$rolesRestantes}.";
            }
        } else {
            $persona->delete();
        }

        $this->modalEliminar = false;
        $this->trabajadorAEliminar = null;
        $this->nombreTrabajadorAEliminar = null;

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: $mensajeExito);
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

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acceso regenerado exitosamente. La contraseña temporal es la cédula del administrador.');    
    }

    public function render()
    {
        $trabajadores = Persona::with(['prefijo', 'nacionalidad', 'genero', 'user', 'trabajador'])
            ->has('trabajador')->when($this->search, function ($query) {
                $termino = strtolower($this->search);

                $query->where(function ($q) use ($termino) {
                    $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%'])
                      ->orWhereRaw('LOWER(apellido) LIKE ?', ['%' . $termino . '%'])
                      ->orWhere('cedula', 'like', '%' . $this->search . '%')
                      ->orWhereHas('trabajador', function ($disciplinaQuery) use ($termino) {
                          $disciplinaQuery->whereRaw('LOWER(cargo) LIKE ?', ['%' . $termino . '%']);
                      });
                });
            })
            ->paginate(10);

        return view('livewire.personas.trabajador.index', [
            'trabajadores' => $trabajadores
        ])->layout('layouts.app');
    }
}
