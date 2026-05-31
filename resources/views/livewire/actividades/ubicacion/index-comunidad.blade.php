<div class="max-w-7xl mx-auto">
    <div class="block md:flex md:justify-between">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-800">Administración de Comunidades</h2>
            <p class="text-sm text-gray-500 mt-1">Gestiona los sectores, barrios y urbanizaciones.</p>
        </div>

        {{-- PESTAÑAS DE NAVEGACIÓN --}}
        <div class="flex items-center space-x-1 bg-gray-100/50 p-1 rounded-xl w-fit mb-8 border border-gray-200 shadow-sm">
            <a href="{{ route('actividades.comunidades.index') }}" wire:navigate class="flex items-center px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300" :class="tema === 'default' || tema === '' ? 'bg-white text-blue-600 shadow-sm' : 'bg-white ' + temas[tema].text + ' shadow-sm'">
                <i class='bx bx-buildings mr-2 text-lg'></i> Comunidades
            </a>
            <a href="{{ route('actividades.parroquias.index') }}" wire:navigate class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
                <i class='bx bx-map-alt mr-2 text-lg opacity-70'></i> Parroquias
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- FORMULARIO --}}
        <div class="col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden sticky top-6">
                <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex items-center" :class="temas[tema].bg + ' bg-opacity-10'">
                    <i class='bx {{ $modoEdicion ? 'bx-edit' : 'bx-plus-circle' }} text-2xl mr-2' :class="temas[tema].text"></i>
                    <h3 class="text-lg font-bold text-gray-800">{{ $modoEdicion ? 'Editar Comunidad' : 'Nueva Comunidad' }}</h3>
                </div>
                <form wire:submit.prevent="guardar" class="p-6 space-y-5">
                    <div>
                        <x-input-label value="Parroquia Perteneciente *" />
                        <select wire:model="parroquia_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500">
                            <option value="">Seleccione...</option>
                            @foreach($parroquias_collection as $parroquia)
                                <option value="{{ $parroquia->id }}">{{ $parroquia->parroquia }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('parroquia_id')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="Nombre de la Comunidad *" />
                        <x-text-input wire:model="comunidad" type="text" class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('comunidad')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="Descripción (Opcional)" />
                        <textarea wire:model="descripcion" rows="3" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500"></textarea>
                        <x-input-error :messages="$errors->get('descripcion')" class="mt-2" />
                    </div>
                    <div class="pt-2 flex flex-col space-y-3">
                        <button type="submit" class="w-full text-white px-4 py-2.5 rounded-lg font-bold transition shadow-sm flex justify-center" :class="temas[tema].bg + ' hover:opacity-90'" wire:loading.attr="disabled">
                            <i class='bx bx-save mr-2'></i> {{ $modoEdicion ? 'Guardar Cambios' : 'Registrar' }}
                        </button>
                        @if($modoEdicion)
                            <button type="button" wire:click="cancelarEdicion" class="w-full bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-50 text-sm">Cancelar</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- TABLA --}}
        <div class="col-span-1 lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden flex flex-col h-full">
                <div class="p-4 border-b border-gray-200"><x-text-input wire:model.live.debounce.300ms="search" type="text" class="w-full max-w-md text-sm" placeholder="Buscar comunidad o parroquia..." /></div>
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider">
                            <tr>
                                <th class="p-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group text-left" wire:click="sortBy('comunidad')">
                                    <div class="flex items-center space-x-1">
                                        <span>Comunidad</span>
                                        <span class="text-gray-400 group-hover:text-gray-600 transition-opacity">
                                            @if($sortField === 'comunidad')
                                                <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-sky-600'></i>
                                            @else
                                                <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                            @endif
                                        </span>
                                    </div>
                                </th>
                                <th class="p-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group text-left" wire:click="sortBy('parroquia_id')">
                                    <div class="flex items-center space-x-1">
                                        <span>Parroquia</span>
                                        <span class="text-gray-400 group-hover:text-gray-600 transition-opacity">
                                            @if($sortField === 'parroquia_id')
                                                <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-sky-600'></i>
                                            @else
                                                <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                            @endif
                                        </span>
                                    </div>
                                </th>
                                <th class="p-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group text-center" wire:click="sortBy('personas_count')">
                                    <div class="flex items-center justify-center space-x-1">
                                        <span>Habitantes</span>
                                        <span class="text-gray-400 group-hover:text-gray-600 transition-opacity">
                                            @if($sortField === 'personas_count')
                                                <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-sky-600'></i>
                                            @else
                                                <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                            @endif
                                        </span>
                                    </div>
                                </th>
                                <th class="p-4 font-semibold text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($comunidades as $item)
                                <tr class="hover:bg-slate-50 transition {{ $item->id === $comunidad_id ? 'bg-sky-50' : '' }}">
                                    <td class="p-4"><div class="font-bold text-gray-800">{{ $item->comunidad }}</div><div class="text-xs text-gray-500 mt-1 truncate max-w-xs">{{ $item->descripcion }}</div></td>
                                    <td class="p-4 text-gray-600 text-sm">{{ ucfirst($item->parroquia->parroquia) ?? 'N/A' }}</td>
                                    <td class="p-4 text-center"><span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $item->personas_count > 0 ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-gray-100 text-gray-500' }}">{{ $item->personas_count }}</span></td>
                                    <td class="p-4 text-center whitespace-nowrap">
                                        <button wire:click="editar({{ $item->id }})" class="text-blue-500 hover:text-blue-700 p-1"><i class='bx bx-edit text-xl'></i></button>
                                        <button wire:click="confirmarEliminacion({{ $item->id }})" class="text-red-500 hover:text-red-700 p-1 ml-2"><i class='bx bx-trash text-xl'></i></button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="p-8 text-center text-gray-500">No se encontraron comunidades.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($comunidades->hasPages())<div class="p-4 bg-gray-50 border-t border-gray-100">{{ $comunidades->links() }}</div>@endif
            </div>
        </div>
    </div>

    {{-- MODAL ELIMINAR --}}
    <div x-data="{ open: @entangle('modalEliminar') }" x-show="open" class="relative z-50" style="display: none;">
        <div class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 w-screen flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl sm:w-full sm:max-w-lg border border-gray-100 overflow-hidden">
                <div class="p-6 sm:flex sm:items-start">
                    <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0"><i class='bx bx-trash text-2xl text-red-600'></i></div>
                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left"><h3 class="text-lg font-bold">Eliminar Comunidad</h3><p class="text-sm text-gray-500 mt-2">¿Eliminar "{{ $nombreComunidadAEliminar }}"? Esta acción no se puede deshacer.</p></div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse"><button wire:click="eliminar" class="w-full sm:w-auto bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold sm:ml-3">Eliminar</button><button wire:click="$set('modalEliminar', false)" class="mt-3 sm:mt-0 w-full sm:w-auto bg-white border border-gray-300 text-gray-900 px-4 py-2 rounded-lg hover:bg-gray-50">Cancelar</button></div>
            </div>
        </div>
    </div>
</div>