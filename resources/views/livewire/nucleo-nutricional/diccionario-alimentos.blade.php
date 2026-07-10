<div x-data="{ showHelp: false }">

    {{-- FILA SUPERIOR: TÍTULO Y BOTONES --}}
    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
                <i class='bx bx-book-bookmark text-teal-600'></i> Diccionario de Alimentos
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
            
            {{-- BOTÓN DE AYUDA --}}
            <button @click="showHelp = true" type="button" 
                class="flex items-center justify-center h-[42px] w-[42px] bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none shrink-0" 
                title="Guía del Diccionario">
                <i class='bx bx-info-circle text-2xl'></i>
            </button>
        </div>
    </div>

    <div class="grid sm:flex max-sm:grid-cols-1 flex-wrap items-center gap-1 bg-gray-100/50 p-1 rounded-xl w-full sm:w-fit mb-4 border border-gray-200 shadow-sm">

        <a href="{{ route('nucleo-nutricional.index') }}" wire:navigate 
        class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
            <i class='bx bx-food-menu mr-2 text-lg opacity-70'></i> Núcleo Nutricional
        </a>

        <a href="{{ route('nucleo-nutricional.diccionario') }}" wire:navigate 
        class="flex items-center px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300"
        :class="tema === 'default' || tema === '' ? 'bg-white text-blue-600 shadow-sm' : 'bg-white ' + temas[tema].text + ' shadow-sm'">
            <i class='bx bx-book-bookmark mr-2 text-lg'></i> Diccionario de Alimentos
        </a>
    </div>

    {{-- BARRA DE BÚSQUEDA --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-8">
        <div class="relative w-full md:w-1/2">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class='bx bx-search text-gray-400 text-lg'></i>
            </div>
            <input wire:model.live.debounce.300ms="search" type="text" 
                class="block w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg leading-5 bg-gray-50 placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-colors" 
                placeholder="Buscar por nombre de alimento o grupo (ej. Pollo, Lácteos)...">
            
            @if($search)
                <button wire:click="$set('search', '')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                    <i class='bx bx-x text-xl'></i>
                </button>
            @endif
        </div>
    </div>

{{-- CATÁLOGO DE ALIMENTOS (Acordeón + Componentes Tabla) --}}
    <div class="space-y-4">
        @forelse($this->catalogo as $grupo)
            
            {{-- Carpeta Acordeón. Se abre sola si hay una búsqueda activa --}}
            <div x-data="{ open: {{ $search ? 'true' : 'false' }} }" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden transition-all duration-200">
                
                {{-- Cabecera del Grupo (Botón Clickable) --}}
                <button @click="open = !open" type="button" class="w-full bg-slate-50 px-6 py-4 flex justify-between items-center hover:bg-slate-100 transition-colors focus:outline-none">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        {{-- El icono cambia de carpeta cerrada a abierta dinámicamente --}}
                        <i class='bx' :class="open ? 'bx-folder-open text-teal-600' : 'bx-folder text-teal-500'"></i> 
                        {{ $grupo->nombre }}
                    </h3>
                    <div class="flex items-center gap-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-800 shadow-sm border border-teal-200">
                            {{ $grupo->alimentos->count() }} Alimentos
                        </span>
                        <i class='bx text-2xl text-gray-400 transition-transform duration-300' :class="open ? 'rotate-180' : ''" class="bx-chevron-down"></i>
                    </div>
                </button>

                {{-- Contenido Desplegable (La Tabla) --}}
                <div x-show="open" x-collapse style="display: none;" class="border-t border-gray-200">
                    @if($grupo->alimentos->count() > 0)
                        
                        <x-tabla>
                            <x-slot name="head">
                                <x-tabla.heading class="text-left">Alimento</x-tabla.heading>
                                <x-tabla.heading class="text-center">Porción Sugerida</x-tabla.heading>
                                <x-tabla.heading class="text-center">Calorías</x-tabla.heading>
                                <x-tabla.heading class="text-center text-red-500">Proteínas</x-tabla.heading>
                                <x-tabla.heading class="text-center text-amber-500">Carbs</x-tabla.heading>
                                <x-tabla.heading class="text-center text-blue-500">Grasas</x-tabla.heading>
                            </x-slot>

                            @foreach($grupo->alimentos as $alimento)
                                <x-tabla.row>
                                    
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

                                </x-tabla.row>
                            @endforeach
                        </x-tabla>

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

        {{-- PAGINACIÓN --}}
        @if($this->catalogo->hasPages())
            <div class="mt-6">
                {{ $this->catalogo->links() }}
            </div>
        @endif
    </div>

    {{-- ========================================== --}}
    {{-- MODAL 1: NUEVO GRUPO ALIMENTICIO           --}}
    {{-- ========================================== --}}
    <div x-data="{ show: @entangle('modalGrupo') }" x-show="show" x-cloak
        class="fixed inset-0 z-[60] flex items-center justify-center p-4" style="display:none;">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" @click="show = false" x-show="show" x-transition.opacity></div>

        <div x-show="show" x-transition
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md border border-gray-100 overflow-hidden">
            
            <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i class='bx bx-layer-plus text-teal-600 text-xl'></i> Nuevo Grupo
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
                    <span wire:loading.remove wire:target="guardarGrupo">Guardar Grupo</span>
                    <span wire:loading wire:target="guardarGrupo">Guardando...</span>
                </button>
            </div>
        </div>
    </div>


    {{-- ========================================== --}}
    {{-- MODAL 2: NUEVO ALIMENTO                    --}}
    {{-- ========================================== --}}
    <div x-data="{ show: @entangle('modalAlimento') }" x-show="show" x-cloak
        class="fixed inset-0 z-[70] flex items-center justify-center p-4" style="display:none;">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" @click="show = false" x-show="show" x-transition.opacity></div>

        <div x-show="show" x-transition
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-gray-100 overflow-hidden flex flex-col max-h-[90vh]">
            
            <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center shrink-0">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i class='bx bx-plus-circle text-teal-600 text-xl'></i> Registrar Alimento
                </h3>
                <button type="button" @click="show = false" class="text-gray-400 hover:text-red-500 focus:outline-none"><i class='bx bx-x text-3xl'></i></button>
            </div>

            <div class="p-6 overflow-y-auto space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    
                    {{-- Grupo --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Grupo Alimenticio <span class="text-red-500">*</span></label>
                        <select wire:model="alimento_grupo_id" class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-2.5 shadow-sm bg-gray-50">
                            <option value="">-- Seleccione un grupo --</option>
                            @foreach($this->gruposSelect as $g)
                                <option value="{{ $g->id }}">{{ $g->nombre }}</option>
                            @endforeach
                        </select>
                        @error('alimento_grupo_id') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>

                    {{-- Nombre --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Nombre del Alimento <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="alimento_nombre" placeholder="Ej: Pechuga de Pollo" class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-2.5 shadow-sm">
                        @error('alimento_nombre') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>

                    {{-- Descripción Casera --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Medida Casera (Opcional)</label>
                        <input type="text" wire:model="alimento_descripcion_casa" placeholder="Ej: 1 filete mediano" class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-2.5 shadow-sm">
                        @error('alimento_descripcion_casa') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>

                    {{-- Porción y Unidad --}}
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

                {{-- Macros --}}
                <div class="border-t border-gray-100 pt-4 mt-2">
                    <h4 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2"><i class='bx bx-pie-chart-alt-2 text-teal-500'></i> Aporte por Porción</h4>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 bg-slate-50 p-4 rounded-xl border border-gray-200">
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
                            <label class="block text-xs font-bold text-amber-600 mb-1">Carbohidratos (g)</label>
                            <input type="number" step="0.1" wire:model="alimento_carbohidratos_reales" class="block w-full rounded-md border-amber-300 focus:border-amber-500 focus:ring-amber-500 sm:text-sm py-1.5 bg-amber-50/50">
                            @error('alimento_carbohidratos_reales') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-blue-600 mb-1">Grasas (g)</label>
                            <input type="number" step="0.1" wire:model="alimento_grasas_reales" class="block w-full rounded-md border-blue-300 focus:border-blue-500 focus:ring-blue-500 sm:text-sm py-1.5 bg-blue-50/50">
                            @error('alimento_grasas_reales') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

            </div>

            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end gap-3 shrink-0">
                <button type="button" @click="show = false" class="px-5 py-2.5 rounded-lg border border-gray-300 bg-white text-sm font-bold text-slate-700 hover:bg-gray-50 transition-colors">Cancelar</button>
                <button type="button" wire:click="guardarAlimento" wire:loading.attr="disabled" class="px-5 py-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-sm font-bold text-white transition-colors">
                    <span wire:loading.remove wire:target="guardarAlimento">Registrar Alimento</span>
                    <span wire:loading wire:target="guardarAlimento">Guardando...</span>
                </button>
            </div>
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- MODAL: GUÍA DEL DICCIONARIO (Alpine.js)    --}}
    {{-- ========================================== --}}
    <div x-show="showHelp" @keydown.escape.window="showHelp = false"
         class="relative z-[100]" 
         aria-labelledby="modal-title-ayuda" role="dialog" aria-modal="true" 
         style="display: none;">
        
        {{-- Backdrop con desenfoque --}}
        <div x-show="showHelp" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="showHelp = false"
             class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                
                {{-- Contenedor del Modal --}}
                <div x-show="showHelp" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100 flex flex-col max-h-[85vh]">
                    
                    {{-- Cabecera Fija --}}
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center shrink-0">
                        <div class="flex items-center gap-3">
                            <div class="bg-teal-100 p-2.5 rounded-xl border border-teal-200">
                                <i class='bx bx-book-reader text-2xl text-teal-600'></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-slate-900">Guía del Diccionario de Alimentos</h3>
                                <p class="text-xs text-gray-500 font-medium">Instrucciones de uso del catálogo nutricional.</p>
                            </div>
                        </div>

                        <button @click="showHelp = false" type="button" class="text-gray-400 hover:text-red-500 bg-gray-50 hover:bg-red-50 p-2 rounded-lg transition-colors focus:outline-none">
                            <i class='bx bx-x text-2xl'></i>
                        </button>
                    </div>

                    {{-- Cuerpo del Modal (Scrolleable) --}}
                    <div class="p-6 overflow-y-auto bg-slate-50">
                        <div class="space-y-6">
                            
                            {{-- Intro --}}
                            <div class="bg-blue-50 border border-blue-200 p-4 rounded-xl flex gap-3 text-sm text-blue-800 shadow-sm">
                                <i class='bx bx-info-circle text-xl shrink-0'></i>
                                <p class="leading-relaxed">
                                    El <strong>Diccionario de Alimentos</strong> es la base de datos central de IMDEBRUZ. Aquí se registran los ingredientes y comidas locales que los atletas seleccionarán desde su celular para registrar su alimentación diaria.
                                </p>
                            </div>

                            {{-- Organización Jerárquica --}}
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
                                            <strong class="text-slate-800 block mb-0.5">Alimentos (Registros)</strong>
                                            Son los items individuales (Ej: <em>Pechuga de Pollo, Arepa de Maíz</em>). Se guardan dentro de un grupo y contienen los valores nutricionales reales.
                                        </div>
                                    </li>
                                </ul>
                            </div>

                            {{-- Medidas y Macros --}}
                            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm relative overflow-hidden">
                                <div class="absolute -right-4 -bottom-4 opacity-[0.03] pointer-events-none">
                                    <i class='bx bx-pie-chart-alt-2 text-9xl'></i>
                                </div>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-3">
                                    <i class='bx bx-ruler text-amber-500 text-lg'></i> Medidas y Macronutrientes
                                </h4>
                                <p class="text-sm text-gray-600 mb-4 leading-relaxed">
                                    Al registrar un alimento, es vital definir con precisión su <strong>Porción Sugerida</strong> (ej. 100g, 1 Taza) porque las calorías y los macronutrientes que ingreses se calcularán exactamente en base a esa porción.
                                </p>
                                <div class="grid grid-cols-3 gap-3 text-center">
                                    <div class="bg-red-50 py-2.5 px-2 rounded-lg border border-red-100">
                                        <span class="block text-xs font-bold text-red-700 uppercase tracking-wider">Proteínas</span>
                                    </div>
                                    <div class="bg-amber-50 py-2.5 px-2 rounded-lg border border-amber-100">
                                        <span class="block text-xs font-bold text-amber-700 uppercase tracking-wider">Carbohidratos</span>
                                    </div>
                                    <div class="bg-blue-50 py-2.5 px-2 rounded-lg border border-blue-100">
                                        <span class="block text-xs font-bold text-blue-700 uppercase tracking-wider">Grasas</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Búsqueda Inteligente --}}
                            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2">
                                    <i class='bx bx-search-alt text-indigo-500 text-lg'></i> Búsqueda Inteligente (Acordeón)
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Utiliza la barra de búsqueda superior para encontrar alimentos rápidamente. Las carpetas <strong>se abrirán automáticamente</strong> mostrándote los resultados exactos que coincidan con tu búsqueda.
                                </p>
                            </div>

                        </div>
                    </div>
                    
                    {{-- Pie Fijo --}}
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