<div x-data="{ 
    showHelp: false,
    search: '',
    page: 1,
    perPage: 15,
    total: {{ $cargos->count() }},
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
}" class="max-w-7xl mx-auto">

    <div class="flex flex-col md:flex-row justify-between md:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Administración de Cargos</h2>
            <p class="text-sm text-gray-500 mt-1">Gestiona los puestos de trabajo disponibles para el personal directivo y administrativo.</p>
        </div>
    </div>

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

    {{-- LAYOUT DIVIDIDO --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-lg:min-h-screen">
        
        {{-- COLUMNA IZQUIERDA: FORMULARIO --}}
        <div class="col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden sticky top-6">
                
                {{-- CABECERA DEL FORMULARIO --}}
                <div class="bg-slate-50 px-6 py-4 border-b border-gray-100 flex items-center transition-colors duration-300">
                    <div class="h-8 w-8 rounded-lg flex items-center justify-center mr-3 border {{ $modoEdicion ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-teal-50 text-teal-600 border-teal-100' }}">
                        <i class='bx {{ $modoEdicion ? 'bx-edit' : 'bx-plus' }} text-xl'></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">{{ $modoEdicion ? 'Editar Cargo' : 'Nuevo Cargo' }}</h3>
                </div>

                <form wire:submit.prevent="guardar" class="p-6 space-y-4">
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nombre del Cargo *</label>
                        <input type="text" wire:model="nombre_cargo" class="block w-full rounded-lg border-slate-300 shadow-sm sm:text-sm bg-gray-50 focus:bg-white transition-colors {{ $modoEdicion ? 'focus:border-blue-500 focus:ring-blue-500' : 'focus:border-teal-500 focus:ring-teal-500' }}" placeholder="Ej: Coordinador Deportivo">
                        @error('nombre_cargo') <span class="text-red-500 text-xs font-medium mt-1 flex items-center"><i class='bx bx-error-circle mr-1'></i>{{ $message }}</span> @enderror
                        
                        @if($modoEdicion && $cargo_id == 1)
                            <div class="mt-2 flex items-start gap-1 p-2 bg-blue-50 border border-blue-100 rounded-lg">
                                <i class='bx bx-info-circle text-blue-600 mt-0.5'></i>
                                <p class="text-[11px] text-blue-800 font-medium leading-tight">Estás editando el cargo principal. Su nombre puede cambiar, pero no puede ser eliminado.</p>
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Descripción (Opcional)</label>
                        <textarea wire:model="descripcion" rows="3" class="block w-full rounded-lg border-slate-300 shadow-sm sm:text-sm bg-gray-50 focus:bg-white transition-colors {{ $modoEdicion ? 'focus:border-blue-500 focus:ring-blue-500' : 'focus:border-teal-500 focus:ring-teal-500' }}" placeholder="Breve descripción de las funciones..."></textarea>
                        @error('descripcion') <span class="text-red-500 text-xs font-medium mt-1 flex items-center"><i class='bx bx-error-circle mr-1'></i>{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-2 flex flex-col space-y-3">
                        @if(!$modoEdicion)
                            <button type="submit" class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors" wire:loading.attr="disabled" wire:target="guardar">
                                <span wire:loading.remove wire:target="guardar"><i class='bx bx-save mr-2 text-lg'></i> Registrar Cargo</span>
                                <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin mr-2 text-lg'></i> Procesando...</span>
                            </button>
                        @else
                            <div class="flex space-x-3 mt-2">
                                <button type="button" wire:click="cancelarEdicion" class="w-1/2 flex justify-center items-center py-2 px-4 border border-slate-300 rounded-lg shadow-sm text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 transition-colors">
                                    Cancelar
                                </button>
                                <button type="submit" class="w-1/2 flex justify-center items-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-blue-500 hover:bg-blue-600 transition-colors" wire:loading.attr="disabled" wire:target="guardar">
                                    <span wire:loading.remove wire:target="guardar"><i class='bx bx-check mr-1 text-lg'></i> Actualizar</span>
                                    <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin text-lg'></i></span>
                                </button>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- COLUMNA DERECHA: TABLA Y BUSCADOR --}}
        <div class="col-span-1 lg:col-span-2 flex flex-col">
            
            {{-- BARRA DE BÚSQUEDA ALPINE --}}
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-4 flex items-center">
                <div class="flex-1 relative max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class='bx bx-search text-slate-400'></i>
                    </div>
                    <input x-model="search" @input="page = 1" type="text" class="block w-full pl-10 pr-10 py-2.5 border border-slate-300 rounded-lg text-sm bg-gray-50 focus:bg-white focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 transition-colors" placeholder="Buscar cargo o descripción...">
                    
                    <button x-show="search.length > 0" @click="search = ''; page = 1;" style="display: none;" type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-red-500 transition-colors">
                        <i class='bx bx-x text-xl'></i>
                    </button>
                </div>

                {{-- BOTÓN DE AYUDA --}}
                <button @click="showHelp = true" class="ml-2 flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                    <i class='bx bx-info-circle text-xl'></i>
                </button>
            </div>

            <div class="flex-1">
                <x-tabla>
                    <x-slot name="head">
                        <x-tabla.heading class="rounded-tl-xl w-1/2">
                            Cargo
                        </x-tabla.heading>
                        
                        <x-tabla.heading class="text-center">
                            Trabajadores
                        </x-tabla.heading>
                        
                        <x-tabla.heading class="text-center rounded-tr-xl">
                            Acciones
                        </x-tabla.heading>
                    </x-slot>

                    @forelse($cargos as $index => $cargo)
                        @php
                            $pageOfItem = ceil(($index + 1) / 15);
                            $textoCargo = trim($cargo->nombre_cargo . ' ' . ($cargo->descripcion ?? ''));
                        @endphp

                        <x-tabla.row 
                            x-show="filaVisible($el, {{ $pageOfItem }})"
                            data-search="{{ $textoCargo }}"
                            style="{{ $pageOfItem == 1 ? '' : 'display: none;' }}"
                            class="{{ $cargo->id === $cargo_id && $modoEdicion ? 'bg-blue-50/50' : '' }}"
                        >
                            
                            <x-tabla.cell mobileLabel="Cargo">
                                <div class="font-bold text-gray-800 flex items-center">
                                    @if($cargo->id == 1)
                                        <i class='bx bxs-star text-blue-500 mr-1.5' title="Cargo Principal"></i>
                                    @endif
                                    {{ ucfirst($cargo->nombre_cargo) }}
                                </div>
                                @if($cargo->descripcion)
                                    <div class="text-xs text-gray-500 mt-1 truncate max-w-xs" title="{{ $cargo->descripcion }}">{{ $cargo->descripcion }}</div>
                                @endif
                            </x-tabla.cell>
                            
                            <x-tabla.cell mobileLabel="Trabajadores" class="md:text-center">
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $cargo->trabajadores_count > 0 ? 'bg-teal-50 text-teal-700 border-teal-200' : 'bg-slate-100 text-slate-500 border-slate-200' }}">
                                    {{ $cargo->trabajadores_count }}
                                </span>
                            </x-tabla.cell>
                            
                            <x-tabla.cell mobileLabel="Acciones" isActions>
                                <div class="flex items-center justify-end md:justify-center space-x-2">
                                    @if($cargo->id !== 1)
                                        <button wire:click="editar({{ $cargo->id }})" class="text-blue-500 hover:text-blue-700 transition-colors p-1.5 bg-white md:bg-transparent rounded-md shadow-sm md:shadow-none border border-gray-200 md:border-transparent" title="Editar Cargo">
                                            <i class='bx bx-edit-alt text-xl'></i>
                                        </button>
                                        <button wire:click="confirmarEliminacion({{ $cargo->id }})" class="text-red-600 hover:bg-red-50 transition-colors p-1.5 bg-white md:bg-transparent rounded-md shadow-sm md:shadow-none border border-gray-200 md:border-transparent" title="Eliminar Cargo">
                                            <i class='bx bx-trash text-xl'></i>
                                        </button>
                                    @else
                                        <button wire:click="editar({{ $cargo->id }})" class="text-blue-500 hover:text-blue-700 transition-colors p-1.5 bg-white md:bg-transparent rounded-md shadow-sm md:shadow-none border border-gray-200 md:border-transparent" title="Editar Nombre del Cargo Principal">
                                            <i class='bx bx-edit-alt text-xl'></i>
                                        </button>
                                        <button disabled class="text-slate-300 p-1.5 bg-white md:bg-transparent rounded-md shadow-sm md:shadow-none border border-gray-100 md:border-transparent cursor-not-allowed" title="El cargo principal no puede ser eliminado">
                                            <i class='bx bx-trash text-xl'></i>
                                        </button>
                                    @endif
                                </div>
                            </x-tabla.cell>

                        </x-tabla.row>
                    @empty
                        <x-tabla.row>
                            <td colspan="3" class="p-12 block md:table-cell text-center text-slate-500 border-none bg-white">
                                <div class="flex flex-col items-center justify-center w-full">
                                    <div class="h-16 w-16 bg-slate-50 rounded-full flex items-center justify-center mb-3 border border-slate-100">
                                        <i class='bx bx-briefcase text-4xl text-slate-300'></i>
                                    </div>
                                    <p class="text-lg font-medium text-slate-600">No hay cargos registrados</p>
                                    <p class="text-sm mt-1">Usa el panel lateral para registrar el primer cargo administrativo.</p>
                                </div>
                            </td>
                        </x-tabla.row>
                    @endforelse

                    {{-- FILA CUANDO NO HAY COINCIDENCIAS EN ALPINE --}}
                    <tr x-show="sinResultados()" style="display: none;">
                        <td colspan="3" class="p-12 text-center text-slate-500 border-none bg-white">
                            <div class="flex flex-col items-center justify-center w-full">
                                <i class='bx bx-search-alt text-5xl mb-3 text-slate-300'></i>
                                <p class="text-base font-bold text-slate-700">Sin coincidencias</p>
                                <p class="text-xs text-gray-400 mt-1">No se encontraron cargos que coincidan con "<span class="font-semibold text-slate-700" x-text="search"></span>".</p>
                                <button type="button" @click="search = ''; page = 1;" class="mt-3 inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 transition-colors">
                                    <i class='bx bx-x mr-1'></i> Limpiar filtro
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
                                <span class="font-medium text-gray-700" x-text="total"></span> cargos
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
            </div>
        </div>

    </div>

    {{-- MODAL DE AYUDA --}}
    <div x-show="showHelp" @keydown.escape.window="showHelp = false" class="relative z-[60]" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="showHelp" x-transition.opacity @click="showHelp = false" class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="showHelp" x-transition class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl border border-gray-100">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-teal-100 p-2 rounded-lg">
                                <i class='bx bx-info-circle text-2xl text-teal-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía de Cargos</h3>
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

                    <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto space-y-5">
                        <p class="text-sm text-gray-600 leading-relaxed">
                            Este módulo te permite crear y administrar el catálogo de <strong>Puestos de Trabajo</strong> de IMDEBRUZ. Estos cargos se asignan posteriormente en el módulo de "Trabajadores".
                        </p>

                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                            <h4 class="font-bold text-blue-800 flex items-center mb-2">
                                <i class='bx bxs-star text-blue-500 mr-2'></i> El Cargo Principal
                            </h4>
                            <p class="text-sm text-blue-700">
                                Verás que uno de los cargos tiene una <strong>estrella amarilla</strong>. Este es el Cargo Principal del sistema (por lo general, el Administrador o Director). Por seguridad, <strong>este cargo puede ser renombrado, pero jamás eliminado</strong>.
                            </p>
                        </div>

                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <h4 class="font-bold text-slate-800 flex items-center mb-2">
                                <i class='bx bx-group text-slate-500 mr-2'></i> Conteo de Trabajadores
                            </h4>
                            <p class="text-sm text-gray-600">
                                La columna "Trabajadores" te muestra cuántas personas están activamente ocupando ese puesto. Al igual que en otros módulos, <strong>no podrás eliminar un cargo si actualmente hay trabajadores asignados a él</strong>.
                            </p>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="showHelp = false" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">Entendido</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DE CONFIRMACIÓN DE ELIMINACIÓN --}}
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
                                <h3 class="text-lg font-bold leading-6 text-slate-900">Eliminar Cargo</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-slate-500">¿Estás seguro de que deseas eliminar el cargo <span class="font-bold text-slate-800">"{{ $nombreCargoAEliminar }}"</span>? <span class="font-bold text-red-600">Esta acción no se puede deshacer</span>.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-slate-100">
                        <button wire:click="eliminar" type="button" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="eliminar">Sí, eliminar</span>
                            <span wire:loading wire:target="eliminar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Eliminando...</span>
                        </button>
                        <button wire:click="$set('modalEliminar', false)" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-colors">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>