<div class="max-w-7xl mx-auto">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Administración de Disciplinas</h2>
        <p class="text-sm text-gray-500 mt-1">Gestiona las disciplinas que maneja IMDEBRUZ.</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 max-lg:min-h-screen">
        
        <div class="w-full lg:w-1/3">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 sticky">
                
                {{-- MODO CREAR --}}
                @if($modo === 'crear')
                    <h2 class="text-xl font-bold text-slate-800 mb-4">Nueva Disciplina</h2>
                    <form wire:submit.prevent="guardar" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Nombre</label>
                            <input type="text" wire:model="nombre_disciplina" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                            @error('nombre_disciplina') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Descripción</label>
                            <textarea wire:model="descripcion" rows="4" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm"></textarea>
                            @error('descripcion') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-sky-600 hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 transition-colors">
                            Guardar Disciplina
                        </button>
                    </form>

                {{-- MODO EDITAR --}}
                @elseif($modo === 'editar')
                    <h2 class="text-xl font-bold mb-4 text-sky-600">Editar Disciplina</h2>
                    <form wire:submit.prevent="actualizar" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Nombre</label>
                            <input type="text" wire:model="nombre_disciplina" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                            @error('nombre_disciplina') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Descripción</label>
                            <textarea wire:model="descripcion" rows="4" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm"></textarea>
                            @error('descripcion') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex space-x-3 mt-4">
                            <button type="button" wire:click="cancelar" class="w-1/2 flex justify-center py-2 px-4 border border-slate-300 rounded-md shadow-sm text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 transition-colors">
                                Cancelar
                            </button>
                            <button type="submit" class="w-1/2 flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-sky-600 hover:bg-sky-700 transition-colors">
                                Actualizar
                            </button>
                        </div>
                    </form>

                {{-- MODO VER --}}
                @elseif($modo === 'ver')
                    <h2 class="text-xl font-bold text-slate-800 mb-4">Detalles de la Disciplina</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Nombre</label>
                            <p class="mt-1 text-slate-900 font-medium">{{ $nombre_disciplina }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Descripción</label>
                            <p class="mt-1 text-slate-700">{{ $descripcion ?: 'Sin descripción.' }}</p>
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

        <div class="w-full lg:w-2/3">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <h2 class="text-xl font-bold text-slate-800 mb-4">Listado de Disciplinas</h2>
                
                <div class="mb-4">
                    <input type="text" wire:model.live="search" placeholder="Buscar disciplinas..." class="w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider">
                            <tr>
                                <th class="p-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group rounded-tl-xl text-left" wire:click="sortBy('nombre_disciplina')">
                                    <div class="flex items-center space-x-1">
                                        <span>Nombre</span>
                                        <span class="text-gray-400 group-hover:text-gray-600 transition-opacity">
                                            @if($sortField === 'nombre_disciplina')
                                                <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-sky-600'></i>
                                            @else
                                                <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                            @endif
                                        </span>
                                    </div>
                                </th>
                                <th class="p-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group hidden md:table-cell text-left" wire:click="sortBy('descripcion')">
                                    <div class="flex items-center space-x-1">
                                        <span>Descripción</span>
                                        <span class="text-gray-400 group-hover:text-gray-600 transition-opacity">
                                            @if($sortField === 'descripcion')
                                                <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-sky-600'></i>
                                            @else
                                                <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                            @endif
                                        </span>
                                    </div>
                                </th>
                                <th class="p-4 font-semibold text-right rounded-tr-xl">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @foreach($disciplinas as $disciplina)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">
                                    {{ $disciplina->nombre_disciplina }}
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500 hidden md:table-cell">
                                    {{ Str::limit($disciplina->descripcion, 50) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    <button wire:click="ver({{ $disciplina->id }})" class="text-slate-400 hover:text-sky-600 transition-colors" title="Ver">
                                        <i class='bx bx-show text-xl'></i>
                                    </button>
                                    <button wire:click="editar({{ $disciplina->id }})" class="text-slate-400 hover:text-amber-500 transition-colors" title="Editar">
                                        <i class='bx bx-edit-alt text-xl'></i>
                                    </button>
                                    <button wire:click="confirmarEliminacion({{ $disciplina->id }})" class="text-slate-400 hover:text-red-600 transition-colors" title="Eliminar">
                                        <i class='bx bx-trash text-xl'></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $disciplinas->links() }}
                </div>
            </div>
        </div>

        @if($modalEliminar)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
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
                                <h3 class="text-lg leading-6 font-medium text-slate-900" id="modal-title">Eliminar Disciplina</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-slate-500">¿Estás seguro de que deseas eliminar esta disciplina? Esta acción no se puede deshacer y podría afectar a los entrenadores vinculados a ella.</p>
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

        @if(session('status'))
        <div class="fixed bottom-4 right-4 bg-emerald-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-3 z-50">
            <i class='bx bx-check-circle text-xl'></i>
            <span>{{ session('status') }}</span>
        </div>
        @endif
    </div>
</div>