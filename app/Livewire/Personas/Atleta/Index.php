<?php

namespace App\Livewire\Personas\Atleta;

use App\Models\Persona;
use App\Models\User;
use App\Services\Personas\AtletaService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class Index extends Component
{
    use WithPagination;
    
    protected $atletaService;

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

    public function boot(AtletaService $atletaService)
    {
        $this->atletaService = $atletaService;
    }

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

    public function generarReporte()
    {
        $query = Persona::with([
                'nacionalidad', 
                'atleta.disciplinas',
                'comunidad',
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
                  ->orWhereHas('atleta.disciplinas', function ($dq) use ($termino) {
                      $dq->whereRaw('LOWER(nombre_disciplina) LIKE ?', ['%' . $termino . '%']);
                  });
            });
        }

        if ($this->sortField === 'edad') {
            $query->orderBy('fecha_nacimiento', $this->sortDirection === 'asc' ? 'desc' : 'asc');
        } elseif ($this->sortField === 'disciplinas') {
            $query->orderBy('id', $this->sortDirection);
        } else {
            $query->orderBy($this->sortField, $this->sortDirection);
        }

        $atletas = $query->get();

        $atletas->transform(function ($persona) {
            $persona->edad = $persona->fecha_nacimiento ? \Carbon\Carbon::parse($persona->fecha_nacimiento)->age : 0;
            $persona->es_mayor_12 = $persona->edad > 12;

            $user = $persona->user;
            
            $persona->estado_sin_usuario = !$user || $user->trashed() || !$user->hasAnyRole('atleta');
            $persona->estado_en_espera = $user && !$user->trashed() && $user->hasAnyRole('atleta') && !$user->cambiar_contrasena && $user->created_at->diffInDays(now()) <= 2;
            $persona->estado_expirado = $user && !$user->trashed() && $user->hasAnyRole('atleta') && !$user->cambiar_contrasena && $user->created_at->diffInDays(now()) > 2;
            $persona->estado_activo = !$persona->estado_sin_usuario && !$persona->estado_en_espera && !$persona->estado_expirado;

            return $persona;
        });

        if ($this->filtroEstatus !== '') {
            $atletas = $atletas->filter(function ($persona) {
                if ($this->filtroEstatus === 'activo') return $persona->estado_activo;
                if ($this->filtroEstatus === 'en_espera') return $persona->estado_en_espera;
                if ($this->filtroEstatus === 'sin_usuario') return $persona->estado_sin_usuario;
                if ($this->filtroEstatus === 'expirado') return $persona->estado_expirado;
                return true;
            });
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.atletaPDFGeneral', [
            'atletas' => $atletas,
            'fecha_reporte' => now()->format('d/m/Y h:i A')
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Directorio_Atletas_' . now()->format('d_m_Y') . '.pdf');
    }

    public function render()
    {
        $filtros = [
            'search' => $this->search,
            'sortField' => $this->sortField,
            'sortDirection' => $this->sortDirection,
            'estatus' => $this->filtroEstatus,
        ];
        $atletas = $this->atletaService->listarAtletas($filtros);
        return view('livewire.personas.atleta.index', compact('atletas'))->layout('layouts.app');
    }
}