<?php
 
namespace App\Livewire\Personas\Trabajador;

use App\Models\Cargo;
use App\Models\Persona;
use App\Models\Telefono;
use App\Models\Trabajador;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Notifications\SystemAlert;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class Index extends Component
{
    use WithPagination;

    public $modalEliminar = false;
    public $tipoModalEliminar = null; // 'trabajador' o 'cuenta'
    public $mensajeModalEliminar = null;
    public $trabajadorAEliminar = null;
    public $nombreTrabajadorAEliminar = null;

    public $modalRegenerar = false;
    public $trabajadorARegenerarId = null;
    public $nombreTrabajadorARegenerar = '';
    public $tipoModalRegenerar = 'crear'; // 'crear' o 'restaurar'

    public $sortField = 'id';
    public $sortDirection = 'desc';
    public $filtroEstatus = '';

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

    public function updatedFiltroEstatus()
    {
        $this->resetPage();
    }
    //ABRIR MODAL DE CONFIRMACION DE ELIMINACION
    public function confirmarEliminacion($id)
    {
        $persona = Persona::with('trabajador')->findOrFail($id);

        $this->authorize('delete', $persona->trabajador);

        $this->trabajadorAEliminar = $persona->id;
        $this->nombreTrabajadorAEliminar = $persona->nombre . ' ' . $persona->apellido;
        $this->tipoModalEliminar = 'trabajador';
        $this->mensajeModalEliminar = 
        "¿Estás completamente seguro de que deseas eliminar a este trabajador? Esta acción borrará todas sus credenciales de acceso y datos personales del sistema.";
        $this->modalEliminar = true;
    }
    //ABRIR MODAL DE CONFIRMACION DE ELIMINACION SOLO CUENTA
    public function confirmarEliminacionCuenta($id)
    {
        $persona = Persona::findOrFail($id);

        $this->trabajadorAEliminar = $persona->id;
        $this->nombreTrabajadorAEliminar = $persona->nombre . ' ' . $persona->apellido;
        $this->tipoModalEliminar = 'cuenta';
        $this->mensajeModalEliminar = 
        "¿Estás completamente seguro de que deseas eliminar solo la cuenta de acceso de este trabajador? Esta acción revocará su acceso al sistema pero mantendrá sus datos personales intactos.";
        $this->modalEliminar = true;
    }
    //EJECUTAR ELIMINACION SEGUN EL TIPO DE MODAL
    public function eliminarRedirect()
    {
        if ($this->tipoModalEliminar === 'trabajador') {
            $this->eliminar();
        } elseif ($this->tipoModalEliminar === 'cuenta') {
            $this->eliminarCuenta();
        }
    }
    //ABRIR MODAL DE CONFIRMACION DE REGENERAR ACCESO
    public function confirmarRegenerarAcceso($personaId, $nombreCompleto, $tipoAccion)
    {
        $this->trabajadorARegenerarId = $personaId;
        $this->nombreTrabajadorARegenerar = $nombreCompleto;
        $this->tipoModalRegenerar = $tipoAccion; 
        $this->modalRegenerar = true;
    }
   //EJECUTAR REGENERACION DE ACCESO
    public function ejecutarRegenerarAcceso()
    {
        $this->regenerarAcceso($this->trabajadorARegenerarId);

        $this->modalRegenerar = false;
        $this->trabajadorARegenerarId = null;
        $this->nombreTrabajadorARegenerar = '';
    }
    //FUNCION DE ELIMINACION DE TRABAJADOR
    protected function eliminar()
    {
        $persona = Persona::with(['user.roles', 'trabajador', 'telefono'])->findOrFail($this->trabajadorAEliminar);

        $this->authorize('delete', $persona->trabajador);

        if ($persona->user) {
            if ($persona->user->id === Auth::id()) {
                $this->modalEliminar = false;
                $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'Por seguridad, no puedes eliminar tu propio perfil mientras tienes la sesión iniciada.');
                return;
            }

            if ($persona->user->hasRole('super_administrador')) {
                $this->modalEliminar = false;
                $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'No tienes permiso para eliminar a este trabajador porque tiene el rol de Super Administrador.');
                return;
            }
        }

        if ($persona->trabajador) {
            $persona->trabajador->delete();
        }

        $mensajeExito = 'Trabajador eliminado correctamente.';

        if ($persona->user) {
            $persona->user->removeRole('administrador');

            if ($persona->user->roles()->count() === 0) {
                $persona->user->delete();
                $persona->telefono()->delete();
                $persona->delete();
                $mensajeExito = 'Trabajador y todos sus accesos han sido eliminados por completo del sistema.';
            } else {
                $rolesRestantes = $persona->user->roles->pluck('name')->implode(', ');
                $mensajeExito = "Perfil de Trabajador eliminado. El usuario sigue activo en el sistema con el rol de: {$rolesRestantes}.";
            }
        } else {
            $persona->delete();
            $mensajeExito = 'El registro del trabajador ha sido eliminado del sistema.';
        }

        $actorName = Auth::user()->persona->nombre ?? 'Usuario';
        $workerName = $persona->nombre ?? 'un trabajador';

        NotificationService::notifyAdmins(
            title: 'Trabajador Eliminado', 
            detailedMessage: "Actor:{$actorName}. Trabajador:{$workerName}. {$mensajeExito}",
        );

        Auth::user()->notify(new SystemAlert(
            '¡Trabajador Eliminado!', 
            $mensajeExito
        ));

        $this->cerrarModalEliminar();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: $mensajeExito);
    }

    //FUNCION DE ELIMINACION SOLO DE CUENTA DE TRABAJADOR
    protected function eliminarCuenta()
    {
        $persona = Persona::with(['user.roles', 'trabajador', 'telefono'])->findOrFail($this->trabajadorAEliminar);

        if (!$persona->user) {
            $this->modalEliminar = false;
            $this->dispatch('mostrar-alerta', tipo: 'warning', mensaje: 'Este trabajador no tiene una cuenta de usuario activa en el sistema.');
            return;
        }

        if ($persona->user->id === Auth::id()) {
            $this->modalEliminar = false;
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'Por seguridad, no puedes revocar tu propio acceso mientras tienes la sesión iniciada.');
            return;
        }

        if ($persona->user->hasRole('super_administrador')) {
            $this->modalEliminar = false;
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'No tienes permiso para revocar el acceso a un Super Administrador.');
            return;
        }

        $persona->user->removeRole('administrador');

        if ($persona->user->roles()->count() === 0) {
            $persona->user->delete(); 
            $mensajeExito = 'Acceso revocado exitosamente. La cuenta ha sido suspendida, pero el expediente del trabajador se mantiene intacto.';
        } else {
            $rolesRestantes = $persona->user->roles->pluck('name')->implode(', ');
            $mensajeExito = "Acceso administrativo revocado. El expediente se mantiene y el usuario sigue activo con el rol de: {$rolesRestantes}.";
        }

        $this->modalEliminar = false;
        $this->trabajadorAEliminar = null;
        $this->nombreTrabajadorAEliminar = null;
        $this->mensajeModalEliminar = null;
        $this->tipoModalEliminar = null;

        $actorName = Auth::user()->persona->nombre ?? 'Usuario';
        $workerName = $persona->nombre ?? 'un trabajador';

        NotificationService::notifyAdmins(
            title: 'Cuenta de Trabajador Desabilitada', 
            detailedMessage: "{$actorName} desabilito cuenta de trabajador a {$workerName} en el sistema.",
        );

        Auth::user()->notify(new SystemAlert(
            '¡Acceso Desabilitado!', 
            'El acceso se le ha desabilitado al trabajador.'
        ));

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: $mensajeExito);
    }

    protected function cerrarModalEliminar()
    {
        $this->modalEliminar = false;
        $this->trabajadorAEliminar = null;
        $this->nombreTrabajadorAEliminar = null;
        $this->mensajeModalEliminar = null;
        $this->tipoModalEliminar = null;
    }
    
    //FUNCION DE REGENERACION DE ACCESO 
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

            $user->assignRole('administrador');

            $actorName = Auth::user()->persona->nombre ?? 'Usuario';
            $workerName = $persona->nombre ?? 'un trabajador';

            NotificationService::notifyAdmins(
                title: 'Cuenta de Trabajador Habilitada', 
                detailedMessage: "{$actorName} habilito cuenta de trabajador a {$workerName} en el sistema.",
            );

            Auth::user()->notify(new SystemAlert(
                '¡Acceso Habilitado!', 
                'Acceso creado exitosamente. La contraseña temporal es la cédula del trabajador.'
            ));

            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acceso creado exitosamente. La contraseña temporal es la cédula del trabajador.');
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

            if (!$user->hasRole('administrador')) {
                $user->assignRole('administrador');
            }

            $actorName = Auth::user()->persona->nombre ?? 'Usuario';
            $workerName = $persona->nombre ?? 'un trabajador';

            NotificationService::notifyAdmins(
                title: 'Cuenta de Trabajador Habilitada', 
                detailedMessage: "{$actorName} habilito cuenta de trabajador a {$workerName} en el sistema.",
            );

            Auth::user()->notify(new SystemAlert(
                '¡Acceso Habilitado!', 
                $mensaje
            ));

            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: $mensaje);
            return;
        }

        // 3. ASIGNAR ROL A USUARIO EXISTENTE (Entrenador / Atleta)
        if (!$user->hasRole('administrador')) {
            
            $user->assignRole('administrador');
            
            if ($user->hasAnyRole(['entrenador', 'atleta'])) {
                
                if ($user->cambiar_contrasena) {
                    $actorName = Auth::user()->persona->nombre ?? 'Usuario';
                    $workerName = $persona->nombre ?? 'un trabajador';

                    NotificationService::notifyAdmins(
                        title: 'Cuenta de Trabajador Habilitada', 
                        detailedMessage: "{$actorName} habilito cuenta de trabajador a {$workerName} en el sistema.",
                    );

                    Auth::user()->notify(new SystemAlert(
                        '¡Acceso Habilitado!', 
                        'Acceso administrativo otorgado. Mantendrá su misma contraseña.'
                    ));
                    $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acceso administrativo otorgado. Mantendrá su misma contraseña.');
                } else {
                    $actorName = Auth::user()->persona->nombre ?? 'Usuario';
                    $workerName = $persona->nombre ?? 'un trabajador';

                    NotificationService::notifyAdmins(
                        title: 'Cuenta de Trabajador Habilitada', 
                        detailedMessage: "{$actorName} habilito cuenta de trabajador a {$workerName} en el sistema.",
                    );

                    Auth::user()->notify(new SystemAlert(
                        '¡Acceso Habilitado!', 
                        'Acceso administrativo otorgado. El usuario aún está en espera de cambiar su contraseña temporal.'
                    ));
                    $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acceso administrativo otorgado. El usuario aún está en espera de cambiar su contraseña temporal.');
                }
                
            } else {
                $actorName = Auth::user()->persona->nombre ?? 'Usuario';
                $workerName = $persona->nombre ?? 'un trabajador';

                NotificationService::notifyAdmins(
                    title: 'Cuenta de Trabajador Habilitada', 
                    detailedMessage: "{$actorName} habilito cuenta de trabajador a {$workerName} en el sistema.",
                );

                Auth::user()->notify(new SystemAlert(
                    '¡Acceso Habilitado!', 
                    'Se le ha otorgado el rol de administrador a este trabajador.'
                ));
                $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Se le ha otorgado el rol de administrador a este trabajador.');
            }
            
        } else {
            $this->dispatch('mostrar-alerta', tipo: 'info', mensaje: 'El trabajador ya tiene su acceso administrativo activo en el sistema.');
        }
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

    public function generarReporte()
    {
        $query = Persona::with([
                'telefono.prefijo', 
                'nacionalidad', 
                'genero', 
                'trabajador.cargo',
                'user' => function ($q) {
                    $q->withTrashed();
                }
            ])
            ->has('trabajador');

        if ($this->search) {
            $termino = strtolower($this->search);
            $query->where(function ($q) use ($termino) {
                $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%'])
                  ->orWhereRaw('LOWER(apellido) LIKE ?', ['%' . $termino . '%'])
                  ->orWhere('cedula', 'like', '%' . $this->search . '%')
                  ->orWhereHas('trabajador.cargo', function ($cargoQuery) use ($termino) {
                      $cargoQuery->whereRaw('LOWER(nombre_cargo) LIKE ?', ['%' . $termino . '%']);
                  });
            });
        }

        if ($this->sortField === 'cargo') {
            $query->orderBy(
                Cargo::select('nombre_cargo')
                    ->join('trabajadores', 'cargos.id', '=', 'trabajadores.cargo_id')
                    ->whereColumn('trabajadores.persona_id', 'personas.id')
                    ->limit(1),
                $this->sortDirection
            );
        } elseif ($this->sortField === 'telefono') {
            $query->orderBy(
                \App\Models\Telefono::select('numero')
                    ->whereColumn('telefonos.persona_id', 'personas.id')
                    ->limit(1),
                $this->sortDirection
            );
        } else {
            $query->orderBy($this->sortField, $this->sortDirection);
        }

        $trabajadores = $query->get(); 
    
        $trabajadores->transform(function ($persona) {
            $user = $persona->user;
            
            $persona->estado_sin_usuario = !$user || $user->trashed() || !$user->hasAnyRole(['administrador', 'super_administrador']);
            $persona->estado_en_espera = $user && !$user->trashed() && $user->hasAnyRole(['administrador', 'super_administrador']) && !$user->cambiar_contrasena && $user->created_at->diffInDays(now()) <= 2;
            $persona->estado_expirado = $user && !$user->trashed() && $user->hasAnyRole(['administrador', 'super_administrador']) && !$user->cambiar_contrasena && $user->created_at->diffInDays(now()) > 2;
            $persona->estado_activo = !$persona->estado_sin_usuario && !$persona->estado_en_espera && !$persona->estado_expirado;
            
            $telefonoPrincipal = $persona->telefono->first();
            $persona->telefono_movil = ($telefonoPrincipal && $telefonoPrincipal->prefijo)
                ? '0' . $telefonoPrincipal->prefijo->codigo_operadora . '-' . $telefonoPrincipal->numero 
                : 'No registrado';

            return $persona;
        });

        if ($this->filtroEstatus !== '') {
            $trabajadores = $trabajadores->filter(function ($persona) {
                if ($this->filtroEstatus === 'activo') return $persona->estado_activo;
                if ($this->filtroEstatus === 'en_espera') return $persona->estado_en_espera;
                if ($this->filtroEstatus === 'sin_usuario') return $persona->estado_sin_usuario;
                if ($this->filtroEstatus === 'expirado') return $persona->estado_expirado;
                return true;
            });
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.trabajadorPDFGeneral', [
            'trabajadores' => $trabajadores,
            'fecha_reporte' => now()->format('d/m/Y h:i A')
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Directorio_Trabajadores_' . now()->format('d_m_Y') . '.pdf');
    }

    public function render()
    {
        $query = Persona::with([
                'telefono.prefijo', 
                'nacionalidad', 
                'genero', 
                'trabajador.cargo',
                'user' => function ($q) {
                    $q->withTrashed();
                }
            ])
            ->has('trabajador');

        if ($this->search) {
            $termino = strtolower($this->search);
            $query->where(function ($q) use ($termino) {
                $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%'])
                  ->orWhereRaw('LOWER(apellido) LIKE ?', ['%' . $termino . '%'])
                  ->orWhere('cedula', 'like', '%' . $this->search . '%')
                  ->orWhereHas('trabajador.cargo', function ($cargoQuery) use ($termino) {
                      $cargoQuery->whereRaw('LOWER(nombre_cargo) LIKE ?', ['%' . $termino . '%']);
                  });
            });
        }

        if ($this->sortField === 'cargo') {
            $query->orderBy(
                Cargo::select('nombre_cargo')
                    ->join('trabajadores', 'cargos.id', '=', 'trabajadores.cargo_id')
                    ->whereColumn('trabajadores.persona_id', 'personas.id')
                    ->limit(1),
                $this->sortDirection
            );
        } elseif ($this->sortField === 'telefono') {
            $query->orderBy(
                \App\Models\Telefono::select('numero')
                    ->whereColumn('telefonos.persona_id', 'personas.id')
                    ->limit(1),
                $this->sortDirection
            );
        } else {
            $query->orderBy($this->sortField, $this->sortDirection);
        }

        $trabajadores = $query->get(); 
    
        $trabajadores->transform(function ($persona) {
            $user = $persona->user;
            
            $persona->estado_sin_usuario = !$user || $user->trashed() || !$user->hasAnyRole(['administrador', 'super_administrador']);
            $persona->estado_en_espera = $user && !$user->trashed() && $user->hasAnyRole(['administrador', 'super_administrador']) && !$user->cambiar_contrasena && $user->created_at->diffInDays(now()) <= 2;
            $persona->estado_expirado = $user && !$user->trashed() && $user->hasAnyRole(['administrador', 'super_administrador']) && !$user->cambiar_contrasena && $user->created_at->diffInDays(now()) > 2;
            
            $persona->estado_activo = !$persona->estado_sin_usuario && !$persona->estado_en_espera && !$persona->estado_expirado;

            $persona->es_super_admin = $user && !$user->trashed() && $user->hasRole('super_administrador');
            $persona->es_usuario_actual = $user && $user->id === Auth::id();
            
            $telefonoPrincipal = $persona->telefono->first();
            
            $persona->telefono_movil = ($telefonoPrincipal && $telefonoPrincipal->prefijo)
                ? '0' . $telefonoPrincipal->prefijo->codigo_operadora . '-' . $telefonoPrincipal->numero 
                : 'No registrado';

            return $persona;
        });

        if ($this->filtroEstatus !== '') {
            $trabajadores = $trabajadores->filter(function ($persona) {
                if ($this->filtroEstatus === 'activo') return $persona->estado_activo;
                if ($this->filtroEstatus === 'en_espera') return $persona->estado_en_espera;
                if ($this->filtroEstatus === 'sin_usuario') return $persona->estado_sin_usuario;
                if ($this->filtroEstatus === 'expirado') return $persona->estado_expirado;
                return true;
            });
        }

        $paginaActual = $this->getPage();

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $trabajadores->forPage($paginaActual, 10),
            $trabajadores->count(),
            10,
            $paginaActual,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        $paginator->onEachSide(0);

        return view('livewire.personas.trabajador.index', [
            'trabajadores' => $paginator
        ])->layout('layouts.app');
    }
}
