<div x-data="{ 
    search: '', 
    filtroNivel: '', 
    showHelp: false,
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
        const nivelFiltro = this.normalizar(this.filtroNivel);

        const textoFila = this.normalizar(el.getAttribute('data-search'));
        const nivelFila = this.normalizar(el.getAttribute('data-nivel'));

        const coincideTexto = !busqueda || textoFila.includes(busqueda);
        const coincideNivel = !nivelFiltro || nivelFila === nivelFiltro;

        return coincideTexto && coincideNivel;
    }
}">

    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Historial de Logros Deportivos</h2>
            <p class="text-sm text-gray-500 mt-1">Registro administrativo de los éxitos y reconocimientos del <strong>Instituto Municipal de Deporte de Bruzual</strong></p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">

            <div class="flex items-center gap-2">
                {{-- DROPDOWN REPORTE PDF --}}
                <div class="relative" x-data="{ openPDF: false }">
                    <button @click="openPDF = !openPDF" @click.outside="openPDF = false" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm w-full sm:w-auto font-medium" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="generarReporte" class="flex items-center">
                            <i class='bx bxs-file-pdf text-xl md:mr-2'></i>
                            <span class="whitespace-nowrap max-md:hidden">Reporte</span>
                            <i class='bx bx-chevron-down ml-1 text-sm'></i>
                        </span>
                        <span wire:loading wire:target="generarReporte" class="flex items-center">
                            <i class='bx bx-loader-alt animate-spin text-xl md:mr-2'></i>
                            <span class="whitespace-nowrap max-md:hidden">Generando...</span>
                        </span>
                    </button>
                    
                    <div x-show="openPDF" 
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 sm:left-0 mt-2 w-48 bg-white rounded-md shadow-lg border border-gray-100 z-50 overflow-hidden" 
                         style="display: none;">
                        <button @click="openPDF = false; $wire.generarReporte('individual', search, filtroNivel)" class="w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-teal-50 hover:text-teal-700 flex items-center transition-colors border-b border-gray-50">
                            <i class='bx bx-run mr-2 text-teal-600 text-lg'></i> Imprimir Atletas
                        </button>
                        <button @click="openPDF = false; $wire.generarReporte('club', search, filtroNivel)" class="w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 flex items-center transition-colors">
                            <i class='bx bx-shield-quarter mr-2 text-indigo-600 text-lg'></i> Imprimir Clubes
                        </button>
                    </div>
                </div>

                {{-- BOTÓN NUEVO --}}
                <a href="{{ route('motivacion.logros.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm w-full sm:w-auto font-medium">
                    <i class='bx bx-plus text-xl mr-2'></i>
                    <span class="whitespace-nowrap max-md:hidden">Registrar Logro</span>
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
                <x-tabs.link route="motivacion.logros.index" icon="bx bx-trophy">
                    Logros
                </x-tabs.link>

                <x-tabs.link route="motivacion.logros.ranking" icon="bx bx-award">
                    Ranking
                </x-tabs.link>

                <x-tabs.link route="motivacion.logros.clasificaciones" icon="bx bx-list-ul">
                    Niveles y Posiciones
                </x-tabs.link>

                <x-tabs.link route="motivacion.logros.estadisticas" icon="bx bx-pie-chart">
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
                    <input x-model="search" type="text" id="search" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 sm:text-sm" placeholder="Buscar atleta, título o evento...">
                </div>
                <button x-show="search.length > 0" @click="search = ''" style="display: none;" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <i class='bx bx-x sm:mr-2'></i><span class="hidden sm:inline">Limpiar</span>
                </button>
            </div>
        </div>
    </div>

    {{-- SELECT MÓVIL GESTIONADO POR ALPINE --}}
    <div class="block lg:hidden mb-4">
        <select x-model="filtroNivel" class="block w-full border-gray-300 rounded-lg text-sm bg-white focus:ring-teal-500 focus:border-teal-500 py-2.5 pl-3 pr-10 font-semibold uppercase tracking-wider text-gray-600 shadow-sm cursor-pointer">
            <option value="">Todos los Niveles</option>
            <option value="estadal">Estadal</option>
            <option value="nacional">Nacional</option>
            <option value="internacional">Internacional</option>
        </select>
    </div>

    <x-tabla>
        <x-slot name="head">
            <x-tabla.heading class="rounded-tl-xl">
                Protagonista(s)
            </x-tabla.heading>
            
            <x-tabla.heading sortable wire:click="sortBy('titulo')" :direction="$sortField === 'titulo' ? $sortDirection : null">
                Reconocimiento / Evento
            </x-tabla.heading>
            
            {{-- SELECT DESKTOP GESTIONADO POR ALPINE --}}
            <x-tabla.heading class="min-w-[140px] !p-2">
                <select x-model="filtroNivel" class="block w-full border-gray-300 rounded-lg text-xs bg-white focus:ring-teal-500 focus:border-teal-500 py-1.5 pl-2 pr-8 font-semibold uppercase tracking-wider text-gray-500 shadow-sm cursor-pointer hover:bg-gray-50 transition-colors">
                    <option value="">Todos los Niveles</option>
                    <option value="estadal">Estadal</option>
                    <option value="nacional">Nacional</option>
                    <option value="internacional">Internacional</option>
                </select>
            </x-tabla.heading>

            <x-tabla.heading sortable wire:click="sortBy('fecha_obtencion')" :direction="$sortField === 'fecha_obtencion' ? $sortDirection : null">
                Fecha
            </x-tabla.heading>

            <x-tabla.heading class="text-center rounded-tr-xl">
                Acciones
            </x-tabla.heading>
        </x-slot>

        @forelse($logros as $logro)
            @php
                $atletasNombres = $logro->atletas->map(function($a) {
                    return ($a->persona->nombre ?? '') . ' ' . ($a->persona->apellido ?? '') . ' ' . ($a->persona->cedula ?? '');
                })->implode(' ');

                $textoFila = implode(' ', array_filter([
                    $logro->tipo_logro === 'club' && $logro->escuelaClub ? $logro->escuelaClub->nombre_escuela : '',
                    $atletasNombres,
                    $logro->titulo ?? '',
                    $logro->actividad->titulo ?? '',
                    $logro->posicion->nombre ?? '',
                    $logro->nivel->nombre ?? ''
                ]));

                $nivelFila = $logro->nivel->nombre ?? '';
            @endphp

            <x-tabla.row 
                x-show="cumpleFiltro($el)"
                data-search="{{ $textoFila }}"
                data-nivel="{{ $nivelFila }}"
            >
                <x-tabla.cell mobileLabel="Protagonista">
                    @if($logro->tipo_logro === 'club' && $logro->escuelaClub)
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-700 shadow-sm border border-indigo-200 shrink-0">
                                <i class='bx bx-shield-quarter text-xl'></i>
                            </div>
                            <div class="flex flex-col items-start gap-1">
                                <span class="text-gray-900 font-bold block leading-tight text-sm">{{ $logro->escuelaClub->nombre_escuela }}</span>
                                @if($logro->atletas->count() > 0)
                                    <span class="text-[9px] font-bold text-indigo-700 bg-indigo-50 px-1.5 py-0.5 rounded border border-indigo-200 uppercase tracking-wider flex items-center" title="{{ $logro->atletas->count() }} atletas vinculados">
                                        <i class='bx bx-group mr-1'></i> Equipo ({{ $logro->atletas->count() }})
                                    </span>
                                @else
                                    <span class="text-[9px] font-bold text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded border border-gray-200 uppercase tracking-wider flex items-center">
                                        <i class='bx bx-buildings mr-1'></i> Institucional
                                    </span>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="flex flex-col gap-2">
                            @forelse($logro->atletas as $atleta)
                                <div class="flex items-center gap-3">
                                    <div class="h-8 w-8 rounded-full bg-teal-100 flex items-center justify-center text-teal-700 font-bold shadow-sm text-[10px] shrink-0">
                                        {{ substr($atleta->persona->nombre, 0, 1) }}{{ substr($atleta->persona->apellido, 0, 1) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-gray-900 font-medium block leading-tight text-sm">{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}</span>
                                        <span class="text-[10px] text-gray-500">V-{{ $atleta->persona->cedula }}</span>
                                    </div>
                                </div>
                            @empty
                                <span class="text-xs text-red-400 italic font-medium"><i class='bx bx-error-circle'></i> Atleta no asignado</span>
                            @endforelse
                        </div>
                    @endif
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Reconocimiento">
                    <span class="text-gray-900 font-medium lg:font-semibold block">{{ $logro->titulo ?? 'Sin título específico' }}</span>
                    @if($logro->actividad)
                        <span class="text-xs text-teal-600 flex items-center mt-1 font-medium">
                            <i class='bx bx-calendar-event mr-1'></i> {{ $logro->actividad->titulo }}
                        </span>
                    @else
                        <span class="text-xs text-gray-400 mt-1 block">Logro independiente</span>
                    @endif
                </x-tabla.cell>

                <x-tabla.cell mobileLabel="Clasificación">
                    <div class="flex flex-col gap-1.5 items-start">
                        <div class="relative px-2 py-0.5 inline-flex items-center text-[10px] leading-5 font-bold uppercase rounded-md bg-amber-100 text-amber-800 border border-amber-200">
                            <i class='bx bx-medal mr-1 text-sm'></i> {{ $logro->posicion->nombre ?? 'N/A' }}
                        </div>
                        <div class="relative px-2 py-0.5 inline-flex items-center text-[10px] leading-5 font-bold uppercase rounded-md bg-slate-100 text-slate-700 border border-slate-200" style="border-color: {{ $logro->nivel->color_hex ?? '#e2e8f0' }}">
                            <i class='bx bx-layer mr-1 text-sm'></i> {{ $logro->nivel->nombre ?? 'N/A' }}
                        </div>
                    </div>
                </x-tabla.cell>

                <x-tabla.cell mobileLabel="Fecha">
                    <span class="text-gray-600 font-medium lg:font-normal flex items-center">
                        <i class='bx bx-calendar text-gray-400 mr-2 lg:hidden'></i>
                        {{ $logro->fecha_obtencion->format('d/m/Y') }}
                    </span>
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Acciones" isActions>
                    <div class="flex items-center space-x-3 justify-end lg:justify-center">
                        <a href="{{ route('motivacion.logros.show', $logro->id) }}" wire:navigate class="text-slate-500 hover:text-teal-600 transition-colors p-1 bg-white lg:bg-transparent rounded-lg shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Ver detalles">
                            <i class='bx bx-show text-xl'></i>
                        </a>
                        
                        <button wire:click="$dispatch('editar-logro', { id: {{ $logro->id }} })" class="text-blue-500 hover:text-blue-700 transition-colors p-1 bg-white lg:bg-transparent rounded-lg shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Editar logro">
                            <i class='bx bx-edit text-xl'></i>
                        </button>
                        
                        <button wire:click="confirmarEliminacion({{ $logro->id }})" class="text-red-500 hover:text-red-700 transition-colors p-1 bg-white lg:bg-transparent rounded-lg shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Eliminar logro">
                            <i class='bx bx-trash text-xl'></i>
                        </button>
                    </div>
                </x-tabla.cell>
            </x-tabla.row>
        @empty
            <x-tabla.row>
                <td colspan="5" class="p-12 block lg:table-cell text-center text-gray-500 border-none">
                    <div class="flex flex-col items-center w-full justify-center">
                        <i class='bx bx-medal text-5xl mb-3 text-teal-200'></i>
                        <p class="text-lg font-medium text-gray-700">No hay logros registrados</p>
                        <p class="text-sm mt-1">Haz clic en "Registrar Logro" para agregar el primer éxito deportivo.</p>
                    </div>
                </td>
            </x-tabla.row>
        @endforelse

        @if($logros->hasPages())
            <x-slot name="pagination">
                {{ $logros->links() }}
            </x-slot>
        @endif
    </x-tabla>

    {{-- MODAL DE ELIMINACIÓN --}}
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
                                <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title">Eliminar Registro de Logro</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        ¿Estás seguro que deseas eliminar el logro <strong>"{{ $tituloLogroAEliminar }}"</strong> del atleta? Esta acción removerá el éxito de su historial y de las estadísticas del entrenador. <br><br> <span class="font-bold text-red-600">Esta acción no se puede deshacer.</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button wire:click="eliminarRedirect" type="button" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="eliminarRedirect">Sí, eliminar logro</span>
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
                            <h3 class="text-xl font-bold text-gray-900">Guía del Módulo de Logros</h3>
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
                                    <i class='bx bx-trophy text-teal-500'></i> Funcionalidad General
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Este módulo te permite registrar los éxitos, medallas y reconocimientos obtenidos por los atletas. Además de construir el historial del atleta, estos logros nutren automáticamente las estadísticas de efectividad de los entrenadores a cargo.
                                </p>
                            </section>

                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 mb-3">Estructura de un Logro</h4>
                                <div class="grid gap-3">
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-teal-100 text-teal-800 uppercase">Vinculación</span></div>
                                        <p class="text-xs text-gray-600"><strong>Actividad Anual:</strong> Si el logro ocurrió durante un evento registrado en la agenda (ej. Campeonato Nacional), puedes vincularlo directamente para generar estadísticas por evento.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-amber-100 text-amber-800 uppercase">Posición</span></div>
                                        <p class="text-xs text-gray-600"><strong>Tipo de éxito:</strong> Especifica si fue Oro, Plata, Bronce, o Diploma. Cada posición tiene un peso estadístico distinto para evaluar el rendimiento.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-slate-200 text-slate-700 uppercase">Nivel</span></div>
                                        <p class="text-xs text-gray-600"><strong>Categoría:</strong> Define el alcance del logro (Estadal, Nacional, Internacional) para filtrar rápidamente la trascendencia de los éxitos de la institución.</p>
                                    </div>
                                </div>
                            </section>

                            <div class="flex gap-3 p-3 bg-blue-50 border border-blue-100 rounded-lg">
                                <i class='bx bx-history text-xl text-blue-600'></i>
                                <p class="text-xs text-blue-800 leading-tight">
                                    <strong>Atribución Histórica:</strong> Al registrar un logro, el sistema guarda una "foto" indicando qué entrenador tenía el atleta en ese momento exacto. Si el atleta cambia de entrenador en el futuro, el logro seguirá perteneciendo al entrenador original.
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

    <livewire:motivacion.logros.edit />
</div>