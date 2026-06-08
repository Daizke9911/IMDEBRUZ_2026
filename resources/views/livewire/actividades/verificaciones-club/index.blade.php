<div>
    <div class="flex max-md:flex-col md:justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Actas de Supervisión</h2>
            <p class="text-sm text-gray-500 mt-1">Historial de inspecciones y visitas a clubes deportivos</p>
        </div>
        
        <div class="flex items-center space-x-3">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class='bx bx-search text-gray-400'></i>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" class="block w-64 pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 sm:text-sm" placeholder="Buscar...">
            </div>

            <button wire:click="generarPDF" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors shadow-sm" wire:loading.attr="disabled">
                <i wire:loading.remove wire:target="generarPDF" class='bx bxs-file-pdf text-xl'></i>
                <i wire:loading wire:target="generarPDF" class='bx bx-loader-alt text-xl animate-spin'></i>
            </button>

            <a href="{{ route('actividades.verificaciones.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors shadow-sm" wire:navigate>
                <i class='bx bx-plus text-xl md:mr-2'></i> <p class="max-md:hidden">Registrar Acta</p>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="p-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group rounded-tl-xl" wire:click="sortBy('fecha_visita')">
                            <div class="flex items-center space-x-1">
                                <span>Fecha de Visita</span>
                                <span class="text-gray-400 group-hover:text-gray-600">
                                    @if($sortField === 'fecha_visita')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-teal-600'></i>
                                    @else
                                        <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="p-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group" wire:click="sortBy('escuela_club_id')">
                            <div class="flex items-center space-x-1">
                                <span>Club / Escuela</span>
                                <span class="text-gray-400 group-hover:text-gray-600">
                                    @if($sortField === 'escuela_club_id')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-teal-600'></i>
                                    @else
                                        <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="p-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group" wire:click="sortBy('comunidad')">
                            <div class="flex items-center space-x-1">
                                <span>Comunidad</span>
                                <span class="text-gray-400 group-hover:text-gray-600">
                                    @if($sortField === 'comunidad')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-teal-600'></i>
                                    @else
                                        <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="p-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group" wire:click="sortBy('disciplina_id')">
                            <div class="flex items-center space-x-1">
                                <span>Disciplina Verificada</span>
                                <span class="text-gray-400 group-hover:text-gray-600">
                                    @if($sortField === 'disciplina_id')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-teal-600'></i>
                                    @else
                                        <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="p-4 font-semibold cursor-pointer hover:bg-slate-100 transition-colors group" wire:click="sortBy('visitador_nombre')">
                            <div class="flex items-center space-x-1">
                                <span>Inspeccionado por</span>
                                <span class="text-gray-400 group-hover:text-gray-600">
                                    @if($sortField === 'visitador_nombre')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-teal-600'></i>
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
                    @forelse($verificaciones as $acta)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4">
                                <div class="flex items-center">
                                    <div class="h-8 w-8 rounded bg-teal-50 text-teal-600 flex items-center justify-center mr-3 border border-teal-100">
                                        <i class='bx bx-calendar text-lg'></i>
                                    </div>
                                    <span class="text-gray-900 font-medium">
                                        {{ \Carbon\Carbon::parse($acta->fecha_visita)->format('d/m/Y') }}
                                    </span>
                                </div>
                            </td>
                            <td class="p-4 text-gray-900 font-bold">
                                {{ $acta->escuelaClub->nombre_escuela ?? 'Club Eliminado' }}
                            </td>
                            <td class="p-4 text-gray-600">
                                <i class='bx bx-map text-gray-400 mr-1'></i> {{ $acta->comunidad->comunidad ?? 'N/A' }}
                            </td>
                            <td class="p-4 text-gray-600">
                                {{ $acta->disciplina->nombre_disciplina ?? 'No especificada' }}
                            </td>
                            <td class="p-4 text-gray-600">
                                {{ $acta->visitador_nombre }}
                            </td>
                            <td class="p-4">
                                <div class="flex items-center justify-center space-x-3">
                                    <a href="{{ route('actividades.verificaciones.show', $acta->id) }}" wire:navigate class="text-slate-500 hover:text-slate-800" title="Ver Acta">
                                        <i class='bx bx-show text-xl'></i>
                                    </a>
                                    <a href="{{ route('actividades.verificaciones.edit', $acta->id) }}" wire:navigate class="text-blue-500 hover:text-blue-700" title="Editar Acta">
                                        <i class='bx bx-edit text-xl'></i>
                                    </a>
                                    <button wire:click="confirmarEliminacion({{ $acta->id }})" class="text-red-500 hover:text-red-700" title="Eliminar Acta">
                                        <i class='bx bx-trash text-xl'></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class='bx bx-file-blank text-5xl mb-3 text-teal-200'></i>
                                    <p class="text-lg font-medium text-gray-700">No hay actas de verificación registradas</p>
                                    <p class="text-sm mt-1">Haz clic en "Registrar Acta" para iniciar una nueva inspección.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($verificaciones->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50">
                {{ $verificaciones->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL DE ELIMINACIÓN --}}
    <div x-data="{ open: @entangle('modalEliminar') }" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-error text-2xl text-red-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title">
                                    Eliminar Acta de Verificación
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        ¿Estás seguro de que deseas eliminar el acta del club <b>{{ $nombreClubAEliminar }}</b> con fecha <b>{{ $fechaActaAEliminar }}</b>? 
                                        <br><br> 
                                        <span class="font-bold text-red-600">Esta acción no se puede deshacer.</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button wire:click="eliminar" type="button" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="eliminar">Eliminar Acta</span>
                            <span wire:loading wire:target="eliminar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Eliminando...</span>
                        </button>
                        <button wire:click="cerrarModalEliminar" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>