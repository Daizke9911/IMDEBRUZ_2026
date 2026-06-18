<div x-data="{ showHelp: false }" class="max-w-7xl mx-auto">
    
    <div class="flex flex-col md:flex-row justify-between md:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Administración de Parroquias</h2>
            <p class="text-sm text-gray-500 mt-1">Gestiona las divisiones territoriales principales del municipio.</p>
        </div>
    </div>

    {{-- PESTAÑAS DE NAVEGACIÓN --}}
    <div class="flex items-center space-x-1 bg-gray-100/50 p-1 rounded-xl w-fit mb-8 border border-gray-200 shadow-sm">
        <a href="{{ route('actividades.comunidades.index') }}" wire:navigate 
           class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
            <i class='bx bx-buildings mr-2 text-lg opacity-70'></i> Comunidades
        </a>
        <a href="{{ route('actividades.parroquias.index') }}" wire:navigate 
           class="flex items-center px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300 bg-white text-teal-600 shadow-sm pointer-events-none">
            <i class='bx bx-map-alt mr-2 text-lg'></i> Parroquias
        </a>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 max-lg:min-h-screen">
        
        <div class="w-full lg:w-1/3">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 sticky top-6">
                
                {{-- MODO CREAR --}}
                @if(!$modoEdicion)
                    <div class="flex items-center mb-4 pb-3 border-b border-gray-100">
                        <div class="h-8 w-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center mr-3 border border-teal-100">
                            <i class='bx bx-plus text-xl'></i>
                        </div>
                        <h2 class="text-lg font-bold text-slate-800">Nueva Parroquia</h2>
                    </div>
                    
                    <form wire:submit.prevent="guardar" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Nombre de la Parroquia *</label>
                            <input type="text" wire:model="parroquia" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm bg-gray-50 focus:bg-white transition-colors" placeholder="Ej: San Carlos de Austria">
                            @error('parroquia') <span class="text-red-500 text-xs font-medium mt-1 flex items-center"><i class='bx bx-error-circle mr-1'></i>{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Descripción (Opcional)</label>
                            <textarea wire:model="descripcion" rows="3" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm bg-gray-50 focus:bg-white transition-colors" placeholder="Información adicional..."></textarea>
                            @error('descripcion') <span class="text-red-500 text-xs font-medium mt-1 flex items-center"><i class='bx bx-error-circle mr-1'></i>{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors mt-2" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="guardar"><i class='bx bx-save mr-2 text-lg'></i> Registrar Parroquia</span>
                            <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin mr-2 text-lg'></i> Guardando...</span>
                        </button>
                    </form>

                {{-- MODO EDITAR --}}
                @else
                    <div class="flex items-center mb-4 pb-3 border-b border-gray-100">
                        <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center mr-3 border border-blue-100">
                            <i class='bx bx-edit text-xl'></i>
                        </div>
                        <h2 class="text-lg font-bold text-slate-800">Editar Parroquia</h2>
                    </div>

                    <form wire:submit.prevent="guardar" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Nombre de la Parroquia *</label>
                            <input type="text" wire:model="parroquia" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm bg-gray-50 focus:bg-white transition-colors">
                            @error('parroquia') <span class="text-red-500 text-xs font-medium mt-1 flex items-center"><i class='bx bx-error-circle mr-1'></i>{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Descripción (Opcional)</label>
                            <textarea wire:model="descripcion" rows="3" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm bg-gray-50 focus:bg-white transition-colors"></textarea>
                            @error('descripcion') <span class="text-red-500 text-xs font-medium mt-1 flex items-center"><i class='bx bx-error-circle mr-1'></i>{{ $message }}</span> @enderror
                        </div>

                        <div class="flex space-x-3 mt-6">
                            <button type="button" wire:click="cancelarEdicion" class="w-1/2 flex justify-center items-center py-2 px-4 border border-slate-300 rounded-lg shadow-sm text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 transition-colors">
                                Cancelar
                            </button>
                            <button type="submit" class="w-1/2 flex justify-center items-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-blue-500 hover:bg-blue-600 transition-colors" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="guardar"><i class='bx bx-check mr-1 text-lg'></i> Actualizar</span>
                                <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin text-lg'></i></span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <div class="w-full lg:w-2/3 flex flex-col">
            
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-4 flex items-center">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class='bx bx-search text-slate-400'></i>
                    </div>
                    <input wire:model.live.debounce.300ms="search" type="text" class="block w-full pl-10 pr-3 py-2.5 border border-slate-300 rounded-lg text-sm bg-gray-50 focus:bg-white focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 transition-colors" placeholder="Buscar parroquia...">
                </div>
                @if($search)
                    <button wire:click="$set('search', '')" class="ml-2 inline-flex items-center px-3 py-2.5 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                        <i class='bx bx-x sm:mr-1'></i><span class="hidden sm:inline">Limpiar</span>
                    </button>
                @endif
                {{-- BOTÓN DE AYUDA --}}
                <button @click="showHelp = true" class="ml-2 flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                    <i class='bx bx-info-circle text-xl'></i>
                </button>
            </div>

            <div class="flex-1">
                <x-tabla>
                    <x-slot name="head">
                        <x-tabla.heading sortable wire:click="sortBy('parroquia')" :direction="$sortField === 'parroquia' ? $sortDirection : null" class="rounded-tl-xl w-1/2">
                            Parroquia
                        </x-tabla.heading>

                        <x-tabla.heading sortable wire:click="sortBy('comunidades_count')" :direction="$sortField === 'comunidades_count' ? $sortDirection : null" class="text-center">
                            Comunidades
                        </x-tabla.heading>
                        
                        <x-tabla.heading class="text-center rounded-tr-xl">
                            Acciones
                        </x-tabla.heading>
                    </x-slot>

                    @forelse($parroquias as $item)
                        <x-tabla.row class="{{ $item->id === $parroquia_id && $modoEdicion ? 'bg-blue-50/50' : '' }}">
                            
                            <x-tabla.cell mobileLabel="Parroquia">
                                <div class="font-bold text-slate-900">{{ ucfirst($item->parroquia) }}</div>
                                @if($item->descripcion)
                                    <div class="text-xs text-slate-500 mt-1 truncate max-w-xs" title="{{ $item->descripcion }}">{{ $item->descripcion }}</div>
                                @endif
                            </x-tabla.cell>
                            
                            <x-tabla.cell mobileLabel="Comunidades" class="md:text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $item->comunidades_count > 0 ? 'bg-teal-50 text-teal-700 border-teal-200' : 'bg-slate-100 text-slate-500 border-slate-200' }}">
                                    {{ $item->comunidades_count }}
                                </span>
                            </x-tabla.cell>
                            
                            <x-tabla.cell mobileLabel="Acciones" isActions>
                                <div class="flex items-center justify-end md:justify-center space-x-2">
                                    <button wire:click="editar({{ $item->id }})" class="text-blue-500 hover:text-blue-700 transition-colors p-1.5 bg-white md:bg-transparent rounded-md shadow-sm md:shadow-none border border-gray-200 md:border-transparent" title="Editar Parroquia">
                                        <i class='bx bx-edit-alt text-xl'></i>
                                    </button>
                                    <button wire:click="confirmarEliminacion({{ $item->id }})" class="text-red-600 hover:bg-red-50 transition-colors p-1.5 bg-white md:bg-transparent rounded-md shadow-sm md:shadow-none border border-gray-200 md:border-transparent" title="Eliminar Parroquia">
                                        <i class='bx bx-trash text-xl'></i>
                                    </button>
                                </div>
                            </x-tabla.cell>

                        </x-tabla.row>
                    @empty
                        <x-tabla.row>
                            {{-- FIX COLSPAN PARA 3 COLUMNAS --}}
                            <td colspan="3" class="p-12 block md:table-cell text-center text-slate-500 border-none bg-white">
                                <div class="flex flex-col items-center justify-center w-full">
                                    <div class="h-16 w-16 bg-slate-50 rounded-full flex items-center justify-center mb-3 border border-slate-100">
                                        <i class='bx bx-map-alt text-4xl text-slate-300'></i>
                                    </div>
                                    <p class="text-lg font-medium text-slate-600">No hay parroquias registradas</p>
                                    <p class="text-sm mt-1">Usa el panel lateral para registrar la primera parroquia.</p>
                                </div>
                            </td>
                        </x-tabla.row>
                    @endforelse

                    @if($parroquias->hasPages())
                        <x-slot name="pagination">
                            {{ $parroquias->links() }}
                        </x-slot>
                    @endif
                </x-tabla>
            </div>
        </div>
    </div>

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
                            <h3 class="text-xl font-bold text-gray-900">Guía de Parroquias</h3>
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
                            Las <strong>Parroquias</strong> son la división territorial más grande del municipio. Sirven como "contenedores" macro para agrupar todas las comunidades (sectores o urbanizaciones).
                        </p>

                        <div class="bg-teal-50 p-4 rounded-xl border border-teal-100">
                            <h4 class="font-bold text-teal-800 flex items-center mb-2">
                                <i class='bx bx-buildings text-teal-600 mr-2'></i> Conexión con Comunidades
                            </h4>
                            <p class="text-sm text-teal-700">
                                La columna <strong>"Comunidades"</strong> te muestra cuántos sectores o barrios han sido registrados bajo la jurisdicción de esa parroquia específica.
                            </p>
                        </div>

                        <div class="flex gap-3 p-3 bg-red-50 border border-red-100 rounded-lg">
                            <i class='bx bx-error-circle text-xl text-red-600'></i>
                            <p class="text-xs text-red-800 leading-tight">
                                <strong>Advertencia de Eliminación:</strong> No podrás eliminar una Parroquia si ya tiene Comunidades asociadas a ella. Tendrás que eliminar o reasignar esas comunidades primero para proteger la integridad de los datos.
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
                                <h3 class="text-lg font-bold leading-6 text-slate-900">Eliminar Parroquia</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-slate-500">¿Estás seguro de que deseas eliminar la parroquia <span class="font-bold text-slate-800">"{{ $nombreParroquiaAEliminar }}"</span>? <span class="font-bold text-red-600">Esta acción no se puede deshacer</span>.</p>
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