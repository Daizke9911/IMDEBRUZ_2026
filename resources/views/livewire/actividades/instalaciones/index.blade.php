<div x-data="{ 
    showHelp: false,
    search: '',
    page: 1,
    perPage: 15,
    total: {{ $instalaciones->count() }},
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

    <div class="flex flex-col sm:flex-row justify-between sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Instalaciones y Canchas</h2>
            <p class="text-sm text-gray-500 mt-1">Gestiona los espacios deportivos del municipio administrados por <strong>IMDEBRUZ</strong>.</p>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 max-lg:min-h-screen">
        
        {{-- COLUMNA IZQUIERDA: FORMULARIO --}}
        <div class="w-full lg:w-1/3">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 sticky top-6">
                
                {{-- MODO CREAR --}}
                @if($modo === 'crear')
                    <div class="flex items-center mb-4 pb-3 border-b border-gray-100">
                        <div class="h-8 w-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center mr-3 border border-teal-100">
                            <i class='bx bx-plus text-xl'></i>
                        </div>
                        <h2 class="text-lg font-bold text-slate-800">Nueva Instalación</h2>
                    </div>
                    
                    <form wire:submit.prevent="guardar" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Nombre de la Instalación *</label>
                            <input type="text" wire:model="nombre_instalacion" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm bg-gray-50 focus:bg-white transition-colors" placeholder="Ej: Cancha Techada Centro">
                            @error('nombre_instalacion') <span class="text-red-500 text-xs font-medium mt-1 flex items-center"><i class='bx bx-error-circle mr-1'></i>{{ $message }}</span> @enderror
                        </div>
                        
                        {{-- COMUNIDAD Y DIRECCIÓN --}}
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <label class="block text-sm font-semibold text-slate-700">Comunidad o Sector *</label>
                                    <button type="button" x-data @click="$dispatch('abrir-modal-comunidad')" class="text-[11px] bg-teal-50 text-teal-700 hover:bg-teal-100 px-2 py-0.5 rounded border border-teal-200 font-bold transition flex items-center">
                                        <i class='bx bx-plus mr-1'></i> Añadir
                                    </button>
                                </div>
                                
                                <x-select-search 
                                    wire:model="comunidad_id" 
                                    :options="$this->comunidades->map(fn($c) => ['id' => $c->id, 'nombre' => $c->comunidad . ' - ' . ($c->parroquia->parroquia ?? 'Sin parroquia')])" 
                                    placeholder="Seleccione una comunidad..."
                                    searchPlaceholder="Buscar comunidad..."
                                    color="teal"
                                    wire:key="select-crear-comunidad-{{ count($this->comunidades) }}"
                                />

                                @error('comunidad_id') <span class="text-red-500 text-xs font-medium mt-1 flex items-center"><i class='bx bx-error-circle mr-1'></i>{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Dirección Específica</label>
                                <input type="text" wire:model="direccion" placeholder="Ej: Av. Principal, al lado de la escuela..." class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm bg-gray-50 focus:bg-white transition-colors">
                                @error('direccion') <span class="text-red-500 text-xs font-medium mt-1 flex items-center"><i class='bx bx-error-circle mr-1'></i>{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Descripción (Opcional)</label>
                            <textarea wire:model="descripcion" rows="2" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm bg-gray-50 focus:bg-white transition-colors" placeholder="Detalles de la instalación..."></textarea>
                            @error('descripcion') <span class="text-red-500 text-xs font-medium mt-1 flex items-center"><i class='bx bx-error-circle mr-1'></i>{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors mt-2" wire:loading.attr="disabled">
                            <i class='bx bx-save mr-2 text-lg'></i> Guardar Instalación
                        </button>
                    </form>

                {{-- MODO EDITAR --}}
                @elseif($modo === 'editar')
                    <div class="flex items-center mb-4 pb-3 border-b border-gray-100">
                        <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center mr-3 border border-blue-100">
                            <i class='bx bx-edit text-xl'></i>
                        </div>
                        <h2 class="text-lg font-bold text-slate-800">Editar Instalación</h2>
                    </div>

                    <form wire:submit.prevent="actualizar" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Nombre de la Instalación *</label>
                            <input type="text" wire:model="nombre_instalacion" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm bg-gray-50 focus:bg-white transition-colors">
                            @error('nombre_instalacion') <span class="text-red-500 text-xs font-medium mt-1 flex items-center"><i class='bx bx-error-circle mr-1'></i>{{ $message }}</span> @enderror
                        </div>
                        
                        {{-- COMUNIDAD Y DIRECCIÓN --}}
                        <div class="bg-blue-50/50 p-3 rounded-xl border border-blue-100/50 space-y-3">
                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <label class="block text-sm font-semibold text-slate-700">Comunidad o Sector *</label>
                                    <button type="button" @click="$dispatch('abrir-modal-comunidad')" class="text-[11px] bg-blue-100 text-blue-700 hover:bg-blue-200 px-2 py-0.5 rounded border border-blue-200 font-bold transition flex items-center">
                                        <i class='bx bx-plus mr-1'></i> Añadir
                                    </button>
                                </div>
                                
                                <x-select-search 
                                    wire:model="comunidad_id" 
                                    :options="$this->comunidades->map(fn($c) => ['id' => $c->id, 'nombre' => $c->comunidad . ' - ' . ($c->parroquia->parroquia ?? 'Sin parroquia')])" 
                                    placeholder="Seleccione una comunidad..."
                                    searchPlaceholder="Buscar comunidad..."
                                    color="blue"
                                    wire:key="select-editar-comunidad-{{ count($this->comunidades) }}"
                                />

                                @error('comunidad_id') <span class="text-red-500 text-xs font-medium mt-1 flex items-center"><i class='bx bx-error-circle mr-1'></i>{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Dirección Específica</label>
                                <input type="text" wire:model="direccion" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm bg-white transition-colors">
                                @error('direccion') <span class="text-red-500 text-xs font-medium mt-1 flex items-center"><i class='bx bx-error-circle mr-1'></i>{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Descripción (Opcional)</label>
                            <textarea wire:model="descripcion" rows="2" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm bg-gray-50 focus:bg-white transition-colors"></textarea>
                            @error('descripcion') <span class="text-red-500 text-xs font-medium mt-1 flex items-center"><i class='bx bx-error-circle mr-1'></i>{{ $message }}</span> @enderror
                        </div>
                        <div class="flex space-x-3 mt-6">
                            <button type="button" wire:click="cancelar" class="w-1/2 flex justify-center items-center py-2 px-4 border border-slate-300 rounded-lg shadow-sm text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 transition-colors">
                                Cancelar
                            </button>
                            <button type="submit" class="w-1/2 flex justify-center items-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-blue-500 hover:bg-blue-600 transition-colors" wire:loading.attr="disabled">
                                <i class='bx bx-check mr-1 text-lg'></i> Actualizar
                            </button>
                        </div>
                    </form>

                {{-- MODO VER --}}
                @elseif($modo === 'ver')
                    <div class="flex items-center mb-4 pb-3 border-b border-gray-100">
                        <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center mr-3 border border-blue-100">
                            <i class='bx bx-info-circle text-xl'></i>
                        </div>
                        <h2 class="text-lg font-bold text-slate-800">Detalles de Instalación</h2>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Nombre</label>
                            <p class="text-slate-900 font-bold bg-slate-50 p-3 rounded-lg border border-slate-100">{{ $nombre_instalacion }}</p>
                        </div>
                        
                        <div class="bg-teal-50/50 p-4 rounded-xl border border-teal-100/50">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1"><i class='bx bx-map text-teal-600 mr-1'></i> Ubicación Geográfica</label>
                            <p class="text-slate-900 font-medium">{{ $comunidad_nombre_ver }}</p>
                            @if($direccion)
                                <p class="mt-1.5 text-sm text-slate-600 bg-white p-2 rounded border border-slate-200">
                                    <i class='bx bx-directions text-slate-400 mr-1'></i> {{ $direccion }}
                                </p>
                            @endif
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Descripción</label>
                            <p class="text-slate-700 bg-slate-50 p-3 rounded-lg border border-slate-100 text-sm leading-relaxed">{{ $descripcion ?: 'Sin descripción registrada.' }}</p>
                        </div>
                        
                        <div class="mt-6 pt-4 border-t border-slate-100">
                            <button type="button" wire:click="cancelar" class="w-full flex justify-center items-center py-2 px-4 border border-slate-300 rounded-lg shadow-sm text-sm font-bold text-slate-700 bg-white hover:bg-slate-50 transition-colors">
                                <i class='bx bx-arrow-back mr-2 text-lg'></i> Volver al Registro
                            </button>
                        </div>
                    </div>
                @endif

            </div>
        </div>

        {{-- COLUMNA DERECHA: TABLA Y BUSCADOR --}}
        <div class="w-full lg:w-2/3">
            
            {{-- BARRA DE BÚSQUEDA GESTIONADA POR ALPINE --}}
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-4 flex items-center">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class='bx bx-search text-slate-400'></i>
                    </div>
                    <input x-model="search" @input="page = 1" type="text" class="block w-full pl-10 pr-10 py-2.5 border border-slate-300 rounded-lg text-sm bg-gray-50 focus:bg-white focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 transition-colors" placeholder="Buscar por instalación, comunidad o dirección...">
                    
                    <button x-show="search.length > 0" @click="search = ''; page = 1;" style="display: none;" type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-red-500 transition-colors">
                        <i class='bx bx-x text-xl'></i>
                    </button>
                </div>

                {{-- BOTÓN DE AYUDA --}}
                <button @click="showHelp = true" class="ml-2 flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                    <i class='bx bx-info-circle text-xl'></i>
                </button>
            </div>

            <x-tabla>
                <x-slot name="head">
                    <x-tabla.heading sortable wire:click="sortBy('nombre_instalacion')" :direction="$sortField === 'nombre_instalacion' ? $sortDirection : null" class="rounded-tl-xl w-1/3">
                        Instalación
                    </x-tabla.heading>
                    
                    <x-tabla.heading sortable wire:click="sortBy('direccion')" :direction="$sortField === 'direccion' ? $sortDirection : null" class="w-1/2">
                        Ubicación / Dirección
                    </x-tabla.heading>
                    
                    <x-tabla.heading class="text-center rounded-tr-xl">
                        Acciones
                    </x-tabla.heading>
                </x-slot>

                @forelse($instalaciones as $index => $instalacion)
                    @php
                        $pageOfItem = ceil(($index + 1) / 15);
                        $comunidadTexto = ($instalacion->comunidad->comunidad ?? '') . ' ' . ($instalacion->comunidad->parroquia->parroquia ?? '');
                        $textoFila = trim($instalacion->nombre_instalacion . ' ' . ($instalacion->direccion ?? '') . ' ' . $comunidadTexto);
                    @endphp

                    <x-tabla.row 
                        x-show="filaVisible($el, {{ $pageOfItem }})"
                        data-search="{{ $textoFila }}"
                        style="{{ $pageOfItem == 1 ? '' : 'display: none;' }}"
                        class="{{ $instalacion->id === $instalacion_id && $modo === 'editar' ? 'bg-blue-50/50' : '' }}"
                    >
                        
                        <x-tabla.cell mobileLabel="Instalación">
                            <span class="font-bold text-slate-900">{{ $instalacion->nombre_instalacion }}</span>
                        </x-tabla.cell>
                        
                        <x-tabla.cell mobileLabel="Ubicación">
                            <div class="font-medium text-slate-700 flex items-center justify-end lg:justify-start">
                                <i class='bx bx-map text-teal-600 mr-1.5'></i> {{ $instalacion->comunidad->comunidad ?? 'Sin Comunidad' }}
                            </div>
                            @if($instalacion->direccion)
                                <div class="text-[11px] text-slate-500 truncate max-w-xs mt-0.5 lg:ml-5 text-right lg:text-left" title="{{ $instalacion->direccion }}">
                                    {{ $instalacion->direccion }}
                                </div>
                            @endif
                        </x-tabla.cell>
                        
                        <x-tabla.cell mobileLabel="Acciones" isActions>
                            <div class="flex items-center justify-end lg:justify-center space-x-2">
                                <button wire:click="ver({{ $instalacion->id }})" class="text-slate-500 hover:text-slate-800 transition-colors p-1.5 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Ver Detalles">
                                    <i class='bx bx-show text-xl'></i>
                                </button>
                                <button wire:click="editar({{ $instalacion->id }})" class="text-blue-500 hover:text-blue-700 transition-colors p-1.5 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Editar Instalación">
                                    <i class='bx bx-edit-alt text-xl'></i>
                                </button>
                                <button wire:click="confirmarEliminacion({{ $instalacion->id }})" class="text-red-600 hover:bg-red-50 transition-colors p-1.5 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Eliminar Instalación">
                                    <i class='bx bx-trash text-xl'></i>
                                </button>
                            </div>
                        </x-tabla.cell>

                    </x-tabla.row>
                @empty
                    <x-tabla.row>
                        <td colspan="3" class="p-12 block lg:table-cell text-center text-slate-500 border-none bg-white">
                            <div class="flex flex-col items-center justify-center w-full">
                                <div class="h-16 w-16 bg-slate-50 rounded-full flex items-center justify-center mb-3 border border-slate-100">
                                    <i class='bx bx-building-house text-4xl text-slate-300'></i>
                                </div>
                                <p class="text-lg font-medium text-slate-600">No hay instalaciones registradas</p>
                                <p class="text-sm mt-1">Usa el panel lateral para registrar la primera cancha o espacio deportivo.</p>
                            </div>
                        </td>
                    </x-tabla.row>
                @endforelse

                {{-- FILA DINÁMICA DE ALPINE CUANDO NINGUNA INSTALACIÓN COINCIDA --}}
                <tr x-show="sinResultados()" style="display: none;">
                    <td colspan="3" class="p-12 text-center text-slate-500 border-none bg-white">
                        <div class="flex flex-col items-center w-full justify-center">
                            <i class='bx bx-search-alt text-5xl mb-3 text-slate-300'></i>
                            <p class="text-base font-bold text-slate-700">Sin coincidencias</p>
                            <p class="text-xs text-gray-400 mt-1">No se encontraron instalaciones que coincidan con "<span class="font-semibold text-slate-700" x-text="search"></span>".</p>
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
                            <span class="font-medium text-gray-700" x-text="total"></span> instalaciones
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
                            <h3 class="text-xl font-bold text-gray-900">Guía de Instalaciones</h3>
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
                            Este módulo te permite registrar todas las <strong>canchas, estadios y centros deportivos</strong> de IMDEBRUZ, vinculándolos geográficamente a una comunidad.
                        </p>

                        <div class="bg-teal-50 p-4 rounded-xl border border-teal-100">
                            <h4 class="font-bold text-teal-800 flex items-center mb-2">
                                <i class='bx bx-bolt-circle text-teal-600 mr-2'></i> Creación Rápida
                            </h4>
                            <p class="text-sm text-teal-700">
                                ¿No encuentras la Comunidad en la lista? No tienes que salir del módulo. Simplemente haz clic en el botón <strong>"Añadir"</strong> sobre la lista desplegable y podrás registrar nuevas Parroquias y Comunidades al instante.
                            </p>
                        </div>

                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <h4 class="font-bold text-slate-800 flex items-center mb-2">
                                <i class='bx bx-layout text-slate-500 mr-2'></i> Panel Dividido
                            </h4>
                            <p class="text-sm text-gray-600">
                                Al hacer clic en Editar o Ver en la tabla derecha, el <strong>formulario de la izquierda</strong> se actualizará automáticamente con los datos solicitados sin abrir molestas ventanas emergentes.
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
                                <h3 class="text-lg font-bold leading-6 text-slate-900">Eliminar Instalación</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-slate-500">¿Estás seguro de que deseas eliminar esta instalación deportiva? <span class="font-bold text-red-600">Esta acción no se puede deshacer</span>.</p>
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

</div>