<div x-data="{ showHelp: false }">
    
    {{-- FILA SUPERIOR: TÍTULO Y BOTONES DE ACCIÓN --}}
    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Atletas del Sistema</h2>
            <p class="text-sm text-gray-500 mt-1">Gestión del padrón deportivo de <strong>IMDEBRUZ</strong></p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="flex items-center gap-2">
                {{-- BOTÓN REPORTE PDF --}}
                <button wire:click="generarReporte" wire:loading.attr="disabled" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm w-full sm:w-auto font-medium">
                    <span wire:loading.remove wire:target="generarReporte" class="flex items-center">
                        <i class='bx bxs-file-pdf text-xl md:mr-2'></i>
                        <span class="whitespace-nowrap max-md:hidden">Reporte</span>
                    </span>
                    <span wire:loading wire:target="generarReporte" class="flex items-center">
                        <i class='bx bx-loader-alt animate-spin text-xl md:mr-2'></i>
                        <span class="whitespace-nowrap max-md:hidden">Generando...</span>
                    </span>
                </button>

                {{-- BOTÓN NUEVO ATLETA --}}
                <a href="{{ route('personas.atletas.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm w-full sm:w-auto font-medium" wire:navigate>
                    <i class='bx bx-plus text-xl mr-2'></i>
                    <span class="whitespace-nowrap max-md:hidden">Nuevo Atleta</span>
                </a>

                {{-- BOTÓN DE AYUDA --}}
                <button @click="showHelp = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                    <i class='bx bx-info-circle text-xl p-1'></i>
                </button>
            </div>
        </div>
    </div>

    {{-- FILA INFERIOR: PESTAÑAS (PILLS) Y BUSCADOR --}}
    <div class="block lg:flex justify-between">
        
        {{-- PESTAÑAS --}}
        <div class="grid sm:flex max-sm:grid-cols-1 flex-wrap items-center gap-1 bg-gray-100/50 p-1 rounded-xl w-full sm:w-fit mb-4 border border-gray-200 shadow-sm">
            <a href="{{ route('personas.atletas.index') }}" wire:navigate 
            class="flex items-center px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300"
            :class="tema === 'default' || tema === '' ? 'bg-white text-blue-600 shadow-sm' : 'bg-white ' + temas[tema].text + ' shadow-sm'">
                <i class='bx bx-group mr-2 text-lg'></i> Atletas
            </a>
            
            <a href="{{ route('personas.atletas.estadisticas') }}" wire:navigate 
            class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
                <i class='bx bx-pie-chart mr-2 text-lg opacity-70'></i> Estadísticas
            </a>
        </div>
        
        {{-- BUSCADOR --}}
        <div class="p-0 lg:p-4 max-lg:mb-2 lg:border-b border-gray-200 w-full sm:w-96">
            <div class="flex items-center space-x-2 w-full">
                <div class="flex-1 w-full relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class='bx bx-search text-gray-400'></i>
                    </div>
                    <input wire:model.live.debounce.300ms="search" type="text" id="search" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-teal-500 focus:border-teal-500 sm:text-sm" placeholder="Buscar por nombre, cédula o disciplina...">
                </div>
                @if($search)
                    <button wire:click="$set('search', '')" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                        <i class='bx bx-x sm:mr-2'></i><span class="hidden sm:inline">Limpiar</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div class="block lg:hidden mb-4">
        <select wire:model.live="filtroEstatus" class="block w-full border-gray-300 rounded-lg text-sm bg-white focus:ring-teal-500 focus:border-teal-500 py-2.5 pl-3 pr-10 font-semibold uppercase tracking-wider text-gray-600 shadow-sm cursor-pointer hover:bg-gray-50 transition-colors">
            <option value="">Todos los Estatus</option>
            <option value="activo">Usuario Activo</option>
            <option value="en_espera">En Espera</option>
            <option value="sin_usuario">Sin Usuario</option>
            <option value="expirado">Expirado</option>
        </select>
    </div>

    <x-tabla>
        <x-slot name="head">
            <x-tabla.heading sortable wire:click="sortBy('cedula')" :direction="$sortField === 'cedula' ? $sortDirection : null" class="rounded-tl-xl">
                Cédula
            </x-tabla.heading>
            
            <x-tabla.heading sortable wire:click="sortBy('nombre')" :direction="$sortField === 'nombre' ? $sortDirection : null">
                Nombre y Apellido
            </x-tabla.heading>

            <x-tabla.heading sortable wire:click="sortBy('edad')" :direction="$sortField === 'edad' ? $sortDirection : null">
                Edad
            </x-tabla.heading>
            
            <x-tabla.heading sortable wire:click="sortBy('disciplinas')" :direction="$sortField === 'disciplinas' ? $sortDirection : null">
                Disciplina
            </x-tabla.heading>
            
            <x-tabla.heading class="min-w-[140px] !p-2">
                <select wire:model.live="filtroEstatus" class="block w-full border-gray-300 rounded-md text-xs bg-white focus:ring-teal-500 focus:border-teal-500 py-1.5 pl-2 pr-8 font-semibold uppercase tracking-wider text-gray-500 shadow-sm cursor-pointer hover:bg-gray-50 transition-colors">
                    <option value="">Todos los Estatus</option>
                    <option value="activo">Usuario Activo</option>
                    <option value="en_espera">En Espera</option>
                    <option value="sin_usuario">Sin Usuario</option>
                    <option value="expirado">Expirado</option>
                </select>
            </x-tabla.heading>

            <x-tabla.heading class="text-center rounded-tr-xl">
                Acciones
            </x-tabla.heading>
        </x-slot>

        @forelse($atletas as $atleta)
            <x-tabla.row>
                
                <x-tabla.cell mobileLabel="Cédula">
                    <div class="text-gray-700 font-medium whitespace-nowrap lg:whitespace-normal flex justify-end lg:justify-start">
                        @if($atleta->cedula)
                            <span>{{ strtoupper($atleta->nacionalidad->nombre_nacionalidad ?? '') }}-{{ $atleta->cedula }}</span>
                        @else
                            <span class="text-gray-400 italic">Sin cédula</span>
                        @endif
                    </div>
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Nombre">
                    <span class="text-gray-900 font-medium lg:font-normal">{{ $atleta->nombre }} {{ $atleta->apellido }}</span>
                </x-tabla.cell>

                <x-tabla.cell mobileLabel="Edad">
                    <span class="text-gray-600">{{ $atleta->edad }} años</span>
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Disciplina">
                    <div class="flex flex-wrap gap-1 justify-end lg:justify-start">
                        @foreach($atleta->atleta->disciplinas as $disciplina)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-blue-100 text-blue-800 border border-blue-200 shadow-sm">
                                {{ ucfirst($disciplina->nombre_disciplina) }}
                            </span>
                        @endforeach
                    </div>
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Estatus">
                    @if(!$atleta->es_mayor_12)
                        <div class="relative group inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-slate-100 text-slate-500 border border-slate-200 px-2 py-1 md:py-0">
                            <p><i class='bx bx-child mr-1'></i> Menor ({{$atleta->edad}})</p>
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2 bg-slate-800 text-white text-xs rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10 text-center shadow-lg pointer-events-none">
                                Por políticas del sistema, los menores de 12 años no tienen acceso al sistema.
                            </div>
                        </div>
                    @elseif($atleta->estado_sin_usuario)
                        <div class="relative group px-2 py-1 lg:py-0 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-slate-100 text-slate-700 border border-slate-200">
                            <p><i class='bx bx-user-x mr-1'></i> Sin Usuario</p>
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2 bg-slate-800 text-white text-xs rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10 text-center shadow-lg pointer-events-none">
                                No tiene acceso como atleta al sistema.
                            </div>
                        </div>
                    @elseif($atleta->estado_en_espera) 
                        <div class="relative group px-2 py-1 lg:py-0 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                            <p><i class='bx bx-time-five mr-1'></i> En Espera</p>
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2 bg-slate-800 text-white text-xs rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10 text-center shadow-lg pointer-events-none">
                                El usuario debe ingresar y cambiar su contraseña. Tiene 48h de vigencia.
                            </div>
                        </div>
                    @elseif($atleta->estado_expirado)
                        <div class="relative group px-2 py-1 lg:py-0 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 border border-red-200">
                            <p><i class='bx bx-block mr-1'></i> Expirado</p>
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2 bg-slate-800 text-white text-xs rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10 text-center shadow-lg pointer-events-none">
                                Vigencia de 48h terminada sin cambios. Debe regenerar el acceso.
                            </div>
                        </div>
                    @else
                        <div class="relative group px-2 py-1 lg:py-0 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">
                            <p><i class='bx bx-check-shield mr-1'></i> Activo</p>
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2 bg-slate-800 text-white text-xs rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10 text-center shadow-lg pointer-events-none">
                                Atleta con cuenta activa.
                            </div>
                        </div>
                    @endif
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Acciones" isActions>
                    <div class="flex items-center justify-end lg:justify-center space-x-3">
                        <a href="{{ route('personas.atletas.show', $atleta->id) }}" wire:navigate class="text-slate-500 hover:text-slate-800 transition-colors p-1 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Ver Detalles">
                            <i class='bx bx-show text-xl'></i>
                        </a>
                        <button wire:click="$dispatch('editar-atleta', { id: {{ $atleta->id }} })" class="text-blue-500 hover:text-blue-700 transition-colors p-1 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Editar Atleta">
                            <i class='bx bx-edit text-xl'></i>
                        </button>
                        
                        <div x-data="{ open: false }" class="relative inline-block text-left">
                            <button @click="open = !open" @click.outside="open = false" 
                                class="inline-flex items-center justify-center p-1 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-200 transition-colors shadow-sm lg:shadow-none">
                                <i class='bx bx-chevron-down text-lg text-slate-500' :class="{'rotate-180': open, 'rotate-0': !open}" style="transition: transform 0.2s;"></i>
                            </button>

                            <div x-show="open" style="display: none;"
                                x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute right-0 bottom-full mb-2 lg:bottom-auto lg:mt-2 z-20 w-48 origin-bottom-right lg:origin-top-right bg-white border border-slate-100 rounded-lg shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                
                                <div class="py-1">
                                    @if($atleta->es_mayor_12)
                                        @if($atleta->estado_sin_usuario)
                                            <button wire:click="confirmarRegenerarAcceso({{ $atleta->id }}, '{{ $atleta->nombre }} {{ $atleta->apellido }}', 'crear')"
                                                @click="open = false" class="flex items-center w-full px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 transition-colors text-left">
                                                <i class='bx bx-user-plus mr-2 text-lg'></i> Habilitar Acceso
                                            </button>
                                        @elseif($atleta->estado_en_espera)
                                            <button wire:click="confirmarEliminacionCuenta({{ $atleta->id }})"
                                                @click="open = false" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors text-left">
                                                <i class='bx bx-x-circle mr-2 text-lg'></i> Cancelar Solicitud
                                            </button>
                                        @elseif($atleta->estado_expirado)
                                            <button wire:click="confirmarRegenerarAcceso({{ $atleta->id }}, '{{ $atleta->nombre }} {{ $atleta->apellido }}', 'restaurar')"
                                                @click="open = false" class="flex items-center w-full px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 transition-colors text-left">
                                                <i class='bx bx-refresh mr-2 text-lg'></i> Regenerar Acceso
                                            </button>
                                            <button wire:click="confirmarEliminacionCuenta({{ $atleta->id }})"
                                                @click="open = false" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors text-left">
                                                <i class='bx bx-trash mr-2 text-lg'></i> Revocar Cuenta
                                            </button>
                                        @else
                                            <button wire:click="confirmarEliminacionCuenta({{ $atleta->id }})"
                                                @click="open = false" class="flex items-center w-full px-4 py-2 text-sm text-amber-600 hover:bg-amber-50 transition-colors text-left">
                                                <i class='bx bx-user-x mr-2 text-lg'></i> Revocar Acceso
                                            </button>
                                        @endif
                                        <hr class="border-slate-100 my-1">
                                    @endif

                                    <button wire:click="confirmarEliminacion({{ $atleta->id }})"
                                        @click="open = false" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 text-left">
                                        <i class='bx bx-trash mr-2 text-lg'></i> Eliminar Atleta
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </x-tabla.cell>
            </x-tabla.row>
        @empty
            <x-tabla.row>
                {{-- AQUÍ ESTÁ LA CORRECCIÓN DEL COLSPAN Y EL EMPTY STATE NATIVO PARA 6 COLUMNAS --}}
                <td colspan="6" class="p-12 block lg:table-cell text-center text-gray-500 border-none">
                    <div class="flex flex-col items-center justify-center w-full">
                        <i class='bx bx-group text-5xl mb-3 text-teal-200'></i>
                        <p class="text-lg font-medium text-gray-700">No hay atletas registrados</p>
                        <p class="text-sm mt-1">Haz clic en "Nuevo Atleta" para comenzar.</p>
                    </div>
                </td>
            </x-tabla.row>
        @endforelse

        @if($atletas->hasPages())
            <x-slot name="pagination">
                {{ $atletas->links() }}
            </x-slot>
        @endif
    </x-tabla>

    <div x-show="showHelp" @keydown.escape.window="showHelp = false"
         class="relative z-[60]" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true" 
         style="display: none;">
        
        <div x-show="showHelp" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="showHelp = false"
             class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="showHelp" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-teal-100 p-2 rounded-lg">
                                <i class='bx bx-info-circle text-2xl text-teal-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía del Módulo de Atletas</h3>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button @click="showHelp = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                                <i class='bx bx-x text-3xl'></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto">
                        <div class="space-y-6">
                            <section>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2">
                                    <i class='bx bx-cog text-teal-500'></i> Funcionalidad General
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Este módulo es el corazón del padrón deportivo de <strong>IMDEBRUZ</strong>. Permite registrar a todos los atletas, asociarlos a sus respectivas <strong>disciplinas</strong> (pueden ser múltiples) y gestionar el acceso a sus perfiles deportivos.
                                </p>
                            </section>

                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 mb-3">Significado de los Estatus y Reglas</h4>
                                <div class="grid gap-3">
                                    {{-- Menor de 12 --}}
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-slate-200 text-slate-600 uppercase">Menor (<12)</span></div>
                                        <p class="text-xs text-gray-600"><strong>Menores de Edad:</strong> Por políticas de seguridad, los atletas menores de 12 años <strong>no pueden poseer un usuario</strong> en el sistema. Sus datos son solo para registro estadístico y de escuelas.</p>
                                    </div>
                                    <hr class="border-gray-200">
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-green-100 text-green-800 uppercase">Activo</span></div>
                                        <p class="text-xs text-gray-600"><strong>Usuario Activo:</strong> El atleta mayor de 12 años tiene una cuenta y puede ingresar al sistema.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-yellow-100 text-yellow-800 uppercase">En Espera</span></div>
                                        <p class="text-xs text-gray-600"><strong>En Espera:</strong> Se generó un acceso. El atleta tiene 48 horas para ingresar y cambiar su clave temporal.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-red-100 text-red-800 uppercase">Expirado</span></div>
                                        <p class="text-xs text-gray-600"><strong>Expirado:</strong> El tiempo de activación terminó. El atleta no puede entrar; debes usar <strong>Regenerar Acceso</strong>.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-slate-200 text-slate-700 uppercase">Sin Usuario</span></div>
                                        <p class="text-xs text-gray-600"><strong>Sin Usuario:</strong> El atleta está registrado en nómina pero no tiene cuenta habilitada para usar el sistema.</p>
                                    </div>
                                </div>
                            </section>

                            <div class="flex gap-3 p-3 bg-amber-50 border border-amber-100 rounded-lg">
                                <i class='bx bx-shield-quarter text-xl text-amber-600'></i>
                                <p class="text-xs text-amber-800 leading-tight">
                                    <strong>Nota de Seguridad:</strong> Las claves temporales corresponden siempre al número de cédula del atleta. Recuérdale que la cambie de inmediato por su seguridad.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="showHelp = false" type="button" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
                            Entendido
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <livewire:personas.atleta.edit />

    {{-- MODAL DE ELIMINACIÓN DE ATLETA / CUENTA --}}
    <div x-data="{ open: @entangle('modalEliminar') }" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-error text-2xl text-red-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title">
                                    {{ $tipoModalEliminar === 'atleta' ? 'Eliminar Atleta' : 'Revocar Acceso de' }} {{ $nombreAtletaAEliminar }}
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        {{$mensajeEliminacion}} <br><br> <span class="font-bold text-red-600">Esta acción no se puede deshacer.</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        @if($tipoModalEliminar === 'atleta')
                            <button wire:click="eliminarRedirect" type="button" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="eliminarRedirect">Eliminar Atleta</span>
                                <span wire:loading wire:target="eliminarRedirect"><i class='bx bx-loader-alt animate-spin mr-2'></i> Eliminando...</span>
                            </button>
                        @else
                            <button wire:click="eliminarRedirect" type="button" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="eliminarRedirect">Revocar Acceso</span>
                                <span wire:loading wire:target="eliminarRedirect"><i class='bx bx-loader-alt animate-spin mr-2'></i> Procesando...</span>
                            </button>
                        @endif
                        <button wire:click="$set('modalEliminar', false)" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL AZUL DE REGENERAR / CREAR ACCESO --}}
    <div x-data="{ open: @entangle('modalRegenerar') }" x-show="open" class="relative z-50" aria-labelledby="modal-title-acceso" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-blue-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-key text-2xl text-blue-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title-acceso">
                                    {{ $tipoModalRegenerar === 'crear' ? 'Crear Acceso para' : 'Restaurar Acceso de' }} {{ $nombreAtletaARegenerar }}
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        ¿Estás seguro de que deseas {{ $tipoModalRegenerar === 'crear' ? 'generar' : 'restaurar' }} las credenciales de acceso al sistema para este atleta? <br><br> <span class="font-medium text-blue-700 bg-blue-50 px-2 py-1 rounded-md inline-block"><i class='bx bx-info-circle mr-1'></i> Su contraseña temporal será su número de cédula.</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button wire:click="ejecutarRegenerarAcceso" type="button" class="inline-flex w-full justify-center rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 sm:ml-3 sm:w-auto transition-colors" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="ejecutarRegenerarAcceso">{{ $tipoModalRegenerar === 'crear' ? 'Sí, crear acceso' : 'Sí, restaurar cuenta' }}</span>
                            <span wire:loading wire:target="ejecutarRegenerarAcceso"><i class='bx bx-loader-alt animate-spin mr-2'></i> Procesando...</span>
                        </button>
                        <button wire:click="$set('modalRegenerar', false)" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>