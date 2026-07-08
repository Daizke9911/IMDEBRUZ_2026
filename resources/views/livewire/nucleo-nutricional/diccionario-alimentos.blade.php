<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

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
                class="bg-white hover:bg-gray-50 text-slate-700 border border-gray-300 px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm font-bold text-sm">
                <i class='bx bx-layer-plus text-lg mr-2'></i>
                Nuevo Grupo
            </button>
            <button type="button" wire:click="abrirModalAlimento"
                class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm font-bold text-sm">
                <i class='bx bx-plus text-lg mr-2'></i>
                Nuevo Alimento
            </button>
        </div>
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

    {{-- CATÁLOGO DE ALIMENTOS --}}
    <div class="space-y-6">
        @forelse($this->catalogo as $grupo)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                {{-- Cabecera del Grupo --}}
                <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <i class='bx bx-folder-open text-teal-500'></i> {{ $grupo->nombre }}
                    </h3>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-800">
                        {{ $grupo->alimentos->count() }} Alimentos
                    </span>
                </div>

                {{-- Tabla de Alimentos del Grupo --}}
                <div class="overflow-x-auto">
                    @if($grupo->alimentos->count() > 0)
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-white">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Alimento</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Porción Sugerida</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Calorías</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-red-500 uppercase tracking-wider">Proteínas</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-amber-500 uppercase tracking-wider">Carbs</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-blue-500 uppercase tracking-wider">Grasas</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @foreach($grupo->alimentos as $alimento)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-bold text-slate-900">{{ $alimento->nombre }}</div>
                                            @if($alimento->descripcion_casa)
                                                <div class="text-xs text-gray-500 mt-0.5">{{ $alimento->descripcion_casa }}</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium text-slate-700 bg-slate-50/50">
                                            {{ $alimento->porcion_sugerida }} {{ $alimento->unidad_medida }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-black text-slate-800">
                                            {{ $alimento->kcal_reales }} <span class="text-[10px] text-gray-400 font-normal">kcal</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-red-600 bg-red-50/30">
                                            {{ $alimento->proteinas_reales }}g
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-amber-600 bg-amber-50/30">
                                            {{ $alimento->carbohidratos_r }}g
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-blue-600 bg-blue-50/30">
                                            {{ $alimento->grasas_reales }}g
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-8 text-center text-gray-500 text-sm">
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

</div>