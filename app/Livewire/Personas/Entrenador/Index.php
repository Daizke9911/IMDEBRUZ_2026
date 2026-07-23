<?php

namespace App\Livewire\Personas\Entrenador;

use App\Models\Entrenador;
use App\Models\Persona;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Hash;

class Index extends Component
{
    use WithPagination;

    public $modalEliminar = false;
    public $entrenadorAEliminar = null;
    public $nombreEntrenadorAEliminar = null;
    public $mensajeEliminacion = null;
    public $tipoModalEliminar = null; //  'entrenador' o 'cuenta'

    public $modalRegenerar = false;
    public $entrenadorARegenerarId = null;
    public $nombreEntrenadorARegenerar = '';
    public $tipoModalRegenerar = 'crear'; 

    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';
    public $filtroEstatus = '';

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
        $this->entrenadorAEliminar = $persona->id;
        $this->nombreEntrenadorAEliminar = $persona->nombre . ' ' . $persona->apellido;
        $this->mensajeEliminacion ='¿Estás completamente seguro de que deseas eliminar a este entrenador? Esta acción borrará todas sus credenciales de acceso y datos personales del sistema.';
        $this->tipoModalEliminar = 'entrenador';
        $this->modalEliminar = true;
    }

    public function confirmarEliminacionCuenta($id)
    {
        $persona = Persona::findOrFail($id);
        $this->entrenadorAEliminar = $persona->id;
        $this->nombreEntrenadorAEliminar = $persona->nombre . ' ' . $persona->apellido;
        $this->mensajeEliminacion = '¿Estás seguro de que deseas revocar el acceso a este entrenador? Su expediente se mantendrá intacto.';
        $this->tipoModalEliminar = 'cuenta';
        $this->modalEliminar = true;
    }
    //EJECUTAR ELIMINACION SEGUN EL TIPO DE MODAL
    public function eliminarRedirect()
    {
        if ($this->tipoModalEliminar === 'entrenador') {
            $this->eliminar();
        } elseif ($this->tipoModalEliminar === 'cuenta') {
            $this->eliminarCuenta();
        }
    }

    protected function eliminar()
    {
        $persona = Persona::with(['user.roles', 'entrenador'])->findOrFail($this->entrenadorAEliminar);

        if ($persona->entrenador) {
            $persona->entrenador->delete();
        }

        $mensajeExito = 'Entrenador eliminado correctamente.';

        if ($persona->user) {
            $persona->user->removeRole('entrenador');

            if ($persona->user->roles()->count() === 0) {
                $persona->user->delete();
                $persona->telefono()->delete();
                $persona->delete();
                $mensajeExito = 'Entrenador y todos sus accesos han sido eliminados por completo del sistema.';
            } else {
                $rolesRestantes = $persona->user->roles->pluck('name')->implode(', ');
                $mensajeExito = "Perfil de entrenador eliminado. El usuario sigue activo en el sistema con el rol de: {$rolesRestantes}.";
            }
        } else {
            $persona->delete();
        }

        $this->cerrarModalEliminar();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: $mensajeExito);
    }

    protected function eliminarCuenta()
    {
        $persona = Persona::with(['user.roles', 'entrenador'])->findOrFail($this->entrenadorAEliminar);

        if (!$persona->user) {
            $this->dispatch('mostrar-alerta', tipo: 'warning', mensaje: 'Este entrenador no tiene cuenta activa.');
            return;
        }

        $persona->user->removeRole('entrenador');

        if ($persona->user->roles()->count() === 0) {
            $persona->user->delete();
            $mensajeExito = 'Acceso revocado. El expediente del entrenador se mantiene intacto.';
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
        $this->entrenadorAEliminar = null;
        $this->nombreEntrenadorAEliminar = null;
        $this->mensajeEliminacion = null;
        $this->tipoModalEliminar = null;
    }

    // --- MÉTODOS DEL MODAL DE ACCESO ---
    public function confirmarRegenerarAcceso($personaId, $nombreCompleto, $tipoAccion)
    {
        $this->entrenadorARegenerarId = $personaId;
        $this->nombreEntrenadorARegenerar = $nombreCompleto;
        $this->tipoModalRegenerar = $tipoAccion; 
        $this->modalRegenerar = true;
    }

    public function ejecutarRegenerarAcceso()
    {
        $this->regenerarAcceso($this->entrenadorARegenerarId);
        $this->modalRegenerar = false;
        $this->entrenadorARegenerarId = null;
        $this->nombreEntrenadorARegenerar = '';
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

            $user->assignRole('entrenador');

            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acceso creado exitosamente. La contraseña temporal es la cédula del entrenador.');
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

            if (!$user->hasRole('entrenador')) {
                $user->assignRole('entrenador');
            }

            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: $mensaje);
            return;
        }

        // 3. ASIGNAR ROL A USUARIO EXISTENTE (Administrador / Atleta)
        if (!$user->hasRole('entrenador')) {
            
            $user->assignRole('entrenador');
            
            if ($user->hasAnyRole(['super_administrador', 'administrador', 'atleta'])) {
                
                if ($user->cambiar_contrasena) {
                    $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acceso de entrenador otorgado. Mantendrá su misma contraseña.');
                } else {
                    $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acceso de entrenador otorgado. El usuario aún está en espera de cambiar su contraseña temporal.');
                }
                
            } else {
                $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Se le ha otorgado el rol de entrenador.');
            }
            
        } else {
            $this->dispatch('mostrar-alerta', tipo: 'info', mensaje: 'El entrenador ya tiene su acceso activo en el sistema.');
        }
    }

    public function generarReporte()
    {
        $query = Persona::with([
                'telefono.prefijo', 
                'nacionalidad', 
                'genero', 
                'comunidad',
                'entrenador.disciplina', 
                'user' => function ($query) {
                    $query->withTrashed(); 
                }
            ])
            ->has('entrenador');

        if ($this->search) {
            $termino = strtolower($this->search);
            $query->where(function ($q) use ($termino) {
                $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%'])
                  ->orWhereRaw('LOWER(apellido) LIKE ?', ['%' . $termino . '%'])
                  ->orWhere('cedula', 'like', '%' . $this->search . '%')
                  ->orWhereHas('entrenador.disciplina', function ($disciplinaQuery) use ($termino) {
                      $disciplinaQuery->whereRaw('LOWER(nombre_disciplina) LIKE ?', ['%' . $termino . '%']);
                  });
            });
        }

        if ($this->sortField === 'disciplina') {
            $query->orderBy(
                \App\Models\Disciplina::select('nombre_disciplina')
                    ->join('entrenadores', 'disciplinas.id', '=', 'entrenadores.disciplina_id')
                    ->whereColumn('entrenadores.persona_id', 'personas.id')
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

        $entrenadores = $query->get();

        $entrenadores->transform(function ($persona) {
            $user = $persona->user;
            
            $persona->estado_sin_usuario = !$user || $user->trashed() || !$user->hasAnyRole('entrenador');
            $persona->estado_en_espera = $user && !$user->trashed() && $user->hasAnyRole('entrenador') && !$user->cambiar_contrasena && $user->created_at->diffInDays(now()) <= 2;
            $persona->estado_expirado = $user && !$user->trashed() && $user->hasAnyRole('entrenador') && !$user->cambiar_contrasena && $user->created_at->diffInDays(now()) > 2;
            $persona->estado_activo = !$persona->estado_sin_usuario && !$persona->estado_en_espera && !$persona->estado_expirado;

            $telefonoPrincipal = $persona->telefono->first();
            $persona->telefono_movil = ($telefonoPrincipal && $telefonoPrincipal->prefijo)
                ? '0' . $telefonoPrincipal->prefijo->codigo_operadora . '-' . $telefonoPrincipal->numero 
                : 'No registrado';
                
            return $persona;
        });

        if ($this->filtroEstatus !== '') {
            $entrenadores = $entrenadores->filter(function ($persona) {
                if ($this->filtroEstatus === 'activo') return $persona->estado_activo;
                if ($this->filtroEstatus === 'en_espera') return $persona->estado_en_espera;
                if ($this->filtroEstatus === 'sin_usuario') return $persona->estado_sin_usuario;
                if ($this->filtroEstatus === 'expirado') return $persona->estado_expirado;
                return true;
            });
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.entrenadorPDFGeneral', [
            'entrenadores' => $entrenadores,
            'fecha_reporte' => now()->format('d/m/Y h:i A')
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Directorio_Entrenadores_' . now()->format('d_m_Y') . '.pdf');
    }

    public function render()
    {
        $query = Persona::with([
                'telefono.prefijo', 
                'nacionalidad', 
                'genero', 
                'entrenador.disciplina', 
                'user' => function ($query) {
                    $query->withTrashed(); 
                }
            ])
            ->has('entrenador');

        // Búsqueda de texto
        if ($this->search) {
            $termino = strtolower($this->search);
            $query->where(function ($q) use ($termino) {
                $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%'])
                  ->orWhereRaw('LOWER(apellido) LIKE ?', ['%' . $termino . '%'])
                  ->orWhere('cedula', 'like', '%' . $this->search . '%')
                  ->orWhereHas('entrenador.disciplina', function ($disciplinaQuery) use ($termino) {
                      $disciplinaQuery->whereRaw('LOWER(nombre_disciplina) LIKE ?', ['%' . $termino . '%']);
                  });
            });
        }

        // Ordenamiento
        if ($this->sortField === 'disciplina') {
            $query->orderBy(
                \App\Models\Disciplina::select('nombre_disciplina')
                    ->join('entrenadores', 'disciplinas.id', '=', 'entrenadores.disciplina_id')
                    ->whereColumn('entrenadores.persona_id', 'personas.id')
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

        $entrenadores = $query->get();

        // Transformación y cálculo de estatus
        $entrenadores->transform(function ($persona) {
            $camposRequeridos = ['experiencia_anios', 'fecha_ingreso', 'certificaciones']; 
            $perfilIncompleto = false;
            
            if ($persona->entrenador) {
                foreach ($camposRequeridos as $campo) {
                    if (empty($persona->entrenador->{$campo})) {
                        $perfilIncompleto = true;
                        break;
                    }
                }
            }
            $persona->perfil_incompleto = $perfilIncompleto;
            $user = $persona->user;
            
            $persona->estado_sin_usuario = !$user || $user->trashed() || !$user->hasAnyRole('entrenador');
            $persona->estado_en_espera = $user && !$user->trashed() && $user->hasAnyRole('entrenador') && !$user->cambiar_contrasena && $user->created_at->diffInDays(now()) <= 2;
            $persona->estado_expirado = $user && !$user->trashed() && $user->hasAnyRole('entrenador') && !$user->cambiar_contrasena && $user->created_at->diffInDays(now()) > 2;
            $persona->estado_activo = !$persona->estado_sin_usuario && !$persona->estado_en_espera && !$persona->estado_expirado;

            $telefonoPrincipal = $persona->telefono->first();
            
            $persona->telefono_movil = ($telefonoPrincipal && $telefonoPrincipal->prefijo)
                ? '0' . $telefonoPrincipal->prefijo->codigo_operadora . '-' . $telefonoPrincipal->numero 
                : 'No registrado';
                
            return $persona;
        });

        // Filtrado por Estatus
        if ($this->filtroEstatus !== '') {
            $entrenadores = $entrenadores->filter(function ($persona) {
                if ($this->filtroEstatus === 'activo') return $persona->estado_activo;
                if ($this->filtroEstatus === 'en_espera') return $persona->estado_en_espera;
                if ($this->filtroEstatus === 'sin_usuario') return $persona->estado_sin_usuario;
                if ($this->filtroEstatus === 'expirado') return $persona->estado_expirado;
                return true;
            });
        }

        $paginaActual = $this->getPage();
        
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $entrenadores->forPage($paginaActual, 10),
            $entrenadores->count(),
            10,
            $paginaActual,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        $paginator->onEachSide(0);
        
        return view('livewire.personas.entrenador.index', [ 
            'entrenadores' => $paginator
        ])->layout('layouts.app');
    }
}