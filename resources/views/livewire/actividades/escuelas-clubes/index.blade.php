<div x-data="{ showHelp: false }">

 {{-- FILA SUPERIOR: TÍTULO Y BOTONES DE ACCIÓN --}}
    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Instituciones y Clubes</h2>
            <p class="text-sm text-gray-500 mt-1">Gestión de escuelas deportivas, clubes, empresas e instituciones educativas.</p>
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

                {{-- BOTÓN NUEVA INSTITUCIÓN --}}
                <a href="{{ route('actividades.escuelas.create') }}" wire:navigate class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm w-full sm:w-auto font-medium">
                    <i class='bx bx-plus-circle text-xl mr-2'></i>
                    <span class="whitespace-nowrap max-md:hidden">Nueva Institución</span>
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
            <a href="{{ route('actividades.escuelas.index') }}" wire:navigate 
            class="flex items-center px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300"
            :class="tema === 'default' || tema === '' ? 'bg-white text-blue-600 shadow-sm' : 'bg-white ' + temas[tema].text + ' shadow-sm'">
                <i class='bx bx-group mr-2 text-lg'></i> Escuelas y Clubes
            </a>
            
            <a href="{{ route('actividades.escuelas.estadisticas') }}" wire:navigate 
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
                    <input wire:model.live.debounce.300ms="search" type="text" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 sm:text-sm" placeholder="Buscar por nombre, RIF, tipo...">
                </div>
                @if($search)
                    <button wire:click="$set('search', '')" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                        <i class='bx bx-x sm:mr-2'></i><span class="hidden sm:inline">Limpiar</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    <x-tabla>
        <x-slot name="head">
            <x-tabla.heading sortable wire:click="sortBy('nombre_escuela')" :direction="$sortField === 'nombre_escuela' ? $sortDirection : null" class="rounded-tl-xl">
                Institución / Organización
            </x-tabla.heading>
            
            <x-tabla.heading>
                Clasificación
            </x-tabla.heading>
            
            <x-tabla.heading sortable wire:click="sortBy('encargado_id')" :direction="$sortField === 'encargado_id' ? $sortDirection : null">
                Director / Encargado
            </x-tabla.heading>
            
            <x-tabla.heading sortable wire:click="sortBy('atletas_count')" :direction="$sortField === 'atletas_count' ? $sortDirection : null" class="text-center">
                Atletas
            </x-tabla.heading>

            <x-tabla.heading class="text-center rounded-tr-xl">
                Acciones
            </x-tabla.heading>
        </x-slot>

        @forelse($escuelas as $escuela)
            <x-tabla.row>
                
                {{-- LOGO Y NOMBRE --}}
                <x-tabla.cell mobileLabel="Institución">
                    <div class="flex items-center justify-end lg:justify-start">
                        <div class="shrink-0 h-10 w-10 bg-slate-100 rounded-full border border-slate-200 flex items-center justify-center overflow-hidden mr-3 lg:mr-4">
                            @if($escuela->logo_url)
                                <img src="{{ asset('storage/' . $escuela->logo_url) }}" alt="Logo" class="h-full w-full object-cover">
                            @else
                                <i class='bx bx-buildings text-xl text-slate-400'></i>
                            @endif
                        </div>
                        <div class="text-right lg:text-left">
                            <div class="font-bold text-slate-800">{{ $escuela->nombre_escuela }}</div>
                            <div class="text-xs text-slate-500 font-mono mt-0.5">
                                @if($escuela->identificador_legal)
                                    {{ $escuela->identificador_legal }}
                                @else
                                    <span class="italic">Sin identificador</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </x-tabla.cell>

                {{-- CLASIFICACIÓN --}}
                <x-tabla.cell mobileLabel="Clasificación">
                    <div class="flex flex-col space-y-1 items-end lg:items-start">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200">
                            {{ $escuela->tipoOrganizacion->nombre ?? 'No definido' }}
                        </span>
                        
                        @if($escuela->naturalezaJuridica)
                            @php $sector = strtolower($escuela->naturalezaJuridica->nombre); @endphp
                            @if($sector === 'público' || $sector === 'publico')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Sector Público
                                </span>
                            @elseif($sector === 'privado')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    Sector Privado
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                                    Mixto / Otro
                                </span>
                            @endif
                        @else
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gray-100 text-gray-500 border border-gray-200">
                                Sector no definido
                            </span>
                        @endif

                        @if($escuela->club_legal == '1')
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Con personalidad jurídica
                            </span>
                        @endif
                    </div>
                </x-tabla.cell>

                {{-- DIRECTOR / ENCARGADO --}}
                <x-tabla.cell mobileLabel="Encargado">
                    @if($escuela->encargado)
                        <div class="font-medium text-slate-700">
                            {{ $escuela->encargado->persona->nombre }} {{ $escuela->encargado->persona->apellido }}
                        </div>
                    @else
                        <span class="text-xs text-slate-400 italic">No asignado</span>
                    @endif
                </x-tabla.cell>

                {{-- ATLETAS (CONTEO) --}}
                <x-tabla.cell mobileLabel="Atletas" class="lg:text-center">
                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $escuela->atletas_count > 0 ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-slate-100 text-slate-500 border-slate-200' }}">
                        {{ $escuela->atletas_count }}
                    </span>
                </x-tabla.cell>

                {{-- ACCIONES --}}
                <x-tabla.cell mobileLabel="Acciones" isActions>
                    <div class="flex items-center justify-end lg:justify-center space-x-2">
                        <a href="{{ route('actividades.escuelas.show', $escuela->id) }}" wire:navigate class="text-slate-500 hover:text-slate-800 transition-colors p-1 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Ver Expediente">
                            <i class='bx bx-show text-xl'></i>
                        </a>
                        <button type="button" x-data @click="$dispatch('editar-escuela', { id: {{ $escuela->id }} })" class="text-blue-500 hover:text-blue-700 transition-colors p-1 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Editar Rápidamente">
                            <i class='bx bx-edit text-xl'></i>
                        </button>
                        <button type="button" wire:click="confirmarEliminacion({{ $escuela->id }})" class="text-red-600 hover:bg-red-50 transition-colors p-1 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Eliminar Institución">
                            <i class='bx bx-trash text-xl'></i>
                        </button>
                    </div>
                </x-tabla.cell>

            </x-tabla.row>
        @empty
            <x-tabla.row>
                {{-- FIX COLSPAN PARA 5 COLUMNAS --}}
                <td colspan="5" class="p-12 block lg:table-cell text-center text-slate-500 border-none">
                    <div class="flex flex-col items-center justify-center w-full">
                        <i class='bx bx-building-house text-5xl text-slate-300 mb-3'></i>
                        <p class="text-lg font-medium text-slate-600">No se encontraron instituciones registradas.</p>
                        <p class="text-sm mt-1">Puedes comenzar registrando una nueva escuela o club.</p>
                    </div>
                </td>
            </x-tabla.row>
        @endforelse

        @if($escuelas->hasPages())
            <x-slot name="pagination">
                {{ $escuelas->links() }}
            </x-slot>
        @endif
    </x-tabla>

    <div x-show="showHelp" @keydown.escape.window="showHelp = false" class="relative z-[60]" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="showHelp" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="showHelp = false" class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="showHelp" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-teal-100 p-2 rounded-lg">
                                <i class='bx bx-info-circle text-2xl text-teal-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía del Módulo de Instituciones</h3>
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
                                    <i class='bx bx-building-house text-teal-500'></i> ¿Para qué sirve este módulo?
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Este espacio administra el registro de <strong>escuelas deportivas, clubes, empresas y centros educativos</strong> asociados a IMDEBRUZ. Aquí centralizas la información de sus directores, logotipos y organizas a los atletas vinculados a estas entidades.
                                </p>
                            </section>

                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 mb-3">Entendiendo las Clasificaciones</h4>
                                <div class="grid gap-4">
                                    <div>
                                        <h5 class="text-xs font-bold text-slate-700 uppercase mb-1">Sector (Naturaleza Jurídica)</h5>
                                        <p class="text-xs text-gray-600 mb-2">Define el origen de los recursos de la institución:</p>
                                        <div class="flex gap-2">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Público</span>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-indigo-50 text-indigo-700 border border-indigo-200">Privado</span>
                                        </div>
                                    </div>

                                    <hr class="border-gray-200">

                                    <div>
                                        <h5 class="text-xs font-bold text-slate-700 uppercase mb-1">Estatus Legal de Clubes</h5>
                                        <p class="text-xs text-gray-600">Algunas organizaciones pueden tener la etiqueta <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Con Personalidad Jurídica</span>. Esto indica que la institución está legalmente registrada y constituida ante los entes del Estado (no es solo un grupo informal).</p>
                                    </div>
                                </div>
                            </section>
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

    {{-- MODAL DE CONFIRMACIÓN DE ELIMINACIÓN (Livewire + Alpine) --}}
    <div x-data="{ open: @entangle('modalEliminar') }" x-show="open" class="relative z-[70]" style="display: none;">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" x-transition class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-trash text-2xl text-red-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-slate-900">Eliminar Institución</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-slate-500">¿Estás seguro de que deseas eliminar <span class="font-bold text-slate-800">"{{ $nombreEscuelaAEliminar }}"</span>? Esta acción eliminará permanentemente la institución del sistema.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-slate-100">
                        <button wire:click="eliminar" type="button" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors">
                            Sí, eliminar
                        </button>
                        <button wire:click="$set('modalEliminar', false)" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-colors">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- INYECCIÓN DEL MODAL DE EDICIÓN --}}
    <livewire:actividades.escuelas-clubes.edit />

</div>