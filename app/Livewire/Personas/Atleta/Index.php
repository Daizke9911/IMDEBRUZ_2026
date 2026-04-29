<?php

namespace App\Livewire\Personas\Atleta;

use App\Models\Persona;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class Index extends Component
{
    use WithPagination;

    public $modalEliminar = false;
    public $atletaAEliminar = null;
    public $nombreAtletaAEliminar = null;
    public $mensajeEliminacion = null;
    public $tipoModalEliminar = null; // 'Atleta' o 'Cuenta'

    public $modalRegenerar = false;
    public $atletaARegenerarId = null;
    public $nombreAtletaARegenerar = '';
    public $tipoModalRegenerar = 'crear'; 

    public $search = '';

    #[On('atleta-actualizado')]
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
        $this->atletaAEliminar = $persona->id;
        $this->nombreAtletaAEliminar = $persona->nombre . ' ' . $persona->apellido;
        $this->mensajeEliminacion ='¿Estás completamente seguro de que deseas eliminar a este atleta? Se borrará su historial deportivo, socioeconómico y datos personales del sistema.';
        $this->tipoModalEliminar = 'atleta';
        $this->modalEliminar = true;
    }

    public function confirmarEliminacionCuenta($id)
    {
        $persona = Persona::findOrFail($id);

        $this->atletaAEliminar = $persona->id;
        $this->nombreAtletaAEliminar = $persona->nombre . ' ' . $persona->apellido;
        $this->mensajeEliminacion = '¿Estás seguro de que deseas revocar el acceso web a este atleta? Su expediente deportivo se mantendrá intacto.';
        $this->tipoModalEliminar = 'cuenta';
        $this->modalEliminar = true;
    }

    //EJECUTAR ELIMINACION SEGUN EL TIPO DE MODAL
    public function eliminarRedirect()
    {
        if ($this->tipoModalEliminar === 'atleta') {
            $this->eliminar();
        } elseif ($this->tipoModalEliminar === 'cuenta') {
            $this->eliminarCuenta();
        }
    }

    public function eliminar()
    {
        $persona = Persona::with(['user.roles', 'atleta'])->findOrFail($this->atletaAEliminar);

        if ($persona->atleta) {
            $persona->atleta->delete();
        }

        $mensajeExito = 'Atleta eliminado correctamente del sistema.';

        if ($persona->user) {
            $persona->user->removeRole('atleta');

            if ($persona->user->roles()->count() === 0) {
                $persona->user->delete();
                $persona->telefono->delete();
                $persona->delete();
                $mensajeExito = 'Atleta y todos sus accesos han sido eliminados por completo.';
            } else {
                $rolesRestantes = $persona->user->roles->pluck('name')->implode(', ');
                $mensajeExito = "Perfil de atleta eliminado. El usuario sigue activo con el rol de: {$rolesRestantes}.";
            }
        } else {
            $persona->delete();
        }

        $this->cerrarModalEliminar();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: $mensajeExito);
    }

    public function eliminarCuenta()
    {
        $persona = Persona::with(['user.roles'])->findOrFail($this->atletaAEliminar);

        if (!$persona->user) {
            $this->dispatch('mostrar-alerta', tipo: 'warning', mensaje: 'Este atleta no tiene cuenta activa.');
            return;
        }

        $persona->user->removeRole('atleta');

        if ($persona->user->roles()->count() === 0) {
            $persona->user->delete();
            $mensajeExito = 'Acceso revocado. El expediente del atleta se mantiene intacto.';
        } else {
            $rolesRestantes = $persona->user->roles->pluck('name')->implode(', ');
            $mensajeExito = "Acceso revocado. El usuario sigue activo con el rol de: {$rolesRestantes}.";
        }

        $this->cerrarModalEliminar();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: $mensajeExito);
    }

    protected function cerrarModalEliminar()
    {
        $this->modalEliminar = false;
        $this->atletaAEliminar = null;
        $this->nombreAtletaAEliminar = null;
        $this->mensajeEliminacion = null;
        $this->tipoModalEliminar = null;
    }

    public function confirmarRegenerarAcceso($personaId, $nombreCompleto, $tipoAccion)
    {
        $persona = Persona::findOrFail($personaId);
        
        $edad = $persona->fecha_nacimiento ? Carbon::parse($persona->fecha_nacimiento)->age : 0;
        
        if ($edad <= 12) {
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: "Acción denegada: El atleta tiene {$edad} años. Solo los mayores de 12 años pueden tener cuenta de usuario.");
            return;
        }

        $this->atletaARegenerarId = $personaId;
        $this->nombreAtletaARegenerar = $nombreCompleto;
        $this->tipoModalRegenerar = $tipoAccion; 
        $this->modalRegenerar = true;
    }

    public function ejecutarRegenerarAcceso()
    {
        $this->regenerarAcceso($this->atletaARegenerarId);
        $this->modalRegenerar = false;
        $this->atletaARegenerarId = null;
        $this->nombreAtletaARegenerar = '';
    }

    protected function regenerarAcceso($personaId)
    {
        $persona = Persona::findOrFail($personaId);
        $user = User::withTrashed()->where('persona_id', $personaId)->first();

        if(empty($persona->cedula)){
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'El atleta debe tener una Cédula registrada para poder crearle un acceso.');
            return;
        }

        if (!$user) {
            $user = User::create([
                'persona_id' => $persona->id,
                'password' => Hash::make($persona->cedula),
                'primera_sesion' => false,
                'cambiar_contrasena' => true, 
                'perfil_completo' => false
            ]);

            $user->assignRole('atleta');
            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acceso creado exitosamente. La contraseña temporal es la cédula.');
            return;
        } 
        
        if ($user->trashed()) {
            $user->restore();
            $user->created_at = now();
            $user->cambiar_contrasena = false; 

            if (!Hash::check($persona->cedula, $user->password)) {
                $user->password = Hash::make($persona->cedula);
                $mensaje = 'Acceso restaurado. Se reseteó la contraseña a su número de cédula.';
            } else {
                $mensaje = 'Acceso restaurado exitosamente. La contraseña sigue siendo su cédula.';
            }

            $user->save();

            if (!$user->hasRole('atleta')) {
                $user->assignRole('atleta');
            }

            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: $mensaje);
            return;
        }

        if (!$user->hasRole('atleta')) {
            $user->assignRole('atleta');
            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Se le ha otorgado el rol de atleta.');
        }
    }

    public function render()
    {
        $atletas = Persona::with(['telefono.prefijo', 'nacionalidad', 'genero', 'atleta.disciplinas', 'user' => function ($query) {
                $query->withTrashed(); 
            }])
            ->has('atleta') 
            ->when($this->search, function ($query) {
                $termino = strtolower($this->search);
                $query->where(function ($q) use ($termino) {
                    $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%'])
                      ->orWhereRaw('LOWER(apellido) LIKE ?', ['%' . $termino . '%'])
                      ->orWhere('cedula', 'like', '%' . $this->search . '%')
                      ->orWhereHas('atleta.disciplina', function ($disciplinaQuery) use ($termino) {
                          $disciplinaQuery->whereRaw('LOWER(nombre_disciplina) LIKE ?', ['%' . $termino . '%']);
                      });
                });
            })
            ->paginate(10)->onEachSide(-2);

        $atletas->getCollection()->transform(function ($persona) {
            $edad = $persona->fecha_nacimiento ? Carbon::parse($persona->fecha_nacimiento)->age : 0;
            $persona->es_mayor_12 = $edad > 12;
            $persona->edad = $edad;

            $user = $persona->user;
            $persona->sin_cuenta = $user === null;
            $persona->cuenta_suspendida = $user && $user->trashed();
            $persona->sin_rol_atleta = $user && !$user->trashed() && !$user->hasRole('atleta');
            $persona->primer_inicio = $user && !$user->trashed() && $user->hasRole('atleta') && !$user->cambiar_contrasena;

            $telefonoPrincipal = $persona->telefono->first();
            
            $persona->telefono_movil = ($telefonoPrincipal && $telefonoPrincipal->prefijo)
                ? '0' . $telefonoPrincipal->prefijo->codigo_operadora . '-' . $telefonoPrincipal->numero 
                : 'No registrado';
            return $persona;
        });
        
        return view('livewire.personas.atleta.index', [
            'atletas' => $atletas
        ])->layout('layouts.app');
    }
}