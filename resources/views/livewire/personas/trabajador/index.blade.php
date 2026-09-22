<div x-data="{ 
    search: '', 
    filtroEstatus: '', 
    showHelp: false,
    page: 1,
    perPage: 15,
    total: {{ $trabajadores->count() }},
    get totalPages() {
        return Math.max(1, Math.ceil(this.total / this.perPage));
    },
    normalizar(texto) {
        return (texto || '')
            .toString()
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();
    },
    cumpleFiltro(el) {
        const busqueda = this.normalizar(this.search);
        const estatusFiltro = this.filtroEstatus;

        const textoFila = this.normalizar(el.getAttribute('data-search'));
        const estatusFila = el.getAttribute('data-estatus') || '';

        const coincideTexto = !busqueda || textoFila.includes(busqueda);
        const coincideEstatus = !estatusFiltro || estatusFila === estatusFiltro;

        return coincideTexto && coincideEstatus;
    },
    filaVisible(el, pageOfItem) {
        const coincide = this.cumpleFiltro(el);
        // Si hay búsqueda o filtro de estatus activo, mostramos todas las coincidencias
        if (this.search.trim() || this.filtroEstatus) {
            return coincide;
        }
        // Si no hay búsqueda, paginamos estrictamente a 15 por página
        return coincide && this.page === pageOfItem;
    },
    sinResultados() {
        if (!this.search.trim() && !this.filtroEstatus) return false;
        const filas = document.querySelectorAll('tr[data-search]');
        if (filas.length === 0) return false;
        for (let f of filas) {
            if (this.cumpleFiltro(f)) return false;
        }
        return true;
    }
}">

    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Trabajadores del Sistema</h2>
            <p class="text-sm text-gray-500 mt-1">Gestión del personal directivo del <strong>Instituto Municipal de Deporte de Bruzual</strong></p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="flex items-center gap-2">
                {{-- BOTÓN REPORTE PDF --}}
                <button @click="$wire.generarReporte(search, filtroEstatus)" wire:loading.attr="disabled" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm w-full sm:w-auto font-medium">
                    <span wire:loading.remove wire:target="generarReporte" class="flex items-center">
                        <i class='bx bxs-file-pdf text-xl md:mr-2'></i>
                        <span class="whitespace-nowrap max-md:hidden">Reporte</span>
                    </span>
                    <span wire:loading wire:target="generarReporte" class="flex items-center">
                        <i class='bx bx-loader-alt animate-spin text-xl md:mr-2'></i>
                        <span class="whitespace-nowrap max-md:hidden">Generando...</span>
                    </span>
                </button>

                {{-- BOTÓN NUEVO --}}
                <a href="{{ route('personas.trabajadores.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm w-full sm:w-auto font-medium">
                    <i class='bx bx-plus text-xl mr-2'></i>
                    <span class="whitespace-nowrap max-md:hidden">Nuevo Trabajador</span>
                </a>

                {{-- BOTÓN DE AYUDA --}}
                <button @click="showHelp = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                    <i class='bx bx-info-circle text-xl p-1'></i>
                </button>
            </div>
        </div>
    </div>

    <div class="block lg:flex justify-between">
        <div wire:ignore>
            <x-tabs.index>
                <x-tabs.link route="personas.trabajadores.index" icon="bx bx-group">
                    Trabajadores
                </x-tabs.link>

                <x-tabs.link route="personas.trabajadores.cargos.index" icon="bx bx-briefcase">
                    Cargos
                </x-tabs.link>

                <x-tabs.link route="personas.trabajadores.estadisticas" icon="bx bx-pie-chart">
                    Estadísticas
                </x-tabs.link>
            </x-tabs.index>
        </div>
        
        {{-- BARRA DE BÚSQUEDA GESTIONADA POR ALPINE --}}
        <div class="p-0 lg:p-4 max-lg:mb-2 lg:border-b border-gray-200 w-full sm:w-96">
            <div class="flex items-center space-x-2 w-full">
                <div class="flex-1 w-full relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class='bx bx-search text-gray-400'></i>
                    </div>
                    <input x-model="search" @input="page = 1" type="text" id="search" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 sm:text-sm" placeholder="Buscar por nombre, cédula o cargo...">
                </div>
                <button x-show="search.length > 0" @click="search = ''; page = 1;" style="display: none;" type="button" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <i class='bx bx-x sm:mr-2'></i><span class="hidden sm:inline">Limpiar</span>
                </button>
            </div>
        </div>
    </div>

    {{-- SELECTOR DE ESTATUS MÓVIL EN ALPINE --}}
    <div class="block lg:hidden mb-4">
        <select x-model="filtroEstatus" @change="page = 1" class="block w-full border-gray-300 rounded-lg text-sm bg-white focus:ring-teal-500 focus:border-teal-500 py-2.5 pl-3 pr-10 font-semibold uppercase tracking-wider text-gray-600 shadow-sm cursor-pointer">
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
            
            <x-tabla.heading sortable wire:click="sortBy('telefono')" :direction="$sortField === 'telefono' ? $sortDirection : null">
                Teléfono
            </x-tabla.heading>
            
            <x-tabla.heading sortable wire:click="sortBy('cargo')" :direction="$sortField === 'cargo' ? $sortDirection : null">
                Cargo
            </x-tabla.heading>

            {{-- SELECTOR DE ESTATUS DESKTOP EN ALPINE --}}
            <x-tabla.heading class="min-w-[140px] !p-2">
                <select x-model="filtroEstatus" @change="page = 1" class="block w-full border-gray-300 rounded-lg text-xs bg-white focus:ring-teal-500 focus:border-teal-500 py-1.5 pl-2 pr-8 font-semibold uppercase tracking-wider text-gray-500 shadow-sm cursor-pointer hover:bg-gray-50 transition-colors">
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

        @forelse($trabajadores as $index => $trabajador)
            @php
                // Cálculo estricto de la página (15 registros por bloque)
                $pageOfItem = ceil(($index + 1) / 15);

                $estatusCod = 'activo';
                if ($trabajador->estado_sin_usuario) {
                    $estatusCod = 'sin_usuario';
                } elseif ($trabajador->estado_en_espera) {
                    $estatusCod = 'en_espera';
                } elseif ($trabajador->estado_expirado) {
                    $estatusCod = 'expirado';
                }

                $textoFila = implode(' ', array_filter([
                    $trabajador->nacionalidad ? $trabajador->nacionalidad->nombre_nacionalidad : '',
                    $trabajador->cedula,
                    $trabajador->nombre,
                    $trabajador->apellido,
                    $trabajador->telefono_movil ?? '',
                    $trabajador->trabajador && $trabajador->trabajador->cargo ? $trabajador->trabajador->cargo->nombre_cargo : ''
                ]));
            @endphp

            <x-tabla.row 
                x-show="filaVisible($el, {{ $pageOfItem }})"
                data-search="{{ $textoFila }}"
                data-estatus="{{ $estatusCod }}"
                style="{{ $pageOfItem == 1 ? '' : 'display: none;' }}"
            >
                <x-tabla.cell mobileLabel="Cédula">
                    <div class="text-gray-700 font-medium flex items-center space-x-2">
                        <span>{{ strtoupper($trabajador->nacionalidad->nombre_nacionalidad ?? 'V') }}-{{ $trabajador->cedula }}</span>
                    </div> 
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Nombre">
                    <span class="text-gray-900 font-medium lg:font-normal">{{ $trabajador->nombre }} {{ $trabajador->apellido }}</span>
                </x-tabla.cell>

                <x-tabla.cell mobileLabel="Teléfono">
                    <span class="text-gray-600">{{ $trabajador->telefono_movil ?? 'No registrado' }}</span>
                </x-tabla.cell>

                <x-tabla.cell mobileLabel="Cargo">
                    <span class="text-gray-600 font-medium lg:font-normal">{{ ucfirst(($trabajador->trabajador->cargo->nombre_cargo) ?? 'No registrado') }}</span>
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Estatus">
                    @if($trabajador->estado_sin_usuario)
                        <div class="relative px-2 py-1 lg:py-0 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-slate-100 text-slate-700 border border-slate-200">
                            <i class='bx bx-user-x mr-1'></i> Sin Usuario
                        </div>
                    @elseif($trabajador->estado_en_espera) 
                        <div class="relative px-2 py-1 lg:py-0 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                            <i class='bx bx-time-five mr-1'></i> En Espera
                        </div>
                    @elseif($trabajador->estado_expirado)
                        <div class="relative px-2 py-1 lg:py-0 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 border border-red-200">
                            <i class='bx bx-block mr-1'></i> Expirado
                        </div>
                    @else
                        <div class="relative px-2 py-1 lg:py-0 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">
                            <i class='bx bx-check-shield mr-1'></i> Activo
                        </div>
                    @endif
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Acciones" isActions>
                    @if($trabajador->es_super_admin && !$trabajador->es_usuario_actual)
                        <span class="px-3 py-1.5 bg-purple-50 text-purple-700 text-xs font-bold rounded-lg border border-purple-200 flex items-center shadow-sm cursor-not-allowed">
                            <i class='bx bx-shield-quarter mr-1 text-lg'></i> <span class="hidden lg:inline">Super Admin</span><span class="lg:hidden">Protegido</span>
                        </span>
                    @else
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('personas.trabajadores.show', $trabajador->id) }}" wire:navigate class="text-slate-500 hover:text-slate-800 transition-colors p-1 bg-white lg:bg-transparent rounded-lg shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent">
                                <i class='bx bx-show text-xl'></i>
                            </a>
                            
                            <button wire:click="$dispatch('editar-trabajador', { id: {{ $trabajador->id }} })" class="text-blue-500 hover:text-blue-700 transition-colors p-1 bg-white lg:bg-transparent rounded-lg shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent">
                                <i class='bx bx-edit text-xl'></i>
                            </button>
                            
                            @if($trabajador->es_usuario_actual)
                                <span class="px-2 py-1 bg-teal-50 text-teal-700 text-xs font-bold rounded border border-teal-200 cursor-default flex items-center">
                                    <i class='bx bx-user-pin lg:mr-1'></i> <span class="hidden lg:inline">Tú</span>
                                </span>
                            @else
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
                </x-tabla.cell>

            </x-tabla.row>
        @empty
            <x-tabla.row>
                <td colspan="6" class="p-12 block lg:table-cell text-center text-gray-500 border-none">
                    <div class="flex flex-col items-center w-full justify-center">
                        <i class='bx bx-group text-5xl mb-3 text-teal-200'></i>
                        <p class="text-lg font-medium text-gray-700">No hay trabajadores registrados</p>
                        <p class="text-sm mt-1">Haz clic en "Nuevo Trabajador" para comenzar.</p>
                    </div>
                </td>
            </x-tabla.row>
        @endforelse

        {{-- FILA DINÁMICA DE ALPINE CUANDO NINGUNA FILA COINCIDA --}}
        <tr x-show="sinResultados()" style="display: none;">
            <td colspan="6" class="p-12 text-center text-gray-500 border-none">
                <div class="flex flex-col items-center w-full justify-center">
                    <i class='bx bx-search-alt text-5xl mb-3 text-slate-300'></i>
                    <p class="text-base font-bold text-slate-700">Sin coincidencias</p>
                    <p class="text-xs text-gray-400 mt-1">No hay trabajadores que coincidan con el término de búsqueda o el estatus seleccionado.</p>
                    <button type="button" @click="search = ''; filtroEstatus = ''; page = 1;" class="mt-3 inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 transition-colors">
                        <i class='bx bx-refresh mr-1'></i> Restablecer filtros
                    </button>
                </div>
            </td>
        </tr>

        {{-- PAGINACIÓN ALPINE LIMPIA DE 15 EN 15 --}}
        <x-slot name="pagination">
            <div x-show="!search.trim() && !filtroEstatus && totalPages > 1" class="flex flex-col sm:flex-row items-center justify-between gap-3 w-full py-2">
                <span class="text-sm text-gray-500">
                    Mostrando <span class="font-medium text-gray-700" x-text="(page - 1) * perPage + 1"></span> a 
                    <span class="font-medium text-gray-700" x-text="Math.min(page * perPage, total)"></span> de 
                    <span class="font-medium text-gray-700" x-text="total"></span> trabajadores
                </span>
                
                <div class="flex items-center gap-2">
                    <button type="button" @click="page > 1 ? page-- : null" :disabled="page === 1" 
                        class="px-3 py-1.5 rounded-lg border border-gray-300 bg-white text-gray-600 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed transition-colors text-sm font-medium flex items-center">
                        <i class='bx bx-chevron-left text-lg mr-1'></i> Anterior
                    </button>
                    <div class="text-sm font-medium text-gray-600 px-2">
                        Pág <span x-text="page"></span> / <span x-text="totalPages"></span>
                    </div>
                    <button type="button" @click="page < totalPages ? page++ : null" :disabled="page === totalPages" 
                        class="px-3 py-1.5 rounded-lg border border-gray-300 bg-white text-gray-600 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed transition-colors text-sm font-medium flex items-center">
                        Siguiente <i class='bx bx-chevron-right text-lg ml-1'></i>
                    </button>
                </div>
            </div>
        </x-slot>
    </x-tabla>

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

    {{-- MODAL DE AYUDA --}}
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
                            <h3 class="text-xl font-bold text-gray-900">Guía del Módulo de Trabajadores</h3>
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
                                    Este módulo permite gestionar al personal administrativo y directivo de <strong>IMDEBRUZ</strong>. Desde aquí puedes registrar nuevos trabajadores, editar sus datos y, lo más importante, <strong>controlar su acceso al sistema</strong> mediante la generación de cuentas de usuario.
                                </p>
                            </section>

                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 mb-3">Significado de los Estatus</h4>
                                <div class="grid gap-3">
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-green-100 text-green-800 uppercase">Activo</span></div>
                                        <p class="text-xs text-gray-600"><strong>Usuario Activo:</strong> El trabajador tiene una cuenta funcional y puede ingresar al SISTEMA con sus credenciales.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-yellow-100 text-yellow-800 uppercase">En Espera</span></div>
                                        <p class="text-xs text-gray-600"><strong>En Espera:</strong> Se generó un acceso. El usuario tiene 48 horas para ingresar por primera vez y cambiar su clave temporal antes de que expire.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-red-100 text-red-800 uppercase">Expirado</span></div>
                                        <p class="text-xs text-gray-600"><strong>Expirado:</strong> El tiempo de activación (48h) terminó. El usuario ya no puede entrar y debes usar la opción <strong>Regenerar Acceso</strong>.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-slate-200 text-slate-700 uppercase">Sin Usuario</span></div>
                                        <p class="text-xs text-gray-600"><strong>Sin Usuario:</strong> El trabajador está registrado en la base de datos pero no tiene permisos para usar el sistema administrativo.</p>
                                    </div>
                                </div>
                            </section>

                            <div class="flex gap-3 p-3 bg-amber-50 border border-amber-100 rounded-lg">
                                <i class='bx bx-shield-quarter text-xl text-amber-600'></i>
                                <p class="text-xs text-amber-800 leading-tight">
                                    <strong>Nota de Seguridad:</strong> Las claves temporales generadas corresponden siempre al número de cédula del trabajador. Se recomienda encarecidamente que el usuario la cambie de inmediato.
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
</div>