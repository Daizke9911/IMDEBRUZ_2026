<div x-data="{ 
    search: '',
    showHelp: false,
    page: 1,
    perPage: 15,
    total: {{ $verificaciones->count() }},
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
        if (!busqueda) return true;
        const textoFila = this.normalizar(el.getAttribute('data-search'));
        return textoFila.includes(busqueda);
    },
    filaVisible(el, pageOfItem) {
        const coincide = this.cumpleFiltro(el);
        if (this.search.trim()) {
            return coincide;
        }
        return coincide && this.page === pageOfItem;
    },
    sinResultados() {
        if (!this.search.trim()) return false;
        const filas = document.querySelectorAll('tr[data-search]');
        if (filas.length === 0) return false;
        for (let f of filas) {
            if (this.cumpleFiltro(f)) return false;
        }
        return true;
    }
}">
    
    {{-- FILA SUPERIOR: TÍTULO Y BOTONES DE ACCIÓN --}}
    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Actas de Supervisión</h2>
            <p class="text-sm text-gray-500 mt-1">Historial de inspecciones y visitas a clubes deportivos</p>
        </div>
        
        <div class="flex flex-wrap items-center gap-2 justify-stretch sm:justify-end">
            {{-- BOTÓN PDF (Envía el valor del filtro de Alpine al servidor) --}}
            <button @click="$wire.generarPDF(search)" class="flex-1 sm:flex-none bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 px-3 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm font-medium group" wire:loading.attr="disabled" title="Exportar a PDF">
                <i wire:loading.remove wire:target="generarPDF" class='bx bxs-file-pdf text-xl sm:mr-2 group-hover:scale-110 transition-transform'></i>
                <i wire:loading wire:target="generarPDF" class='bx bx-loader-alt text-xl sm:mr-2 animate-spin'></i>
                <span class="hidden sm:inline">Reporte</span>
            </button>

            {{-- BOTÓN NUEVO --}}
            <a href="{{ route('actividades.verificaciones.create') }}" class="flex-1 sm:flex-none bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm font-medium" wire:navigate>
                <i class='bx bx-plus text-xl mr-2'></i>
                <span class="whitespace-nowrap">Registrar Acta</span>
            </a>

            {{-- BOTÓN DE AYUDA --}}
            <button @click="showHelp = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                <i class='bx bx-info-circle text-xl'></i>
            </button>
        </div>
    </div>

    {{-- FILA INFERIOR: PESTAÑAS Y BARRA DE BÚSQUEDA ALINEADA --}}
    <div class="block lg:flex justify-between items-center mb-2">
        <div wire:ignore>
            <x-tabs.index>
                <x-tabs.link route="actividades.verificaciones.index" icon="bx bx-list-check">
                    Supervisiones
                </x-tabs.link>

                <x-tabs.link route="actividades.verificaciones.estadisticas" icon="bx bx-pie-chart">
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
                    <input x-model="search" @input="page = 1" type="text" id="search" class="block w-full pl-10 pr-10 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 sm:text-sm" placeholder="Buscar por escuela, comunidad, disciplina...">
                </div>
                <button x-show="search.length > 0" @click="search = ''; page = 1;" style="display: none;" type="button" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <i class='bx bx-x sm:mr-2'></i><span class="hidden sm:inline">Limpiar</span>
                </button>
            </div>
        </div>
    </div>

    <x-tabla>
        <x-slot name="head">
            <x-tabla.heading sortable wire:click="sortBy('fecha_visita')" :direction="$sortField === 'fecha_visita' ? $sortDirection : null" class="rounded-tl-xl">
                Fecha de Visita
            </x-tabla.heading>
            
            <x-tabla.heading sortable wire:click="sortBy('escuela_club_id')" :direction="$sortField === 'escuela_club_id' ? $sortDirection : null">
                Club / Escuela
            </x-tabla.heading>
            
            <x-tabla.heading sortable wire:click="sortBy('comunidad')" :direction="$sortField === 'comunidad' ? $sortDirection : null">
                Comunidad
            </x-tabla.heading>
            
            <x-tabla.heading sortable wire:click="sortBy('disciplina_id')" :direction="$sortField === 'disciplina_id' ? $sortDirection : null">
                Disciplina Verificada
            </x-tabla.heading>
            
            <x-tabla.heading sortable wire:click="sortBy('visitador_nombre')" :direction="$sortField === 'visitador_nombre' ? $sortDirection : null">
                Inspeccionado por
            </x-tabla.heading>

            <x-tabla.heading class="text-center rounded-tr-xl">
                Acciones
            </x-tabla.heading>
        </x-slot>

        @forelse($verificaciones as $index => $acta)
            @php
                $pageOfItem = ceil(($index + 1) / 15);

                $textoFila = implode(' ', array_filter([
                    \Carbon\Carbon::parse($acta->fecha_visita)->format('d/m/Y'),
                    $acta->escuelaClub->nombre_escuela ?? '',
                    $acta->comunidad->comunidad ?? '',
                    $acta->disciplina->nombre_disciplina ?? '',
                    $acta->visitador_nombre ?? ''
                ]));
            @endphp

            <x-tabla.row 
                x-show="filaVisible($el, {{ $pageOfItem }})"
                data-search="{{ $textoFila }}"
                style="{{ $pageOfItem == 1 ? '' : 'display: none;' }}"
            >
                <x-tabla.cell mobileLabel="Fecha de Visita">
                    <div class="flex justify-end lg:justify-start items-center">
                        <div class="h-8 w-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center mr-3 border border-teal-100 shrink-0">
                            <i class='bx bx-calendar text-lg'></i>
                        </div>
                        <span class="text-gray-900 font-medium">
                            {{ \Carbon\Carbon::parse($acta->fecha_visita)->format('d/m/Y') }}
                        </span>
                    </div>
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Club / Escuela">
                    <span class="text-gray-900 font-bold">{{ $acta->escuelaClub->nombre_escuela ?? 'Club Eliminado' }}</span>
                </x-tabla.cell>

                <x-tabla.cell mobileLabel="Comunidad">
                    <div class="flex items-center justify-end lg:justify-start text-gray-600">
                        <i class='bx bx-map text-gray-400 mr-1.5'></i> 
                        <span class="truncate max-w-[150px] lg:max-w-none">{{ $acta->comunidad->comunidad ?? 'N/A' }}</span>
                    </div>
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Disciplina">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                        {{ $acta->disciplina->nombre_disciplina ?? 'No especificada' }}
                    </span>
                </x-tabla.cell>

                <x-tabla.cell mobileLabel="Inspeccionado por">
                    <span class="text-gray-600 font-medium">{{ $acta->visitador_nombre }}</span>
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Acciones" isActions>
                    <div class="flex items-center justify-end lg:justify-center space-x-2">
                        <a href="{{ route('actividades.verificaciones.show', $acta->id) }}" wire:navigate class="text-slate-500 hover:text-slate-800 transition-colors p-1.5 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Ver Acta Completa">
                            <i class='bx bx-show text-xl'></i>
                        </a>
                        <a href="{{ route('actividades.verificaciones.edit', $acta->id) }}" wire:navigate class="text-blue-500 hover:text-blue-700 transition-colors p-1.5 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Editar Acta">
                            <i class='bx bx-edit text-xl'></i>
                        </a>
                        <button wire:click="confirmarEliminacion({{ $acta->id }})" class="text-red-600 hover:bg-red-50 transition-colors p-1.5 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Eliminar Acta">
                            <i class='bx bx-trash text-xl'></i>
                        </button>
                    </div>
                </x-tabla.cell>

            </x-tabla.row>
        @empty
            <x-tabla.row>
                <td colspan="6" class="p-12 block lg:table-cell text-center text-gray-500 border-none">
                    <div class="flex flex-col items-center justify-center w-full">
                        <i class='bx bx-file-blank text-5xl mb-3 text-teal-200'></i>
                        <p class="text-lg font-medium text-gray-700">No hay actas de verificación registradas</p>
                        <p class="text-sm mt-1">Haz clic en "Registrar Acta" para iniciar una nueva inspección.</p>
                    </div>
                </td>
            </x-tabla.row>
        @endforelse

        {{-- FILA DINÁMICA DE ALPINE CUANDO NINGÚN ACTA COINCIDA --}}
        <tr x-show="sinResultados()" style="display: none;">
            <td colspan="6" class="p-12 text-center text-gray-500 border-none bg-white">
                <div class="flex flex-col items-center w-full justify-center">
                    <i class='bx bx-search-alt text-5xl mb-3 text-slate-300'></i>
                    <p class="text-base font-bold text-slate-700">Sin coincidencias</p>
                    <p class="text-xs text-gray-400 mt-1">No se encontraron actas que coincidan con "<span class="font-semibold text-slate-700" x-text="search"></span>".</p>
                    <button type="button" @click="search = ''; page = 1;" class="mt-3 inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 transition-colors">
                        <i class='bx bx-x mr-1'></i> Limpiar búsqueda
                    </button>
                </div>
            </td>
        </tr>

        {{-- PAGINACIÓN ALPINE LIMPIA DE 15 EN 15 --}}
        <x-slot name="pagination">
            <div x-show="!search.trim() && totalPages > 1" class="flex flex-col sm:flex-row items-center justify-between gap-3 w-full py-2">
                <span class="text-sm text-gray-500">
                    Mostrando <span class="font-medium text-gray-700" x-text="(page - 1) * perPage + 1"></span> a 
                    <span class="font-medium text-gray-700" x-text="Math.min(page * perPage, total)"></span> de 
                    <span class="font-medium text-gray-700" x-text="total"></span> actas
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

    {{-- MODAL DE AYUDA --}}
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
                            <h3 class="text-xl font-bold text-gray-900">Guía del Módulo de Actas</h3>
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
                                    <i class='bx bx-check-shield text-teal-500'></i> Propósito del Módulo
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Este módulo actúa como una bitácora técnica. Permite al personal de <strong>IMDEBRUZ</strong> llevar un control detallado de las visitas de inspección realizadas a las diferentes escuelas deportivas, validando qué disciplinas están activas en qué comunidades.
                                </p>
                            </section>

                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 mb-3">Herramientas Especiales</h4>
                                <div class="grid gap-4">
                                    <div class="flex gap-3">
                                        <div class="shrink-0">
                                            <div class="h-8 w-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center border border-red-200">
                                                <i class='bx bxs-file-pdf text-lg'></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h5 class="text-sm font-bold text-slate-800">Exportación a PDF</h5>
                                            <p class="text-xs text-gray-600 mt-1">
                                                Puedes generar un reporte oficial descargable haciendo clic en el botón <strong>"Reporte"</strong> superior. Si utilizas la barra de búsqueda (por ejemplo, buscando una escuela específica), el PDF se generará únicamente con esos resultados filtrados.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex gap-3 mt-2">
                                        <div class="shrink-0">
                                            <div class="h-8 w-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center border border-blue-200">
                                                <i class='bx bx-show text-lg'></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h5 class="text-sm font-bold text-slate-800">Visualización de Evidencia</h5>
                                            <p class="text-xs text-gray-600 mt-1">
                                                Haciendo clic en el ícono del "ojo" en la columna de acciones, podrás ver el detalle completo del acta, incluyendo observaciones técnicas y evidencias anexas recabadas durante la visita.
                                            </p>
                                        </div>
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

    {{-- MODAL DE ELIMINACIÓN --}}
    <div x-data="{ open: @entangle('modalEliminar') }" x-show="open" class="relative z-[70]" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-trash text-2xl text-red-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-slate-900" id="modal-title">
                                    Eliminar Acta de Verificación
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-slate-500">
                                        ¿Estás seguro de que deseas eliminar el acta del club <span class="font-bold text-slate-800">"{{ $nombreClubAEliminar }}"</span> con fecha <b>{{ $fechaActaAEliminar }}</b>? 
                                        <br><br> 
                                        <span class="font-bold text-red-600">Esta acción no se puede deshacer.</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-slate-100">
                        <button wire:click="eliminar" type="button" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="eliminar">Sí, eliminar</span>
                            <span wire:loading wire:target="eliminar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Eliminando...</span>
                        </button>
                        <button wire:click="cerrarModalEliminar" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-colors">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>