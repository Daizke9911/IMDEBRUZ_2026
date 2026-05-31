<div>
    <div class="flex items-center space-x-1 bg-gray-100/50 p-1 rounded-xl w-fit mb-8 border border-gray-200 shadow-sm">
        <a href="{{ route('personas.trabajadores.index') }}" wire:navigate 
        class="flex items-center px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300"
        :class="tema === 'default' || tema === '' ? 'bg-white text-blue-600 shadow-sm' : 'bg-white ' + temas[tema].text + ' shadow-sm'">
            <i class='bx bx-group mr-2 text-lg'></i>
            Trabajadores
        </a>
        
        <a href="{{ route('personas.trabajadores.cargos.index') }}" wire:navigate 
        class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
            <i class='bx bx-briefcase mr-2 text-lg opacity-70'></i>
            Cargos
        </a>
    </div>

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Trabajadores del Sistema</h2>
            <p class="text-sm text-gray-500 mt-1">Gestión del personal directivo de IMDEBRUZ</p>
        </div>
        
        <div class="flex items-center space-x-3">
            <div class="p-4 border-b border-gray-200">
                <div class="flex items-center space-x-4">
                    <div class="flex-1">
                        <label for="search" class="sr-only">Buscar trabajadores</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class='bx bx-search text-gray-400'></i>
                            </div>
                            <input wire:model.live.debounce.300ms="search" type="text" id="search" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-teal-500 focus:border-teal-500 sm:text-sm" placeholder="Buscar por nombre, apellido, cédula o correo...">
                        </div>
                    </div>
                    @if($search)
                        <button wire:click="$set('search', '')" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500">
                            <i class='bx bx-x mr-2'></i>
                            Limpiar
                        </button>
                    @endif
                </div>
            </div>
            <a href="{{ route('personas.trabajadores.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors shadow-sm">
                <i class='bx bx-plus text-xl mr-2'></i>
                Nuevo Trabajador
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-24">

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider">
                    <th class="p-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group rounded-tl-xl" wire:click="sortBy('cedula')">
                        <div class="flex items-center space-x-1">
                                <span>Cédula</span>
                                <span class="text-gray-400 group-hover:text-gray-600">
                                    @if($sortField === 'cedula')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base'></i>
                                    @else
                                        <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="p-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group" wire:click="sortBy('nombre')">
                            <div class="flex items-center space-x-1">
                                <span>Nombre y Apellido</span>
                                <span class="text-gray-400 group-hover:text-gray-600">
                                    @if($sortField === 'nombre')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base'></i>
                                    @else
                                        <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="p-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group" wire:click="sortBy('telefono')">
                            <div class="flex items-center space-x-1">
                                <span>Teléfono</span>
                                <span class="text-gray-400 group-hover:text-gray-600">
                                    @if($sortField === 'telefono')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base'></i>
                                    @else
                                        <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="p-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group" wire:click="sortBy('cargo')">
                            <div class="flex items-center space-x-1">
                                <span>Cargo</span>
                                <span class="text-gray-400 group-hover:text-gray-600">
                                    @if($sortField === 'cargo')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base'></i>
                                    @else
                                        <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="p-2 font-semibold min-w-[140px]">
                            <select wire:model.live="filtroEstatus" class="block w-full border-gray-300 rounded-md text-xs bg-white focus:ring-teal-500 focus:border-teal-500 py-1.5 pl-2 pr-8 font-semibold uppercase tracking-wider text-gray-500 shadow-sm cursor-pointer hover:bg-gray-50 transition-colors">
                                <option value="">Todos los Estatus</option>
                                <option value="activo">Usuario Activo</option>
                                <option value="en_espera">En Espera</option>
                                <option value="sin_usuario">Sin Usuario</option>
                                <option value="expirado">Expirado</option>
                            </select>
                        </th>
                    <th class="p-4 font-semibold text-center rounded-tr-xl">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($trabajadores as $trabajador)
                        <tr class="hover:bg-slate-50 transition-colors">
                            
                            <td class="p-4 text-gray-700 font-medium">
                                <div class="flex items-center space-x-2">
                                    <span>{{ strtoupper($trabajador->nacionalidad->nombre_nacionalidad)}}-{{ $trabajador->cedula }}</span>
                                </div> 
                            </td>
                            
                            <td class="p-4 text-gray-900">
                                {{ $trabajador->nombre }} {{ $trabajador->apellido }}
                            </td>

                            <td class="p-4 text-gray-600">
                                {{ $trabajador->telefono_movil ?? 'No registrado' }}
                            </td>

                            <td class="p-4 text-gray-600">
                                {{ ucfirst(($trabajador->trabajador->cargo->nombre_cargo) ?? 'No registrado') }}
                            </td>
                            
                            <td class="p-4 text-gray-600">
                                @if($trabajador->estado_sin_usuario)
                                    <div class="relative group px-2 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-slate-100 text-slate-700 border border-slate-200">
                                        <p><i class='bx bx-user-x mr-1'></i> Sin Usuario</p>
                                        <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2 bg-slate-800 text-white text-xs rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10 text-center shadow-lg pointer-events-none">
                                            No tiene acceso administrativo al sistema.
                                        </div>
                                    </div>
                                    
                                @elseif($trabajador->estado_en_espera) 
                                    <div class="relative group px-2 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                                        <p><i class='bx bx-time-five mr-1'></i> En Espera</p>
                                        <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2 bg-slate-800 text-white text-xs rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10 text-center shadow-lg pointer-events-none">
                                            El usuario debe ingresar y cambiar su contraseña. Tiene 48 horas de vigencia.
                                        </div>
                                    </div>
                                    
                                @elseif($trabajador->estado_expirado)
                                    <div class="relative group px-2 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 border border-red-200">
                                        <p><i class='bx bx-block mr-1'></i> Expirado</p>
                                        <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2 bg-slate-800 text-white text-xs rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10 text-center shadow-lg pointer-events-none">
                                            Pasaron más de 2 días sin que el usuario cambiara su contraseña. Debe regenerar el acceso.
                                        </div>
                                    </div>
                                    
                                @else
                                    <div class="relative group px-2 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">
                                        <p><i class='bx bx-check-shield mr-1'></i> Usuario Activo</p>
                                        <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2 bg-slate-800 text-white text-xs rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10 text-center shadow-lg pointer-events-none">
                                            Trabajador con cuenta activa.
                                        </div>
                                    </div>
                                @endif
                            </td>
                            
                            <td class="p-4">
                                @if($trabajador->es_super_admin && !$trabajador->es_usuario_actual)
                                    <div class="flex justify-center">
                                        <span class="px-3 py-1.5 bg-purple-50 text-purple-700 text-xs font-bold rounded-lg border border-purple-200 flex items-center shadow-sm cursor-not-allowed" title="Nivel de acceso máximo. Acciones bloqueadas por seguridad.">
                                            <i class='bx bx-shield-quarter mr-1 text-lg'></i> Super Admin
                                        </span>
                                    </div>
                                @else
                                    
                                    <div class="flex items-center justify-center space-x-3">
                                        <a href="{{ route('personas.trabajadores.show', $trabajador->id) }}" wire:navigate class="text-slate-500 hover:text-slate-800 transition-colors p-1" title="Ver Detalles">
                                            <i class='bx bx-show text-xl'></i>
                                        </a>
                                        
                                        <button wire:click="$dispatch('editar-trabajador', { id: {{ $trabajador->id }} })" class="text-blue-500 hover:text-blue-700 transition-colors p-1" title="Editar Trabajador">
                                            <i class='bx bx-edit text-xl'></i>
                                        </button>
                                        
                                        @if($trabajador->es_usuario_actual)
                                            <span class="px-2 py-1 bg-teal-50 text-teal-700 text-xs font-bold rounded border border-teal-200 cursor-default flex items-center" title="Esta es tu sesión actual. No puedes revocar tus propios accesos desde aquí.">
                                                <i class='bx bx-user-pin mr-1'></i> Tú
                                            </span>
                                        @else
                                            
                                            <div x-data="{ open: false }" class="relative inline-block text-left">
                                                <button @click="open = !open" @click.outside="open = false" 
                                                    class="inline-flex items-center justify-center p-1 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-200 transition-colors">
                                                    <i class='bx bx-chevron-down text-lg text-slate-500' :class="{'rotate-180': open, 'rotate-0': !open}" style="transition: transform 0.2s;"></i>
                                                </button>

                                                <div x-show="open" style="display: none;"
                                                    x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
                                                    x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95"
                                                    class="absolute right-0 z-20 w-48 mt-2 origin-top-right bg-white border border-slate-100 rounded-lg shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                                    
                                                    <div class="py-1">
                                                        @if($trabajador->estado_sin_usuario)
                                                            <button wire:click="confirmarRegenerarAcceso({{ $trabajador->id }}, '{{ $trabajador->nombre }} {{ $trabajador->apellido }}', 'crear')"
                                                                @click="open = false" class="flex items-center w-full px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 transition-colors text-left">
                                                                <i class='bx bx-user-plus mr-2 text-lg'></i> Habilitar Acceso
                                                            </button>

                                                        @elseif($trabajador->estado_en_espera)
                                                            <button wire:click="confirmarEliminacionCuenta({{ $trabajador->id }})"
                                                                @click="open = false" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors text-left">
                                                                <i class='bx bx-x-circle mr-2 text-lg'></i> Cancelar Solicitud
                                                            </button>

                                                        @elseif($trabajador->estado_expirado)
                                                            <button wire:click="confirmarRegenerarAcceso({{ $trabajador->id }}, '{{ $trabajador->nombre }} {{ $trabajador->apellido }}', 'restaurar')"
                                                                @click="open = false" class="flex items-center w-full px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 transition-colors text-left">
                                                                <i class='bx bx-refresh mr-2 text-lg'></i> Regenerar Acceso
                                                            </button>
                                                            <button wire:click="confirmarEliminacionCuenta({{ $trabajador->id }})"
                                                                @click="open = false" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors text-left">
                                                                <i class='bx bx-trash mr-2 text-lg'></i> Revocar Cuenta
                                                            </button>

                                                        @else
                                                            <button wire:click="confirmarEliminacionCuenta({{ $trabajador->id }})"
                                                                @click="open = false" class="flex items-center w-full px-4 py-2 text-sm text-amber-600 hover:bg-amber-50 transition-colors text-left">
                                                                <i class='bx bx-user-x mr-2 text-lg'></i> Revocar Acceso
                                                            </button>
                                                        @endif
                                                        
                                                        <hr class="border-slate-100 my-1">

                                                        <button wire:click="confirmarEliminacion({{ $trabajador->id }})"
                                                            @click="open = false" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors text-left">
                                                            <i class='bx bx-trash mr-2 text-lg'></i> Eliminar Trabajador
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class='bx bx-group text-5xl mb-3 text-teal-200'></i>
                                    <p class="text-lg font-medium text-gray-700">No hay trabajadores registrados</p>
                                    <p class="text-sm mt-1">Haz clic en "Nuevo Trabajador" para comenzar.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        
        @if($trabajadores->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50 rounded-b-xl">
                {{ $trabajadores->links() }}
            </div>
        @endif

    </div>

    <livewire:personas.trabajador.edit />

    <div x-data="{ open: @entangle('modalEliminar') }" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        
        <div x-show="open" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                    
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-error text-2xl text-red-600'></i>
                            </div>
                            
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title">{{$tipoModalEliminar === 'cuenta' ? 'Eliminar Cuenta' : 'Eliminar Trabajador'}} {{ $nombreTrabajadorAEliminar }}</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        {{$mensajeModalEliminar}} <br><br> <span class="font-bold text-red-600">Esta acción no se puede deshacer.</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button wire:click="eliminarRedirect" type="button" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="eliminarRedirect">Sí, eliminar</span>
                            <span wire:loading wire:target="eliminarRedirect"><i class='bx bx-loader-alt animate-spin mr-2'></i> Eliminando...</span>
                        </button>
                        <button wire:click="$set('modalEliminar', false)" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                            Cancelar
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- MODAL PARA OTORGAR / REGENERAR ACCESO --}}
    <div x-data="{ open: @entangle('modalRegenerar') }" x-show="open" class="relative z-50" aria-labelledby="modal-title-acceso" role="dialog" aria-modal="true" style="display: none;">
        
        <div x-show="open"  
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-blue-100">
                    
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-key text-2xl text-blue-600'></i>
                            </div>
                            
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title-acceso">
                                    {{ $tipoModalRegenerar === 'crear' ? 'Crear Acceso para' : 'Restaurar Acceso de' }} {{ $nombreTrabajadorARegenerar }}
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        ¿Estás seguro de que deseas {{ $tipoModalRegenerar === 'crear' ? 'generar' : 'restaurar' }} las credenciales de acceso al sistema para este trabajador? 
                                        <br><br> 
                                        <span class="font-medium text-blue-700 bg-blue-50 px-2 py-1 rounded-md inline-block">
                                            <i class='bx bx-info-circle mr-1'></i> Su contraseña temporal será su número de cédula.
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button wire:click="ejecutarRegenerarAcceso" type="button" class="inline-flex w-full justify-center rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 sm:ml-3 sm:w-auto transition-colors" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="ejecutarRegenerarAcceso">
                                {{ $tipoModalRegenerar === 'crear' ? 'Sí, crear acceso' : 'Sí, restaurar cuenta' }}
                            </span>
                            <span wire:loading wire:target="ejecutarRegenerarAcceso">
                                <i class='bx bx-loader-alt animate-spin mr-2'></i> Procesando...
                            </span>
                        </button>
                        <button wire:click="$set('modalRegenerar', false)" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                            Cancelar
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        /* Animación pura en CSS para la barra de progreso */
        .animate-consume {
            animation: consume 8s linear forwards;
        }
        
        @keyframes consume {
            0% { width: 100%; }
            100% { width: 0%; }
        }
    </style>

    <div x-data="{
            alertas: [],
            agregarAlerta(mensaje, undo_id) {
                const id = Date.now();
                this.alertas.push({ id, mensaje, undo_id });
                
                // Auto-eliminar después de 8 segundos exactos (lo que dura la barra)
                setTimeout(() => { this.eliminarAlerta(id) }, 8000);
            },
            eliminarAlerta(id) {
                this.alertas = this.alertas.filter(a => a.id !== id);
            }
        }"
        @trabajador-eliminado.window="agregarAlerta($event.detail.mensaje, $event.detail.undo_id)"
        class="fixed bottom-6 right-6 z-[9999] flex flex-col gap-3 pointer-events-none">

        <template x-for="alerta in alertas" :key="alerta.id">
            <div x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-6"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90"
                class="relative overflow-hidden bg-emerald-500 border-emerald-700 text-slate-100 px-6 py-4 rounded-xl shadow-2xl flex items-center space-x-4 pointer-events-auto min-w-[300px] max-w-md">
                
                <div class="absolute bottom-0 left-0 h-1.5 bg-slate-700 w-full">
                    <div class="h-full bg-teal-400 animate-consume shadow-[0_0_10px_rgba(45,212,191,0.5)]"></div>
                </div>

                <div class="flex-shrink-0">
                    <i class='bx bx-check-circle text-3xl text-slate-100'></i>
                </div>

                <div class="flex-1 flex flex-col pt-1 pb-2">
                    <span class="font-medium text-white" x-text="alerta.mensaje"></span>
                    
                    <button @click="$wire.restaurarTrabajador(alerta.undo_id); eliminarAlerta(alerta.id)" 
                            class="mt-2 w-fit text-xs font-bold uppercase tracking-widest text-slate-100 hover:text-teal-300 transition-colors flex items-center focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-1 focus:ring-offset-slate-800 rounded px-1 -ml-1">
                        <i class='bx bx-undo mr-1.5 text-base'></i> Deshacer acción
                    </button>
                </div>

                <button @click="eliminarAlerta(alerta.id)" class="text-slate-100/80 hover:text-white transition-colors self-start -mt-2 -mr-2 p-1 focus:outline-none">
                    <i class='bx bx-x text-2xl'></i>
                </button>
            </div>
        </template>
    </div>

</div>