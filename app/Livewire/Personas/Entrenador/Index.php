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
    public $mensajeEliminacion = null;
    public $cuentaOEntrenador = null;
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

        $this->entrenadorAEliminar = $persona->id;
        $this->nombreEntrenadorAEliminar = $persona->nombre . ' ' . $persona->apellido;
        $this->mensajeEliminacion ='¿Estás completamente seguro de que deseas eliminar a este entrenador? Esta acción borrará todas sus credenciales de acceso y datos personales del sistema.';
        $this->cuentaOEntrenador = 1;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        $persona = Persona::with(['user.roles', 'entrenador'])->findOrFail($this->entrenadorAEliminar);

        if ($persona->user && $persona->user->id === Auth::id()) {
            $this->modalEliminar = false;
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'Por seguridad, no puedes eliminar tu propio perfil mientras tienes la sesión iniciada.');
            return;
        }

        if ($persona->entrenador) {
            $persona->entrenador->delete();
        }

        $mensajeExito = 'Entrenador eliminado correctamente.';

        if ($persona->user) {
            $persona->user->removeRole('entrenador');

            if ($persona->user->roles()->count() === 0) {
                $persona->user->delete();
                $persona->delete();
                $mensajeExito = 'Entrenador y todos sus accesos han sido eliminados por completo del sistema.';
            } else {
                $rolesRestantes = $persona->user->roles->pluck('name')->implode(', ');
                $mensajeExito = "Perfil de entrenador eliminado. El usuario sigue activo en el sistema con el rol de: {$rolesRestantes}.";
            }
        } else {
            $persona->delete();
        }

        $this->modalEliminar = false;
        $this->entrenadorAEliminar = null;
        $this->nombreEntrenadorAEliminar = null;
        $this->mensajeEliminacion = null;
        $this->cuentaOEntrenador = null;

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: $mensajeExito);
    }

    public function confirmarEliminacionCuenta($id)
    {
        $persona = Persona::findOrFail($id);

        $this->entrenadorAEliminar = $persona->id;
        $this->nombreEntrenadorAEliminar = $persona->nombre . ' ' . $persona->apellido;
        $this->mensajeEliminacion = '¿Estás completamente seguro de que deseas eliminar la cuenta de usuario a este entrenador? Esta acción borrará todas sus credenciales de acceso, mas no sus datos de entrenador.';
        $this->cuentaOEntrenador = 2;
        $this->modalEliminar = true;
    }

    public function eliminarCuenta()
    {
        $persona = Persona::with(['user.roles', 'entrenador'])->findOrFail($this->entrenadorAEliminar);

        if ($persona->user && $persona->user->id === Auth::id()) {
            $this->modalEliminar = false;
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'Por seguridad, no puedes eliminar tu propio perfil mientras tienes la sesión iniciada.');
            return;
        }

        if ($persona->user) {
            $persona->user->removeRole('entrenador');

            if ($persona->user->roles()->count() === 0) {
                $persona->user->delete();
                $mensajeExito = 'Todos los accesos del entrenador han sido eliminados por completo del sistema.';
            } else {
                $rolesRestantes = $persona->user->roles->pluck('name')->implode(', ');
                $mensajeExito = "La cuenta de entrenador eliminado. El usuario sigue activo en el sistema con el rol de: {$rolesRestantes}.";
            }
        } else {
            $persona->delete();
        }

        $this->modalEliminar = false;
        $this->entrenadorAEliminar = null;
        $this->nombreEntrenadorAEliminar = null;
        $this->mensajeEliminacion = null;
        $this->cuentaOEntrenador = null;

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: $mensajeExito);
    }

    public function regenerarAcceso($personaId)
    {
        $persona = Persona::findOrFail($personaId);
        $user = User::withTrashed()->where('persona_id', $personaId)->first();

        if (!$user) {
            $user = User::create([
                'persona_id' => $persona->id,
                'password' => Hash::make($persona->cedula),
                'primera_sesion' => false,
                'cambiar_contrasena' => false,
                'perfil_completo' => false
            ]);

            $user->assignRole('entrenador');

        } elseif ($user->trashed()) {
            $user->restore();
            $user->update([
                'created_at' => now(),
                'password' => Hash::make($persona->cedula)
            ]);
        }else{
            $user->assignRole('entrenador');
            return $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acceso regenerado exitosamente. El Entrenador puede acceder a su cuenta!.');
        }

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acceso regenerado exitosamente. La contraseña temporal es la cédula del entrenador.');
    }

    public function render()
    {
        $entrenadores = Persona::with(['prefijo', 'nacionalidad', 'genero', 'entrenador.disciplina', 'user'])
            ->has('entrenador')->when($this->search, function ($query) {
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
