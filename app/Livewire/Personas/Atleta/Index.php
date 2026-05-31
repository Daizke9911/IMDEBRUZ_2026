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
    public $sortField = 'id';
    public $sortDirection = 'desc';
    public $filtroEstatus = '';

    #[On('atleta-actualizado')]
    public function recargarTabla()
    {
        // :)
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFiltroEstatus()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
            $this->sortField = $field;
        }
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
                $persona->telefono()->delete();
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
        $this->dispatch('atleta-eliminado', mensaje: $mensajeExito, undo_id: $persona->id);
    }

    #[On('deshacer-eliminacion-atleta')]
    public function restaurarAtleta($id)
    {
        $persona = Persona::withTrashed()->find($id);

        if ($persona) {
            // Restauramos la persona
            $persona->restore();

            // Restauramos sus relaciones básicas
            if ($persona->atleta()->withTrashed()->exists()) {
                $persona->atleta()->withTrashed()->restore();
            }
            if ($persona->telefono()->withTrashed()->exists()) {
                $persona->telefono()->withTrashed()->restore();
            }

            // Restauramos el usuario y LE DEVOLVEMOS EL ROL
            if ($persona->user()->withTrashed()->exists()) {
                $user = $persona->user()->withTrashed()->first();
                $user->restore();
                
                // º112Le reasignamos el rol que le habíamos quitado
                if (!$user->hasRole('atleta')) {
                    $user->assignRole('atleta');
                }
            }

            $this->dispatch('mostrar-alerta', tipo: 'info', mensaje: 'Se ha deshecho la acción y el atleta ha sido restaurado exitosamente.');
            
            $this->resetPage();
        }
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

        // 1. CREAR EL USUARIO SI NO EXISTE
        if (!$user) {
            $user = User::create([
                'persona_id' => $persona->id,
                'password' => Hash::make($persona->cedula),
                'primera_sesion' => false,
                'cambiar_contrasena' => false,
            ]);

            $user->assignRole('atleta');

            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acceso creado exitosamente. La contraseña temporal es la cédula del atleta.');
            return;
        } 
        
        // 2. REACTIVAR EL USUARIO SI ESTÁ EN TRASH (Suspendido o Expirado)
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

        // 3. ASIGNAR ROL A USUARIO EXISTENTE (Entrenador / Atleta)
        if (!$user->hasRole('atleta')) {
            
            $user->assignRole('atleta');
            
            if ($user->hasAnyRole(['super_administrador', 'administrador', 'entrenador'])) {
                
                if ($user->cambiar_contrasena) {
                    $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acceso de atleta otorgado. Mantendrá su misma contraseña.');
                } else {
                    $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acceso de atleta otorgado. El usuario aún está en espera de cambiar su contraseña temporal.');
                }
                
            } else {
                $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Se le ha otorgado el rol de atleta a este atleta.');
            }
            
        } else {
            $this->dispatch('mostrar-alerta', tipo: 'info', mensaje: 'El atleta ya tiene su acceso activo en el sistema.');
        }
    }

public function render()
    {
        $query = Persona::with([
                'telefono.prefijo', 
                'nacionalidad', 
                'genero', 
                'atleta.disciplinas', 
                'user' => function ($query) {
                    $query->withTrashed(); 
                }
            ])
            ->has('atleta');

        if ($this->search) {
            $termino = strtolower($this->search);
            $query->where(function ($q) use ($termino) {
                $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%'])
                  ->orWhereRaw('LOWER(apellido) LIKE ?', ['%' . $termino . '%'])
                  ->orWhere('cedula', 'like', '%' . $this->search . '%')
                  ->orWhereHas('atleta.disciplinas', function ($disciplinaQuery) use ($termino) {
                      $disciplinaQuery->whereRaw('LOWER(nombre_disciplina) LIKE ?', ['%' . $termino . '%']);
                  });
            });
        }

        if ($this->sortField === 'disciplinas') {
            $query->orderBy(
                \Illuminate\Support\Facades\DB::table('disciplina_atletas')
                    ->join('atletas', 'disciplina_atletas.atleta_id', '=', 'atletas.id')
                    ->whereColumn('atletas.persona_id', 'personas.id')
                    ->selectRaw('count(*)'),
                $this->sortDirection
            );
        } else {
            $query->orderBy($this->sortField, $this->sortDirection);
        }

        $atletas = $query->get();

        $atletas->transform(function ($persona) {
            $edad = $persona->fecha_nacimiento ? Carbon::parse($persona->fecha_nacimiento)->age : 0;
            $persona->es_mayor_12 = $edad > 12;
            $persona->edad = $edad;
            $user = $persona->user;
            
            $persona->estado_sin_usuario = !$user || $user->trashed() || !$user->hasAnyRole('atleta');
            $persona->estado_en_espera = $user && !$user->trashed() && $user->hasAnyRole('atleta') && !$user->cambiar_contrasena && $user->created_at->diffInDays(now()) <= 2;
            $persona->estado_expirado = $user && !$user->trashed() && $user->hasAnyRole('atleta') && !$user->cambiar_contrasena && $user->created_at->diffInDays(now()) > 2;
            $persona->estado_activo = !$persona->estado_sin_usuario && !$persona->estado_en_espera && !$persona->estado_expirado;

            $telefonoPrincipal = $persona->telefono->first();
            
            $persona->telefono_movil = ($telefonoPrincipal && $telefonoPrincipal->prefijo)
                ? '0' . $telefonoPrincipal->prefijo->codigo_operadora . '-' . $telefonoPrincipal->numero 
                : 'No registrado';
                
            return $persona;
        });

        if ($this->filtroEstatus !== '') {
            $atletas = $atletas->filter(function ($persona) {
                if (!$persona->es_mayor_12) return false; 

                if ($this->filtroEstatus === 'activo') return $persona->estado_activo;
                if ($this->filtroEstatus === 'en_espera') return $persona->estado_en_espera;
                if ($this->filtroEstatus === 'sin_usuario') return $persona->estado_sin_usuario;
                if ($this->filtroEstatus === 'expirado') return $persona->estado_expirado;
                return true;
            });
        }

        $paginaActual = $this->getPage();
        
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $atletas->forPage($paginaActual, 10),
            $atletas->count(),
            10,
            $paginaActual,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        $paginator->onEachSide(-2);
        
        return view('livewire.personas.atleta.index', [
            'atletas' => $paginator
        ])->layout('layouts.app');
    }
}