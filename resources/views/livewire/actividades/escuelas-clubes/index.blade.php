<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Instituciones y Clubes</h2>
            <p class="text-sm text-gray-500 mt-1">Gestión de escuelas deportivas, clubes, empresas e instituciones educativas.</p>
        </div>
        
        <div class="flex items-center space-x-3">
            <a href="{{ route('actividades.escuelas.create') }}" wire:navigate class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2.5 rounded-lg font-bold transition flex items-center shadow-sm text-sm">
                <i class='bx bx-plus-circle mr-2 text-lg'></i>
                Registrar Institución
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col">
        
        {{-- BARRA DE BÚSQUEDA --}}
        <div class="p-4 border-b border-slate-200 bg-slate-50 flex items-center">
            <div class="relative flex-1 max-w-lg">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class='bx bx-search text-slate-400'></i>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" class="block w-full pl-10 pr-3 py-2 border border-slate-300 rounded-lg leading-5 bg-white placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-colors" placeholder="Buscar por nombre, RIF/Código, tipo de organización o sector...">
            </div>
            <div wire:loading wire:target="search" class="ml-3 text-teal-600">
                <i class='bx bx-loader-alt animate-spin text-xl'></i>
            </div>
        </div>

        {{-- TABLA CON ORDENAMIENTO --}}
        <div class="overflow-x-auto flex-1">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-100 text-slate-500 uppercase tracking-wider text-[11px] font-bold">
                    <tr>
                        <th class="px-6 py-4 font-semibold cursor-pointer hover:bg-slate-200 transition-colors group" wire:click="sortBy('nombre_escuela')">
                            <div class="flex items-center space-x-1">
                                <span>Institución / Organización</span>
                                <span class="text-slate-400 group-hover:text-slate-600 transition-opacity">
                                    @if($sortField === 'nombre_escuela')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-blue-600'></i>
                                    @else
                                        <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="px-6 py-4 font-semibold">Clasificación</th>
                        <th class="px-6 py-4 font-semibold cursor-pointer hover:bg-slate-200 transition-colors group" wire:click="sortBy('encargado_id')">
                            <div class="flex items-center space-x-1">
                                <span>Director / Encargado</span>
                                <span class="text-slate-400 group-hover:text-slate-600 transition-opacity">
                                    @if($sortField === 'encargado_id')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-blue-600'></i>
                                    @else
                                        <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="px-6 py-4 font-semibold text-center cursor-pointer hover:bg-slate-200 transition-colors group" wire:click="sortBy('atletas_count')">
                            <div class="flex items-center justify-center space-x-1">
                                <span>Atletas</span>
                                <span class="text-slate-400 group-hover:text-slate-600 transition-opacity">
                                    @if($sortField === 'atletas_count')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-base text-blue-600'></i>
                                    @else
                                        <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @forelse($escuelas as $escuela)
                        <tr class="hover:bg-slate-50 transition-colors">
                            
                            {{-- LOGO Y NOMBRE --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="shrink-0 h-10 w-10 bg-slate-100 rounded-full border border-slate-200 flex items-center justify-center overflow-hidden">
                                        @if($escuela->logo_url)
                                            <img src="{{ asset('storage/' . $escuela->logo_url) }}" alt="Logo" class="h-full w-full object-cover">
                                        @else
                                            <i class='bx bx-buildings text-xl text-slate-400'></i>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <div class="font-bold text-slate-800">{{ $escuela->nombre_escuela }}</div>
                                        <div class="text-xs text-slate-500 font-mono mt-0.5">
                                            @if($escuela->identificador_legal)
                                                {{ $escuela->identificador_legal }}
                                            @else
                                                <span class="italic">Sin identificador</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- CLASIFICACIÓN --}}
                            <td class="px-6 py-4">
                                <div class="flex flex-col space-y-1 items-start">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200">
                                        {{ $escuela->tipoOrganizacion->nombre ?? 'No definido' }}
                                    </span>
                                    
                                    @if($escuela->naturalezaJuridica)
                                        @php $sector = strtolower($escuela->naturalezaJuridica->nombre); @endphp
                                        @if($sector === 'público' || $sector === 'publico')
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Sector Público
                                            </span>
                                        @elseif($sector === 'privado')
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                Sector Privado
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                                                Mixto / Otro
                                            </span>
                                        @endif
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gray-100 text-gray-500 border border-gray-200">
                                            Sector no definido
                                        </span>
                                    @endif

                                    @if($escuela->club_legal == '1')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Con personalidad jurídica
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- DIRECTOR / ENCARGADO --}}
                            <td class="px-6 py-4">
                                @if($escuela->encargado)
                                    <div class="font-medium text-slate-700">
                                        {{ $escuela->encargado->persona->nombre }} {{ $escuela->encargado->persona->apellido }}
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400 italic">No asignado</span>
                                @endif
                            </td>

                            {{-- ATLETAS --}}
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $escuela->atletas_count > 0 ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-slate-100 text-slate-500 border-slate-200' }}">
                                    {{ $escuela->atletas_count }}
                                </span>
                            </td>

                            {{-- ACCIONES --}}
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <a href="{{ route('actividades.escuelas.show', $escuela->id) }}" wire:navigate class="text-slate-400 hover:text-sky-600 transition-colors p-1" title="Ver Expediente">
                                    <i class='bx bx-show text-xl'></i>
                                </a>
                                <button type="button" x-data @click="$dispatch('editar-escuela', { id: {{ $escuela->id }} })" class="text-slate-400 hover:text-amber-500 transition-colors p-1 ml-1" title="Editar Rápidamente">
                                    <i class='bx bx-edit-alt text-xl'></i>
                                </button>
                                <button type="button" wire:click="confirmarEliminacion({{ $escuela->id }})" class="text-slate-400 hover:text-red-600 transition-colors p-1 ml-1" title="Eliminar Institución">
                                    <i class='bx bx-trash text-xl'></i>
                                </button>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                <div class="flex flex-col items-center justify-center">
                                    <i class='bx bx-building-house text-5xl text-slate-300 mb-3'></i>
                                    <p class="text-base font-medium text-slate-600">No se encontraron instituciones registradas.</p>
                                    <p class="text-sm mt-1">Puedes comenzar registrando una nueva escuela o club.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINACIÓN --}}
        @if($escuelas->hasPages())
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200">
                {{ $escuelas->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL DE CONFIRMACIÓN DE ELIMINACIÓN --}}
    <div x-data="{ open: @entangle('modalEliminar') }" x-show="open" class="relative z-[70]" style="display: none;">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" x-transition class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-trash text-2xl text-red-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-slate-900">Eliminar Institución</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-slate-500">¿Estás seguro de que deseas eliminar <span class="font-bold text-slate-800">"{{ $nombreEscuelaAEliminar }}"</span>? Esta acción eliminará permanentemente la institución del sistema.</p>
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

    {{-- INYECCIÓN DEL MODAL DE EDICIÓN --}}
    <livewire:actividades.escuelas-clubes.edit />

</div>