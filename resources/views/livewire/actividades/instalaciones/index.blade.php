<div class="max-w-7xl mx-auto">

    <livewire:components.modals.create-comunidades />

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Administración de Instalaciones</h2>
        <p class="text-sm text-gray-500 mt-1">Gestiona las instalaciones del municipio.</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 max-lg:min-h-screen">
        
        <div class="w-full lg:w-1/3">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 sticky top-6">
                
                {{-- MODO CREAR --}}
                @if($modo === 'crear')
                    <h2 class="text-xl font-bold text-slate-800 mb-4">Nueva Instalación</h2>
                    <form wire:submit.prevent="guardar" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Nombre de la Instalación *</label>
                            <input type="text" wire:model="nombre_instalacion" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                            @error('nombre_instalacion') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        {{-- COMUNIDAD Y DIRECCIÓN --}}
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <label class="block text-sm font-medium text-slate-700">Comunidad o Sector *</label>
                                    <button type="button" x-data @click="$dispatch('abrir-modal-comunidad')" class="text-[11px] bg-teal-50 text-teal-700 hover:bg-teal-100 px-2 py-0.5 rounded border border-teal-200 font-bold transition flex items-center">
                                    <i class='bx bx-plus mr-1'></i> Añadir
                                </button>
                                </div>
                                <div class="border border-slate-300 rounded-md bg-white shadow-sm focus-within:border-sky-500 focus-within:ring-1 focus-within:ring-sky-500 overflow-hidden">
                                    <div class="flex items-center px-3 border-b border-slate-200 bg-slate-50">
                                        <i class='bx bx-search text-slate-400 text-lg'></i>
                                        <input wire:model.live.debounce.300ms="searchComunidad" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Filtrar comunidad..." />
                                    </div>
                                    <select wire:model="comunidad_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5">
                                        <option value="">Seleccione una comunidad...</option>
                                        @foreach($this->comunidades as $comunidad)
                                            <option value="{{ $comunidad->id }}">{{ $comunidad->comunidad }} - {{$comunidad->parroquia->parroquia}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('comunidad_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Dirección Específica</label>
                                <input type="text" wire:model="direccion" placeholder="Ej: Av. Principal..." class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                @error('direccion') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Descripción (Opcional)</label>
                            <textarea wire:model="descripcion" rows="2" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm"></textarea>
                            @error('descripcion') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-sky-600 hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 transition-colors" wire:loading.attr="disabled">
                            Guardar Instalación
                        </button>
                    </form>

                {{-- MODO EDITAR --}}
                @elseif($modo === 'editar')
                    <h2 class="text-xl font-bold mb-4 text-sky-600">Editar Instalación</h2>
                    <form wire:submit.prevent="actualizar" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Nombre de la Instalación *</label>
                            <input type="text" wire:model="nombre_instalacion" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                            @error('nombre_instalacion') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        {{-- COMUNIDAD Y DIRECCIÓN --}}
                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-100 space-y-3">
                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <label class="block text-sm font-medium text-slate-700">Comunidad o Sector *</label>
                                    <button type="button" wire:click="abrirModalComunidad" class="text-[11px] bg-sky-100 text-sky-700 hover:bg-sky-200 px-2 py-0.5 rounded border border-sky-200 font-bold transition flex items-center">
                                        <i class='bx bx-plus mr-1'></i> Añadir
                                    </button>
                                </div>
                                <div class="border border-slate-300 rounded-md bg-white shadow-sm focus-within:border-sky-500 focus-within:ring-1 focus-within:ring-sky-500 overflow-hidden">
                                    <div class="flex items-center px-3 border-b border-slate-200 bg-slate-50">
                                        <i class='bx bx-search text-slate-400 text-lg'></i>
                                        <input wire:model.live.debounce.300ms="searchComunidad" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Filtrar comunidad..." />
                                    </div>
                                    <select wire:model="comunidad_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5">
                                        <option value="">Seleccione una comunidad...</option>
                                        @foreach($this->comunidades as $comunidad)
                                            <option value="{{ $comunidad->id }}">{{ $comunidad->comunidad }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('comunidad_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Dirección Específica</label>
                                <input type="text" wire:model="direccion" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                @error('direccion') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Descripción (Opcional)</label>
                            <textarea wire:model="descripcion" rows="2" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm"></textarea>
                            @error('descripcion') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex space-x-3 mt-4">
                            <button type="button" wire:click="cancelar" class="w-1/2 flex justify-center py-2 px-4 border border-slate-300 rounded-md shadow-sm text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 transition-colors">
                                Cancelar
                            </button>
                            <button type="submit" class="w-1/2 flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-sky-600 hover:bg-sky-700 transition-colors" wire:loading.attr="disabled">
                                Actualizar
                            </button>
                        </div>
                    </form>

                {{-- MODO VER --}}
                @elseif($modo === 'ver')
                    <h2 class="text-xl font-bold text-slate-800 mb-4">Detalles de la Instalación</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Nombre</label>
                            <p class="mt-1 text-slate-900 font-bold text-lg">{{ $nombre_instalacion }}</p>
                        </div>
                        <div class="bg-slate-50 p-3 rounded border border-slate-100">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1"><i class='bx bx-map text-sky-600'></i> Ubicación</label>
                            <p class="text-slate-900 font-medium">{{ $comunidad_nombre_ver }}</p>
                            @if($direccion)
                                <p class="mt-1 text-sm text-slate-600 italic">{{ $direccion }}</p>
                            @endif
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Descripción</label>
                            <p class="mt-1 text-slate-700 text-sm">{{ $descripcion ?: 'Sin descripción registrada.' }}</p>
                        </div>
                        <div class="mt-6 pt-6 border-t border-slate-100">
                            <button type="button" wire:click="cancelar" class="w-full flex justify-center py-2 px-4 border border-slate-300 rounded-md shadow-sm text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 transition-colors">
                                <i class='bx bx-arrow-back mr-2 text-lg'></i> Volver a Crear
                            </button>
                        </div>
                    </div>
                @endif

            </div>
        </div>

        {{-- TABLA LATERAL DERECHA --}}
        <div class="w-full lg:w-2/3">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <h2 class="text-xl font-bold text-slate-800 mb-4">Listado de Instalaciones</h2>
                
                <div class="mb-4">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar por instalación, comunidad o dirección..." class="w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group rounded-tl-xl text-left" wire:click="sortBy('nombre_instalacion')">
                                    <div class="flex items-center space-x-1">
                                        <span>Instalación</span>
                                        <span class="text-slate-400 group-hover:text-slate-600 transition-opacity">
                                            @if($sortField === 'nombre_instalacion')
                                                <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-sky-600'></i>
                                            @else
                                                <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                            @endif
                                        </span>
                                    </div>
                                </th>
                                <th class="px-6 py-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group text-left" wire:click="sortBy('direccion')">
                                    <div class="flex items-center space-x-1">
                                        <span>Ubicación / Dirección</span>
                                        <span class="text-slate-400 group-hover:text-slate-600 transition-opacity">
                                            @if($sortField === 'direccion')
                                                <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-sky-600'></i>
                                            @else
                                                <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                            @endif
                                        </span>
                                    </div>
                                </th>
                                <th class="px-6 py-4 font-semibold text-right rounded-tr-xl">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @foreach($instalaciones as $instalacion)
                            <tr class="hover:bg-slate-50 transition-colors {{ $instalacion->id === $instalacion_id && $modo === 'editar' ? 'bg-sky-50' : '' }}">
                                <td class="px-6 py-4 text-sm font-bold text-slate-900">
                                    {{ $instalacion->nombre_instalacion }}
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500">
                                    <div class="font-medium text-slate-700"><i class='bx bx-map'></i> {{ $instalacion->comunidad->comunidad ?? 'Sin Comunidad' }}</div>
                                    @if($instalacion->direccion)
                                        <div class="text-[11px] truncate max-w-xs mt-0.5" title="{{ $instalacion->direccion }}">{{ $instalacion->direccion }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    <button wire:click="ver({{ $instalacion->id }})" class="text-slate-400 hover:text-sky-600 transition-colors" title="Ver detalles">
                                        <i class='bx bx-show text-xl'></i>
                                    </button>
                                    <button wire:click="editar({{ $instalacion->id }})" class="text-slate-400 hover:text-amber-500 transition-colors" title="Editar">
                                        <i class='bx bx-edit-alt text-xl'></i>
                                    </button>
                                    <button wire:click="confirmarEliminacion({{ $instalacion->id }})" class="text-slate-400 hover:text-red-600 transition-colors" title="Eliminar">
                                        <i class='bx bx-trash text-xl'></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                            
                            @if($instalaciones->isEmpty())
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-slate-500">No se encontraron instalaciones registradas.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $instalaciones->links() }}
                </div>
            </div>
        </div>

        {{-- MODAL DE ELIMINACIÓN --}}
        @if($modalEliminar)
        <div class="fixed inset-0 z-[70] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-slate-500 bg-opacity-75 transition-opacity" wire:click="$set('modalEliminar', false)"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-error text-red-600 text-2xl'></i>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-slate-900" id="modal-title">Eliminar Instalación</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-slate-500">¿Estás seguro de que deseas eliminar esta instalación? Esta acción no se puede deshacer.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button wire:click="eliminar" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Eliminar
                        </button>
                        <button wire:click="$set('modalEliminar', false)" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- MODAL SOBRE MODAL: CREAR COMUNIDAD RÁPIDA --}}
        <div x-data="{ open: @entangle('modalComunidad') }" x-show="open" class="relative z-[80]" aria-labelledby="modal-title-comunidad" role="dialog" aria-modal="true" style="display: none;">
            <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
            <div class="fixed inset-0 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="open" x-transition class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl border border-slate-100">
                        
                        <div class="bg-slate-50 px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                            <h3 class="text-lg font-bold text-slate-800 flex items-center"><i class='bx bx-buildings mr-2 text-sky-600'></i> Registrar Comunidad Rápida</h3>
                            <button type="button" wire:click="$set('modalComunidad', false)" class="text-slate-400 hover:text-red-500"><i class='bx bx-x text-2xl'></i></button>
                        </div>
                        
                        <div class="px-6 py-6 overflow-y-auto max-h-[70vh]">
                            <div class="mb-6">
                                <div class="flex justify-between items-center mb-2">
                                    <label class="block text-sm font-medium text-slate-700">1. Seleccione la Parroquia *</label>
                                    <button type="button" wire:click="$toggle('mostrarFormParroquia')" class="text-xs text-sky-600 hover:underline font-bold">¿La parroquia no existe? Créala aquí</button>
                                </div>
                                
                                <div x-data="{ showParroquia: @entangle('mostrarFormParroquia') }">
                                    <div x-show="showParroquia" x-collapse>
                                        <div class="bg-sky-50 p-4 rounded-lg border border-sky-200 mb-4 shadow-inner">
                                            <h4 class="text-xs font-bold text-sky-800 uppercase mb-3"><i class='bx bx-map-alt mr-1'></i> Nueva Parroquia</h4>
                                            <div class="grid grid-cols-1 gap-4">
                                                <div>
                                                    <input type="text" wire:model="nueva_parroquia_nombre" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 sm:text-sm" placeholder="Nombre de la Parroquia *" />
                                                    @error('nueva_parroquia_nombre') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                                </div>
                                                <div><textarea wire:model="nueva_parroquia_descripcion" rows="2" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 sm:text-sm" placeholder="Descripción"></textarea></div>
                                                <div class="flex justify-end"><button type="button" wire:click="guardarParroquiaRapida" class="bg-sky-600 hover:bg-sky-700 text-white px-4 py-1.5 rounded text-sm font-bold shadow-sm" wire:loading.attr="disabled">Guardar Parroquia</button></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <select wire:model="nueva_parroquia_id" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 sm:text-sm">
                                    <option value="">Seleccione una parroquia...</option>
                                    @foreach($parroquias_collection as $parroquia)
                                        <option value="{{ $parroquia->id }}">{{ $parroquia->parroquia }}</option>
                                    @endforeach
                                </select>
                                @error('nueva_parroquia_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-4 pt-4 border-t border-slate-100">
                                <label class="block text-sm font-bold text-slate-700 uppercase">2. Datos de la Comunidad</label>
                                <div>
                                    <input type="text" wire:model="nueva_comunidad_nombre" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 sm:text-sm" placeholder="Nombre de la Comunidad *" />
                                    @error('nueva_comunidad_nombre') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                                <div><textarea wire:model="nueva_comunidad_descripcion" rows="2" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 sm:text-sm" placeholder="Descripción (Opcional)"></textarea></div>
                            </div>
                        </div>
                        
                        <div class="bg-slate-50 px-6 py-4 border-t border-slate-200 flex justify-end space-x-3">
                            <button type="button" wire:click="$set('modalComunidad', false)" class="bg-white border border-slate-300 text-slate-700 px-4 py-2 rounded-lg font-medium text-sm">Cancelar</button>
                            <button type="button" wire:click="guardarComunidadRapida" class="bg-sky-600 hover:bg-sky-700 text-white px-5 py-2 rounded-lg font-bold shadow-sm text-sm" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="guardarComunidadRapida"><i class='bx bx-check mr-1'></i> Registrar</span>
                                <span wire:loading wire:target="guardarComunidadRapida">Guardando...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>