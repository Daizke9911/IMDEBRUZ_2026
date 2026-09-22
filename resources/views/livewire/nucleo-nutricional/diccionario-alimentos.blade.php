<div x-data="{ 
    search: '',
    showHelp: false,
    normalizar(texto) {
        return (texto || '')
            .toString()
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();
    },
    hayCoincidencias() {
        if (!this.search || !this.search.trim()) return true;
        const q = this.normalizar(this.search);
        const grupos = document.querySelectorAll('[data-grupo-search]');
        for (let g of grupos) {
            const txt = this.normalizar(g.getAttribute('data-grupo-search'));
            if (txt.includes(q)) return true;
        }
        return false;
    }
}">

    {{-- FILA SUPERIOR: TÍTULO Y BOTONES --}}
    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
                Diccionario de Alimentos
            </h2>
            <p class="text-sm text-gray-500 mt-1">Catálogo nutricional central para la estructuración de dietas en <strong>IMDEBRUZ</strong>.</p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <button type="button" wire:click="abrirModalGrupo"
                class="bg-white hover:bg-gray-50 text-slate-700 border border-gray-300 px-4 py-2.5 rounded-lg flex justify-center items-center transition-colors shadow-sm font-bold text-sm">
                <i class='bx bx-layer-plus text-lg mr-2'></i>
                <span class="whitespace-nowrap">Nuevo Grupo</span>
            </button>
            <button type="button" wire:click="abrirModalAlimento"
                class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2.5 rounded-lg flex justify-center items-center transition-colors shadow-sm font-bold text-sm">
                <i class='bx bx-plus text-lg mr-2'></i>
                <span class="whitespace-nowrap">Nuevo Alimento</span>
            </button>
            
            <button @click="showHelp = true" type="button" 
                class="flex items-center justify-center h-[42px] w-[42px] bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none shrink-0" 
                title="Guía del Diccionario">
                <i class='bx bx-info-circle text-2xl'></i>
            </button>
        </div>
    </div>

    <div wire:ignore>
        <x-tabs.index>
            <x-tabs.link route="nucleo-nutricional.index" icon="bx bx-leaf">
                Núcleo Nutricional
            </x-tabs.link>

            <x-tabs.link route="nucleo-nutricional.diccionario" icon="bx bx-book-bookmark">
                Diccionario de Alimentos
            </x-tabs.link>

            <x-tabs.link route="nucleo-nutricional.estadisticas" icon="bx bx-pie-chart">
                Estadísticas
            </x-tabs.link>
        </x-tabs.index>
    </div>

    {{-- BARRA DE BÚSQUEDA GESTIONADA POR ALPINE --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-8">
        <div class="relative w-full md:w-1/2">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class='bx bx-search text-gray-400 text-lg'></i>
            </div>
            <input x-model="search" type="text" 
                class="block w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg leading-5 bg-gray-50 placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-colors" 
                placeholder="Buscar por nombre de alimento o grupo (ej. Pollo, Lácteos)...">
            
            <button x-show="search.length > 0" @click="search = ''" style="display: none;" type="button" 
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                <i class='bx bx-x text-xl'></i>
            </button>
        </div>
    </div>

    {{-- CATÁLOGO DE ALIMENTOS --}}
    <div class="space-y-4">
        @forelse($this->catalogo as $grupo)
            @php
                $textosAlimentos = $grupo->alimentos->map(function($a) {
                    return ($a->nombre ?? '') . ' ' . ($a->descripcion_casa ?? '');
                })->implode(' ');

                $grupoTexto = trim(($grupo->nombre ?? '') . ' ' . $textosAlimentos);
            @endphp
            
            <div wire:key="grupo-{{ $grupo->id }}-{{ $grupo->alimentos->count() }}" 
                 data-grupo-nombre="{{ $grupo->nombre }}"
                 data-grupo-search="{{ $grupoTexto }}"
                 x-data="{ 
                     openManual: null,
                     lastSearch: '',
                     page: 1,
                     perPage: 15,
                     total: {{ $grupo->alimentos->count() }},
                     get totalPages() { return Math.ceil(this.total / this.perPage); },
                     
                     coincide() {
                         if (!this.search || !this.search.trim()) return true;
                         const q = this.normalizar(this.search);
                         const grupoData = this.normalizar(this.$el.getAttribute('data-grupo-search'));
                         return grupoData.includes(q);
                     },
                     
                     get isOpen() {
                         const q = (this.search || '').trim();
                         // Si la búsqueda cambia, se resetea la anulación manual
                         if (q !== this.lastSearch) {
                             this.lastSearch = q;
                             this.openManual = null;
                         }
                         if (q) {
                             return this.openManual !== null ? this.openManual : this.coincide();
                         }
                         return this.openManual ?? false;
                     },
                     
                     toggle() {
                         this.openManual = !this.isOpen;
                     },
                     
                     filaVisible(rowEl, pageOfItem) {
                         if (!this.search || !this.search.trim()) {
                             return this.page === pageOfItem;
                         }
                         const q = this.normalizar(this.search);
                         const grupoNom = this.normalizar(this.$el.getAttribute('data-grupo-nombre'));
                         
                         // Si coincide el nombre del grupo completo, mostrar todos sus alimentos
                         if (grupoNom.includes(q)) {
                             return true;
                         }
                         
                         // Si la búsqueda es específica de alimento, mostrar solo las filas que coincidan
                         const itemTexto = this.normalizar(rowEl ? rowEl.getAttribute('data-search') : '');
                         return itemTexto.includes(q);
                     }
                 }" 
                 x-show="coincide()"
                 x-transition.opacity.duration.150ms
                 class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden transition-all duration-200">
                
                {{-- CABECERA DEL GRUPO --}}
                <div @click="toggle()" class="w-full bg-slate-50 px-6 py-4 flex justify-between items-center hover:bg-slate-100 transition-colors cursor-pointer select-none">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <i class='bx' :class="isOpen ? 'bx-folder-open text-teal-600' : 'bx-folder text-teal-500'"></i> 
                        {{ $grupo->nombre }}
                    </h3>
                    <div class="flex items-center gap-4">
                        <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-800 shadow-sm border border-teal-200">
                            {{ $grupo->alimentos->count() }} Alimentos
                        </span>
                        
                        {{-- BOTONES DE ACCIÓN PARA EL GRUPO --}}
                        <div class="flex items-center gap-1 border-l border-gray-300 pl-3">
                            <button type="button" wire:click.stop="editarGrupo({{ $grupo->id }})" 
                                class="text-blue-500 hover:text-blue-700 hover:bg-blue-50 p-1.5 rounded transition-colors focus:outline-none" title="Editar Grupo">
                                <i class='bx bx-edit text-xl'></i>
                            </button>
                            <button type="button" wire:click.stop="confirmarEliminacionGrupo({{ $grupo->id }})" 
                                class="text-red-500 hover:text-red-700 hover:bg-red-50 p-1.5 rounded transition-colors focus:outline-none" title="Eliminar Grupo">
                                <i class='bx bx-trash text-xl'></i>
                            </button>
                        </div>

                        <i class='bx bx-chevron-down text-2xl text-gray-400 transition-transform duration-300' :class="isOpen ? 'rotate-180' : ''"></i>
                    </div>
                </div>

                {{-- CONTENIDO DESPLEGABLE --}}
                <div x-show="isOpen" x-collapse style="display: none;" class="border-t border-gray-200">
                    @if($grupo->alimentos->count() > 0)
                        
                        <x-tabla class="mb-0">
                            <x-slot name="head">
                                <x-tabla.heading class="text-left">Alimento</x-tabla.heading>
                                <x-tabla.heading class="text-center">Porción Sugerida</x-tabla.heading>
                                <x-tabla.heading class="text-center">Calorías</x-tabla.heading>
                                <x-tabla.heading class="text-center text-red-500">Proteínas</x-tabla.heading>
                                <x-tabla.heading class="text-center text-amber-500">Carbs</x-tabla.heading>
                                <x-tabla.heading class="text-center text-blue-500">Grasas</x-tabla.heading>
                                <x-tabla.heading class="text-center text-green-600">Fibra</x-tabla.heading>
                                <x-tabla.heading class="text-center">Acciones</x-tabla.heading>
                            </x-slot>

                            @foreach($grupo->alimentos as $index => $alimento)
                                @php 
                                    $pageOfItem = ceil(($index + 1) / 15);
                                    $alimentoSearchText = trim(($alimento->nombre ?? '') . ' ' . ($alimento->descripcion_casa ?? ''));
                                @endphp
                                
                                <x-tabla.row 
                                    data-search="{{ $alimentoSearchText }}"
                                    x-show="filaVisible($el, {{ $pageOfItem }})"
                                >
                                    
                                    <x-tabla.cell mobileLabel="Alimento">
                                        <div class="text-sm font-bold text-slate-900">{{ $alimento->nombre }}</div>
                                        @if($alimento->descripcion_casa)
                                            <div class="text-xs text-gray-500 mt-0.5">{{ $alimento->descripcion_casa }}</div>
                                        @endif
                                    </x-tabla.cell>
                                    
                                    <x-tabla.cell mobileLabel="Porción Sugerida" class="lg:text-center">
                                        <span class="text-sm font-medium text-slate-700 bg-slate-50 border border-slate-100 px-2 py-1 rounded">
                                            {{ $alimento->porcion_sugerida }} {{ $alimento->unidad_medida }}
                                        </span>
                                    </x-tabla.cell>
                                    
                                    <x-tabla.cell mobileLabel="Calorías" class="lg:text-center">
                                        <span class="text-sm font-black text-slate-800">
                                            {{ $alimento->kcal_reales }} <span class="text-[10px] text-gray-400 font-normal">kcal</span>
                                        </span>
                                    </x-tabla.cell>
                                    
                                    <x-tabla.cell mobileLabel="Proteínas" class="lg:text-center">
                                        <span class="text-sm font-bold text-red-600 bg-red-50 border border-red-100 px-2 py-1 rounded">
                                            {{ $alimento->proteinas_reales }}g
                                        </span>
                                    </x-tabla.cell>
                                    
                                    <x-tabla.cell mobileLabel="Carbs" class="lg:text-center">
                                        <span class="text-sm font-bold text-amber-600 bg-amber-50 border border-amber-100 px-2 py-1 rounded">
                                            {{ $alimento->carbohidratos_r }}g
                                        </span>
                                    </x-tabla.cell>
                                    
                                    <x-tabla.cell mobileLabel="Grasas" class="lg:text-center">
                                        <span class="text-sm font-bold text-blue-600 bg-blue-50 border border-blue-100 px-2 py-1 rounded">
                                            {{ $alimento->grasas_reales }}g
                                        </span>
                                    </x-tabla.cell>

                                    <x-tabla.cell mobileLabel="Fibra" class="lg:text-center">
                                        <span class="text-sm font-bold text-green-600 bg-green-50 border border-green-100 px-2 py-1 rounded">
                                            {{ $alimento->fibra_reales }}g
                                        </span>
                                    </x-tabla.cell>

                                    <x-tabla.cell mobileLabel="Acciones" isActions>
                                        <div class="flex items-center justify-center space-x-2">
                                            <button type="button" wire:click="editarAlimento({{ $alimento->id }})" 
                                                class="text-blue-500 hover:text-blue-700 transition-colors p-1 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent focus:outline-none" title="Editar Alimento">
                                                <i class='bx bx-edit text-xl'></i>
                                            </button>
                                            <button type="button" wire:click="confirmarEliminacionAlimento({{ $alimento->id }})" 
                                                class="text-red-500 hover:text-red-700 transition-colors p-1 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent focus:outline-none" title="Eliminar Alimento">
                                                <i class='bx bx-trash text-xl'></i>
                                            </button>
                                        </div>
                                    </x-tabla.cell>

                                </x-tabla.row>
                            @endforeach
                        </x-tabla>
                        
                        {{-- PAGINACIÓN INTERNA (Se oculta al buscar para ver todas las coincidencias) --}}
                        @if($grupo->alimentos->count() > 15)
                            <div x-show="!search.trim()" class="px-6 py-3 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-3">
                                <span class="text-sm text-gray-500">
                                    Mostrando <span class="font-medium text-gray-700" x-text="(page - 1) * perPage + 1"></span> a 
                                    <span class="font-medium text-gray-700" x-text="Math.min(page * perPage, total)"></span> de 
                                    <span class="font-medium text-gray-700">{{ $grupo->alimentos->count() }}</span> alimentos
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
                        @endif

                    @else
                        <div class="p-8 text-center text-gray-500 text-sm bg-white">
                            No hay alimentos registrados en este grupo o no coinciden con la búsqueda.
                        </div>
                    @endif
                </div>
            </div>
            
        @empty
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 border-dashed p-12 text-center">
                <i class='bx bx-book-open text-6xl text-gray-300 mb-4'></i>
                <h3 class="text-lg font-bold text-slate-800 mb-1">Diccionario Vacío</h3>
                <p class="text-sm text-gray-500 max-w-md mx-auto">No se encontraron grupos ni alimentos. Comienza creando un Grupo Alimenticio y luego agrégale los alimentos.</p>
            </div>
        @endforelse

        {{-- EMPTY STATE DINÁMICO DE BÚSQUEDA (0 coincidencias) --}}
        <div x-show="search.trim() && !hayCoincidencias()" style="display: none;" 
             class="bg-white rounded-xl shadow-sm border border-gray-200 border-dashed p-12 text-center">
            <i class='bx bx-search-alt text-5xl text-gray-300 mb-3'></i>
            <h3 class="text-base font-bold text-slate-800 mb-1">Sin coincidencias</h3>
            <p class="text-sm text-gray-500 max-w-md mx-auto">
                No se encontraron alimentos ni grupos que contengan "<span class="font-semibold text-slate-700" x-text="search"></span>".
            </p>
            <button type="button" @click="search = ''" class="mt-4 inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 transition-colors">
                <i class='bx bx-x mr-1'></i> Limpiar búsqueda
            </button>
        </div>

        {{-- PAGINACIÓN GLOBAL (Se oculta al buscar) --}}
        <div x-show="!search.trim()">
            @if($this->catalogo->hasPages())
                <div class="mt-6">
                    {{ $this->catalogo->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- MODAL 1: NUEVO / EDITAR GRUPO --}}
    <div x-data="{ show: @entangle('modalGrupo') }" x-show="show" x-cloak
        class="fixed inset-0 z-[60] flex items-center justify-center p-4" style="display:none;">
        <div class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity" @click="show = false" x-show="show" x-transition.opacity></div>

        <div x-show="show" x-transition
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md border border-gray-100 overflow-hidden">
            
            <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i class='bx bx-layer-plus text-teal-600 text-xl'></i> 
                    {{ $edit_grupo_id ? 'Editar Grupo' : 'Nuevo Grupo' }}
                </h3>
                <button type="button" @click="show = false" class="text-gray-400 hover:text-red-500 focus:outline-none"><i class='bx bx-x text-3xl'></i></button>
            </div>

            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Nombre del Grupo <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="grupo_nombre" placeholder="Ej: Proteínas Magras, Frutas, Lácteos..."
                        class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-2 shadow-sm">
                    @error('grupo_nombre') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end gap-3">
                <button type="button" @click="show = false" class="px-5 py-2.5 rounded-lg border border-gray-300 bg-white text-sm font-bold text-slate-700 hover:bg-gray-50 transition-colors">Cancelar</button>
                <button type="button" wire:click="guardarGrupo" wire:loading.attr="disabled" class="px-5 py-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-sm font-bold text-white transition-colors">
                    <span wire:loading.remove wire:target="guardarGrupo">
                        {{ $edit_grupo_id ? 'Guardar Cambios' : 'Crear Grupo' }}
                    </span>
                    <span wire:loading wire:target="guardarGrupo">Guardando...</span>
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL 2: NUEVO / EDITAR ALIMENTO --}}
    <div x-data="{ show: @entangle('modalAlimento') }" x-show="show" x-cloak
        class="fixed inset-0 z-[70] flex items-center justify-center p-4" style="display:none;">
        <div class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity" @click="show = false" x-show="show" x-transition.opacity></div>

        <div x-show="show" x-transition
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-gray-100 overflow-hidden flex flex-col max-h-[90vh]">
            
            <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center shrink-0">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i class='bx bx-plus-circle text-teal-600 text-xl'></i> 
                    {{ $edit_alimento_id ? 'Editar Alimento' : 'Registrar Alimento' }}
                </h3>
                <button type="button" @click="show = false" class="text-gray-400 hover:text-red-500 focus:outline-none"><i class='bx bx-x text-3xl'></i></button>
            </div>

            <div class="p-6 overflow-y-auto space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Grupo Alimenticio <span class="text-red-500">*</span></label>
                        <x-select-search 
                            wire:model="alimento_grupo_id" 
                            :options="$this->gruposSelect->map(fn($g) => ['id' => $g->id, 'nombre' => $g->nombre])" 
                            placeholder="-- Seleccione un grupo --"
                            searchPlaceholder="Buscar grupo..."
                            color="teal" 
                            wire:key="select-grupo-{{ count($this->gruposSelect) }}"
                        />
                        @error('alimento_grupo_id') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Nombre del Alimento <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="alimento_nombre" placeholder="Ej: Pechuga de Pollo" class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-2.5 shadow-sm">
                        @error('alimento_nombre') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Medida Casera (Opcional)</label>
                        <input type="text" wire:model="alimento_descripcion_casa" placeholder="Ej: 1 filete mediano" class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-2.5 shadow-sm">
                        @error('alimento_descripcion_casa') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Porción Sugerida <span class="text-red-500">*</span></label>
                        <input type="number" step="0.1" wire:model="alimento_porcion_sugerida" placeholder="Ej: 100" class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-2.5 shadow-sm">
                        @error('alimento_porcion_sugerida') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Unidad de Medida <span class="text-red-500">*</span></label>
                        <select wire:model="alimento_unidad_medida" class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-2.5 shadow-sm">
                            <option value="g">Gramos (g)</option>
                            <option value="ml">Mililitros (ml)</option>
                            <option value="taza">Taza</option>
                            <option value="unidad">Unidad</option>
                            <option value="cucharada">Cucharada</option>
                        </select>
                        @error('alimento_unidad_medida') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4 mt-2">
                    <h4 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2"><i class='bx bx-pie-chart-alt-2 text-teal-500'></i> Aporte por Porción</h4>
                    
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 bg-slate-50 p-4 rounded-xl border border-gray-200">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Calorías (kcal)</label>
                            <input type="number" step="1" wire:model="alimento_kcal_reales" class="block w-full rounded-md border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-1.5">
                            @error('alimento_kcal_reales') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-red-600 mb-1">Proteínas (g)</label>
                            <input type="number" step="0.1" wire:model="alimento_proteinas_reales" class="block w-full rounded-md border-red-300 focus:border-red-500 focus:ring-red-500 sm:text-sm py-1.5 bg-red-50/50">
                            @error('alimento_proteinas_reales') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-amber-600 mb-1">Carbs (g)</label>
                            <input type="number" step="0.1" wire:model="alimento_carbohidratos_reales" class="block w-full rounded-md border-amber-300 focus:border-amber-500 focus:ring-amber-500 sm:text-sm py-1.5 bg-amber-50/50">
                            @error('alimento_carbohidratos_reales') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-blue-600 mb-1">Grasas (g)</label>
                            <input type="number" step="0.1" wire:model="alimento_grasas_reales" class="block w-full rounded-md border-blue-300 focus:border-blue-500 focus:ring-blue-500 sm:text-sm py-1.5 bg-blue-50/50">
                            @error('alimento_grasas_reales') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                        </div>
                    
                        <div>
                            <label class="block text-xs font-bold text-green-600 mb-1">Fibra (g)</label>
                            <input type="number" step="0.1" wire:model="alimento_fibra_reales" class="block w-full rounded-md border-green-300 focus:border-green-500 focus:ring-green-500 sm:text-sm py-1.5 bg-green-50/50">
                            @error('alimento_fibra_reales') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

            </div>

            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end gap-3 shrink-0">
                <button type="button" @click="show = false" class="px-5 py-2.5 rounded-lg border border-gray-300 bg-white text-sm font-bold text-slate-700 hover:bg-gray-50 transition-colors">Cancelar</button>
                <button type="button" wire:click="guardarAlimento" wire:loading.attr="disabled" class="px-5 py-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-sm font-bold text-white transition-colors">
                    <span wire:loading.remove wire:target="guardarAlimento">
                        {{ $edit_alimento_id ? 'Guardar Cambios' : 'Registrar Alimento' }}
                    </span>
                    <span wire:loading wire:target="guardarAlimento">Guardando...</span>
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL DE ELIMINAR GRUPO --}}
    <div x-data="{ show: @entangle('modalEliminarGrupo') }" x-show="show" x-cloak
        class="fixed inset-0 z-[80] flex items-center justify-center p-4" style="display:none;">
        
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" @click="show = false" x-show="show"></div>

        <div x-show="show" x-transition
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md border border-gray-100 overflow-hidden">
            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                        <i class='bx bx-trash text-2xl text-red-600'></i>
                    </div>
                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                        <h3 class="text-lg font-bold leading-6 text-gray-900">Eliminar Grupo</h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">¿Estás seguro de que deseas eliminar este grupo? <span class="font-bold text-red-600">Dependiendo de tu base de datos, podría ser necesario eliminar sus alimentos primero.</span></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                <button type="button" wire:click="eliminarGrupo" wire:loading.attr="disabled"
                    class="inline-flex w-full justify-center rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors">
                    <span wire:loading.remove wire:target="eliminarGrupo">Eliminar</span>
                    <span wire:loading wire:target="eliminarGrupo">Eliminando...</span>
                </button>
                <button type="button" @click="show = false"
                    class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                    Cancelar
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL DE ELIMINAR ALIMENTO --}}
    <div x-data="{ show: @entangle('modalEliminarAlimento') }" x-show="show" x-cloak
        class="fixed inset-0 z-[80] flex items-center justify-center p-4" style="display:none;">
        
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" @click="show = false" x-show="show"></div>

        <div x-show="show" x-transition
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md border border-gray-100 overflow-hidden">
            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                        <i class='bx bx-trash text-2xl text-red-600'></i>
                    </div>
                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                        <h3 class="text-lg font-bold leading-6 text-gray-900">Eliminar Alimento</h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">¿Estás seguro de que deseas eliminar este alimento del diccionario? <span class="font-bold text-red-600">Esta acción no se puede deshacer.</span></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                <button type="button" wire:click="eliminarAlimento" wire:loading.attr="disabled"
                    class="inline-flex w-full justify-center rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors">
                    <span wire:loading.remove wire:target="eliminarAlimento">Eliminar</span>
                    <span wire:loading wire:target="eliminarAlimento">Eliminando...</span>
                </button>
                <button type="button" @click="show = false"
                    class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                    Cancelar
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL: GUÍA DEL DICCIONARIO --}}
    <div x-show="showHelp" @keydown.escape.window="showHelp = false"
         class="relative z-[100]" 
         aria-labelledby="modal-title-ayuda" role="dialog" aria-modal="true" 
         style="display: none;">
        
        <div x-show="showHelp" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="showHelp = false"
             class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                
                <div x-show="showHelp" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100 flex flex-col max-h-[85vh]">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center shrink-0">
                        <div class="flex items-center gap-3">
                            <div class="bg-teal-100 p-2.5 rounded-xl border border-teal-200">
                                <i class='bx bx-book-reader text-2xl text-teal-600'></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-slate-900">Guía del Diccionario de Alimentos</h3>
                                <p class="text-xs text-gray-500 font-medium">Instrucciones y Visión Estratégica del Catálogo.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button type="button" @click="showHelp = false" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                                <i class='bx bx-x text-3xl'></i>
                            </button>
                        </div>
                    </div>

                    <div class="p-6 overflow-y-auto bg-slate-50">
                        <div class="space-y-6">
                            
                            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm relative overflow-hidden">
                                <div class="absolute -right-5 -top-5 text-slate-100 text-7xl font-black select-none pointer-events-none">
                                    <i class='bx bx-target-lock text-slate-100/50 text-8xl'></i>
                                </div>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2">
                                    <i class='bx bx-compass text-teal-500 text-lg'></i> Propósito Estratégico
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    La existencia de este diccionario responde a la necesidad de <strong>estandarizar la gestión nutricional institucional</strong>. Su función principal es unificar los criterios calóricos y de macronutrientes del instituto, garantizando que todos los planes prescritos estén validados bajo la ciencia de la nutrición deportiva, eliminando anotaciones informales y empíricas.
                                </p>
                            </div>

                            <div class="bg-gradient-to-br from-teal-600 to-cyan-700 p-5 rounded-xl text-white shadow-md border border-teal-700/30 relative overflow-hidden">
                                <div class="absolute right-2 top-2 opacity-10 text-9xl pointer-events-none">
                                    <i class='bx bx-bot'></i>
                                </div>
                                <h4 class="font-bold flex items-center gap-2 mb-2 text-white text-base">
                                    <i class='bx bx-bot text-xl'></i> Alimentación del Chatbot Móvil (IA)
                                </h4>
                                <p class="text-sm text-teal-50/90 leading-relaxed">
                                    <strong>¡Muy importante!</strong> Cada grupo y alimento registrado aquí actúa como el <strong>Dataset de Entrenamiento</strong> del Asistente Virtual Inteligente (Chatbot) integrado en la aplicación móvil de los atletas. Cuando un deportista interactúe con la IA para consultar equivalencias o registrar sus comidas diarias, el Chatbot utilizará de manera estricta los macronutrientes, porciones y fibras de este diccionario para responder con precisión matemática. ¡Una data limpia asegura un chatbot inteligente!
                                </p>
                            </div>

                            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-3">
                                    <i class='bx bx-sitemap text-teal-500 text-lg'></i> ¿Cómo se organiza?
                                </h4>
                                <ul class="space-y-4 text-sm text-gray-600">
                                    <li class="flex items-start gap-2.5">
                                        <i class='bx bxs-folder text-teal-500 mt-0.5 text-lg'></i>
                                        <div>
                                            <strong class="text-slate-800 block mb-0.5">Grupos Alimenticios (Carpetas)</strong>
                                            Son las categorías principales (Ej: <em>Proteínas Magras, Frutas, Lácteos</em>). Debes crear al menos un grupo antes de poder registrar un alimento.
                                        </div>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <i class='bx bxs-food-menu text-teal-500 mt-0.5 text-lg'></i>
                                        <div>
                                            <strong class="text-slate-800 block mb-0.5">Alimentos (Registros basados en 100g)</strong>
                                            Son los ítems individuales extraídos de la Tabla de Composición de Alimentos (TCA). Contienen los valores reales de calorías, proteínas, carbohidratos, grasas y fibra.
                                        </div>
                                    </li>
                                </ul>
                            </div>

                            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm relative overflow-hidden">
                                <div class="absolute -right-4 -bottom-4 opacity-[0.03] pointer-events-none">
                                    <i class='bx bx-pie-chart-alt-2 text-9xl'></i>
                                </div>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-3">
                                    <i class='bx bx-ruler text-amber-500 text-lg'></i> Control Glucémico y Macros
                                </h4>
                                <p class="text-sm text-gray-600 mb-4 leading-relaxed">
                                    Además de los tres macronutrientes energéticos clásicos, este catálogo incorpora el registro obligatorio de la <strong>Fibra Alimentaria</strong>, un parámetro crítico para el control de la carga glucémica y la salud intestinal de los atletas de alta competencia.
                                </p>
                                <div class="grid grid-cols-4 gap-2 text-center">
                                    <div class="bg-red-50 py-2 px-1 rounded-lg border border-red-100">
                                        <span class="block text-[10px] font-bold text-red-700 uppercase tracking-wider">Proteínas</span>
                                    </div>
                                    <div class="bg-amber-50 py-2 px-1 rounded-lg border border-amber-100">
                                        <span class="block text-[10px] font-bold text-amber-700 uppercase tracking-wider">Carbs</span>
                                    </div>
                                    <div class="bg-blue-50 py-2 px-1 rounded-lg border border-blue-100">
                                        <span class="block text-[10px] font-bold text-blue-700 uppercase tracking-wider">Grasas</span>
                                    </div>
                                    <div class="bg-green-50 py-2 px-1 rounded-lg border border-green-100">
                                        <span class="block text-[10px] font-bold text-green-700 uppercase tracking-wider">Fibra</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    
                    <div class="bg-white px-6 py-4 flex justify-end border-t border-gray-100 shrink-0">
                        <button @click="showHelp = false" type="button" class="px-6 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold rounded-lg transition-colors shadow-sm focus:outline-none">
                            Entendido
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>