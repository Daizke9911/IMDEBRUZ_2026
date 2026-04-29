<div class="max-w-7xl mx-auto">
    
    <div class="flex items-center space-x-1 bg-gray-100/50 p-1 rounded-xl w-fit mb-8 border border-gray-200 shadow-sm">
        <a href="{{ route('personas.trabajadores.index') }}" wire:navigate 
           class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
            <i class='bx bx-group mr-2 text-lg opacity-70'></i>
            Trabajadores
        </a>
        
        <a href="{{ route('personas.trabajadores.cargos.index') }}" wire:navigate 
           class="flex items-center px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300"
           :class="tema === 'default' || tema === '' ? 'bg-white text-blue-600 shadow-sm' : 'bg-white ' + temas[tema].text + ' shadow-sm'">
            <i class='bx bx-briefcase mr-2 text-lg'></i>
            Cargos
        </a>
    </div>

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Administración de Cargos</h2>
        <p class="text-sm text-gray-500 mt-1">Gestiona los puestos de trabajo disponibles para el personal directivo y administrativo.</p>
    </div>

    {{-- LAYOUT DIVIDIDO --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- COLUMNA IZQUIERDA: FORMULARIO --}}
        <div class="col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden sticky top-6">
                
                <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex items-center transition-colors duration-300" :class="temas[tema].bg + ' bg-opacity-10'">
                    <i class='bx {{ $modoEdicion ? 'bx-edit' : 'bx-plus-circle' }} text-2xl mr-2 transition-colors duration-300' :class="temas[tema].text"></i>
                    <h3 class="text-lg font-bold text-gray-800">{{ $modoEdicion ? 'Editar Cargo' : 'Registrar Nuevo Cargo' }}</h3>
                </div>

                <form wire:submit.prevent="guardar" class="p-6 space-y-5">
                    
                    <div>
                        <x-input-label value="Nombre del Cargo *" />
                        <x-text-input wire:model="nombre_cargo" type="text" class="block mt-1 w-full" placeholder="Ej: Coordinador Deportivo" />
                        <x-input-error :messages="$errors->get('nombre_cargo')" class="mt-2" />
                        @if($modoEdicion && $cargo_id == 1)
                            <p class="text-[10px] text-amber-600 mt-1 font-bold"><i class='bx bx-info-circle'></i> Estás editando el cargo principal.</p>
                        @endif
                    </div>

                    <div>
                        <x-input-label value="Descripción (Opcional)" />
                        <textarea wire:model="descripcion" rows="3" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" placeholder="Breve descripción de las funciones..."></textarea>
                        <x-input-error :messages="$errors->get('descripcion')" class="mt-2" />
                    </div>

                    <div class="pt-2 flex flex-col space-y-3">
                        <button type="submit" class="w-full text-white px-4 py-2.5 rounded-lg font-bold transition flex items-center justify-center shadow-sm duration-300" :class="temas[tema].bg + ' hover:opacity-90'" wire:loading.attr="disabled" wire:target="guardar">
                            <span wire:loading.remove wire:target="guardar">
                                <i class='bx bx-save mr-2'></i> {{ $modoEdicion ? 'Guardar Cambios' : 'Registrar Cargo' }}
                            </span>
                            <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Procesando...</span>
                        </button>
                        
                        @if($modoEdicion)
                            <button type="button" wire:click="cancelarEdicion" class="w-full bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-lg font-medium transition text-sm">
                                Cancelar Edición
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- COLUMNA DERECHA: TABLA Y BUSCADOR --}}
        <div class="col-span-1 lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden flex flex-col h-full">
                
                <div class="p-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="relative flex-1 max-w-md">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class='bx bx-search text-gray-400'></i>
                        </div>
                        <input wire:model.live.debounce.300ms="search" type="text" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500" placeholder="Buscar cargo...">
                    </div>
                </div>

                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider">
                                <th class="p-4 font-semibold">Cargo</th>
                                <th class="p-4 font-semibold text-center">Trabajadores</th>
                                <th class="p-4 font-semibold text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($cargos as $cargo)
                                <tr class="hover:bg-slate-50 transition-colors {{ $cargo->id === $cargo_id ? 'bg-sky-50' : '' }}">
                                    
                                    <td class="p-4">
                                        <div class="font-bold text-gray-800 flex items-center">
                                            @if($cargo->id == 1)
                                                <i class='bx bxs-star text-amber-500 mr-1' title="Cargo Principal"></i>
                                            @endif
                                            {{ ucfirst($cargo->nombre_cargo) }}
                                        </div>
                                        @if($cargo->descripcion)
                                            <div class="text-xs text-gray-500 mt-1 truncate max-w-xs" title="{{ $cargo->descripcion }}">{{ $cargo->descripcion }}</div>
                                        @endif
                                    </td>
                                    
                                    <td class="p-4 text-center">
                                        <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $cargo->trabajadores_count > 0 ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-gray-100 text-gray-500 border-gray-200' }}">
                                            {{ $cargo->trabajadores_count }}
                                        </span>
                                    </td>
                                    
                                    <td class="p-4 text-center whitespace-nowrap">
                                        
                                        @if($cargo->id !== 1)
                                            <button wire:click="editar({{ $cargo->id }})" class="text-blue-500 hover:text-blue-700 transition-colors p-1 ml-2" title="Editar Cargo">
                                                <i class='bx bx-edit text-xl'></i>
                                            </button>
                                            <button wire:click="confirmarEliminacion({{ $cargo->id }})" class="text-red-500 hover:text-red-700 transition-colors p-1 ml-2" title="Eliminar Cargo">
                                                <i class='bx bx-trash text-xl'></i>
                                            </button>
                                        @else
                                            <button disabled class="text-gray-300 p-1 ml-2 cursor-not-allowed" title="El cargo principal no puede ser eliminado">
                                                <i class='bx bx-edit text-xl'></i>
                                            </button>
                                            <button disabled class="text-gray-300 p-1 ml-2 cursor-not-allowed" title="El cargo principal no puede ser eliminado">
                                                <i class='bx bx-trash text-xl'></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="p-8 text-center text-gray-500">
                                        <i class='bx bx-briefcase text-4xl mb-2 text-gray-300'></i>
                                        <p>No se encontraron cargos registrados.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($cargos->hasPages())
                    <div class="p-4 border-t border-gray-100 bg-gray-50">
                        {{ $cargos->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>

    {{-- MODAL DE ELIMINACIÓN --}}
    <div x-data="{ open: @entangle('modalEliminar') }" x-show="open" class="relative z-50" style="display: none;">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" x-transition class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-trash text-2xl text-red-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-gray-900">Eliminar Cargo</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">¿Estás seguro de que deseas eliminar el cargo <span class="font-bold text-gray-800">"{{ $nombreCargoAEliminar }}"</span>? Esta acción no se puede deshacer.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button wire:click="eliminar" type="button" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors">
                            Sí, eliminar
                        </button>
                        <button wire:click="$set('modalEliminar', false)" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>