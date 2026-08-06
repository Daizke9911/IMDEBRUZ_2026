<div x-data="{ showHelp: false }">
    {{-- FILA SUPERIOR: TÍTULO Y BOTONES DE ACCIÓN --}}
    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Planes Físicos</h2>
            <p class="text-sm text-gray-500 mt-1">Gestión de programas de entrenamiento de <strong>IMDEBRUZ</strong></p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="flex items-center gap-2">
                {{-- BOTÓN REPORTE PDF --}}
                <button wire:click="generarReporte" wire:loading.attr="disabled" 
                    class="bg-red-600 hover:bg-red-700 disabled:bg-red-400 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm w-full sm:w-auto font-medium">
                    <span wire:loading.remove wire:target="generarReporte" class="flex items-center">
                        <i class='bx bxs-file-pdf text-xl md:mr-2'></i>
                        <span class="whitespace-nowrap max-md:hidden">Reporte</span>
                    </span>
                    <span wire:loading wire:target="generarReporte" class="flex items-center">
                        <i class='bx bx-loader-alt animate-spin text-xl md:mr-2'></i>
                        <span class="whitespace-nowrap max-md:hidden">Generando...</span>
                    </span>
                </button>

                {{-- BOTÓN NUEVO PLAN --}}
                @can('crear-plan-fisico')
                <a href="{{ route('planes-fisicos.create') }}" wire:navigate 
                    class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm w-full sm:w-auto font-medium">
                    <i class='bx bx-plus text-xl md:mr-2'></i>
                    <span class="whitespace-nowrap max-md:hidden">Nuevo Plan</span>
                </a>
                @endcan

                {{-- BOTÓN DE AYUDA --}}
                <button @click="showHelp = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                    <i class='bx bx-info-circle text-xl p-1'></i>
                </button>
            </div>
        </div>
    </div>

    {{-- TABS --}}
    <div wire:ignore>
        <x-tabs.index>
            <x-tabs.link route="planes-fisicos.index" icon="bx bx-dumbbell">
                Planes Físicos
            </x-tabs.link>

            <x-tabs.link route="planes-fisicos.estadisticas" icon="bx bx-pie-chart">
                Estadísticas
            </x-tabs.link>
        </x-tabs.index>
    </div>

    {{-- PANEL DE FILTROS Y BÚSQUEDA --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- BUSCADOR GENERAL --}}
            <div>
                <label for="search" class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
                    <i class='bx bx-search text-blue-500 text-lg'></i> Búsqueda Rápida
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class='bx bx-search text-gray-400 text-lg'></i>
                    </div>
                    <input wire:model.live.debounce.300ms="search" type="text" id="search" 
                        class="block w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg leading-5 bg-gray-50 placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-colors" 
                        placeholder="Buscar por plan, atleta o entrenador...">
                    @if($search)
                        <button wire:click="$set('search', '')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-red-500 transition-colors">
                            <i class='bx bx-x text-xl'></i>
                        </button>
                    @endif
                </div>
            </div>
            {{-- FILTRO POR ESTADO --}}
            <div>
                <label for="estadoFiltro" class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
                    <i class='bx bx-filter-alt text-teal-500 text-lg'></i> Filtrar por Estado
                </label>
                <select wire:model.live="estadoFiltro" id="estadoFiltro"
                    class="block w-full py-2.5 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-colors cursor-pointer">
                    <option value="">Todos los estados</option>
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                    <option value="completado">Completado</option>
                    <option value="finalizado">Finalizado</option>
                </select>
            </div>
        </div>
    </div>

    {{-- BARRA DE ACCIONES MASIVAS --}}
    @if(count($seleccionados) > 0)
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-4 flex flex-col sm:flex-row items-center justify-between gap-3 animate-pulse-once">
        <p class="text-sm font-bold text-blue-800">
            <i class='bx bx-check-square mr-1'></i> {{ count($seleccionados) }} plan(es) seleccionado(s)
        </p>
        <div class="flex items-center gap-2">
            @can('editar-plan-fisico')
            <button wire:click="abrirModalMasivo" class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold px-4 py-2 rounded-lg transition-colors flex items-center gap-1">
                <i class='bx bx-edit text-lg'></i> Cambiar Estado
            </button>
            @endcan
            <button wire:click="$set('seleccionados', [])" class="bg-white border border-gray-300 text-slate-600 text-sm font-bold px-4 py-2 rounded-lg hover:bg-gray-50 transition-colors">
                Deseleccionar
            </button>
        </div>
    </div>
    @endif

    {{-- TABLE --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider">
                        <th class="p-4 font-semibold w-10">
                            <input type="checkbox" wire:click="toggleTodos({{ json_encode($planes->pluck('id')->toArray()) }})" {{ count($seleccionados) === $planes->count() && $planes->count() > 0 ? 'checked' : '' }} class="rounded border-gray-300 text-teal-600 focus:ring-teal-500 cursor-pointer">
                        </th>
                        <th class="p-4 font-semibold">Plan</th>
                        <th class="p-4 font-semibold">Atleta</th>
                        <th class="p-4 font-semibold hidden md:table-cell">Entrenador</th>
                        <th class="p-4 font-semibold hidden lg:table-cell">Vigencia</th>
                        <th class="p-4 font-semibold hidden lg:table-cell">Estado</th>
                        <th class="p-4 font-semibold text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($planes as $plan)
                    <tr class="hover:bg-slate-50 transition-colors {{ in_array($plan->id, $seleccionados) ? 'bg-blue-50/50' : '' }}">
                        <td class="p-4">
                            <input type="checkbox" wire:click="toggleSeleccion({{ $plan->id }})" {{ in_array($plan->id, $seleccionados) ? 'checked' : '' }} class="rounded border-gray-300 text-teal-600 focus:ring-teal-500 cursor-pointer">
                        </td>
                        <td class="p-4">
                            <p class="font-semibold text-slate-800">{{ $plan->nombre_plan }}</p>
                        </td>
                        <td class="p-4 text-gray-700">
                            <div class="text-sm text-gray-900 font-medium">
                                {{ $plan->atleta?->persona?->nombre }} {{ $plan->atleta?->persona?->apellido }}
                            </div>
                            <div class="text-xs text-gray-500 flex items-center mt-1">
                                <i class='bx bx-id-card mr-1'></i> {{ $plan->atleta?->persona?->cedula ?? 'N/A' }}
                            </div>
                        </td>
                        <td class="p-4 text-gray-600 hidden md:table-cell">
                            {{ $plan->entrenador?->persona?->nombre }} {{ $plan->entrenador?->persona?->apellido }}
                        </td>
                        <td class="p-4 text-gray-500 text-sm hidden lg:table-cell">
                            {{ $plan->fecha_inicio->format('d/m/Y') }} → {{ $plan->fecha_fin->format('d/m/Y') }}
                        </td>
                        <td class="p-4 hidden lg:table-cell">
                            @php $badge = match($plan->estado) {
                                'activo'     => 'bg-green-100 text-green-800 border border-green-200',
                                'completado' => 'bg-sky-100 text-sky-800 border border-sky-200',
                                default      => 'bg-slate-100 text-slate-600 border border-slate-200',
                            }; @endphp
                            <span class="px-2 inline-flex items-center text-xs font-semibold rounded-full {{ $badge }}">
                                {{ ucfirst($plan->estado) }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="flex items-center justify-center space-x-3">
                                <a href="{{ route('planes-fisicos.show', $plan->id) }}" wire:navigate
                                    class="text-slate-500 hover:text-slate-800 transition-colors p-1" title="Ver">
                                    <i class='bx bx-show text-xl'></i>
                                </a>
                                @can('editar-plan-fisico')
                                <a href="{{ route('planes-fisicos.edit', $plan->id) }}" wire:navigate
                                    class="text-blue-500 hover:text-blue-700 transition-colors p-1" title="Editar">
                                    <i class='bx bx-edit text-xl'></i>
                                </a>
                                @endcan
                                @can('eliminar-plan-fisico')
                                <button wire:click="confirmarEliminacion({{ $plan->id }})"
                                    class="text-red-400 hover:text-red-600 transition-colors p-1" title="Eliminar">
                                    <i class='bx bx-trash text-xl'></i>
                                </button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <i class='bx bx-dumbbell text-5xl mb-3 text-blue-200'></i>
                                <p class="text-lg font-medium text-gray-700">No hay planes físicos registrados</p>
                                <p class="text-sm mt-1">Haz clic en "Nuevo Plan" para comenzar.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($planes->hasPages())
        <div class="p-4 border-t border-gray-100 bg-gray-50">{{ $planes->links() }}</div>
        @endif
    </div>

    {{-- MODAL ACTUALIZACIÓN MASIVA --}}
    <div x-data="{ open: @entangle('modalMasivo') }" x-show="open" class="relative z-50" style="display:none;">
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-teal-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-edit text-2xl text-teal-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left flex-1">
                                <h3 class="text-lg font-bold text-gray-900">Actualización Masiva de Estado</h3>
                                <p class="text-sm text-gray-500 mt-2">
                                    Se actualizarán <strong>{{ count($seleccionados) }} plan(es)</strong> al estado seleccionado.
                                </p>
                                <div class="mt-4">
                                    <label class="block text-sm font-bold text-slate-700 mb-1">Nuevo Estado</label>
                                    <select wire:model="estadoMasivo" class="block w-full rounded-lg border-gray-300 py-2.5 focus:border-teal-500 focus:ring-teal-500 sm:text-sm bg-white cursor-pointer shadow-sm">
                                        <option value="activo">Activo</option>
                                        <option value="inactivo">Inactivo</option>
                                        <option value="completado">Completado</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button wire:click="actualizarMasivo" type="button" wire:loading.attr="disabled" class="inline-flex w-full justify-center rounded-lg bg-teal-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-700 sm:ml-3 sm:w-auto transition-colors">
                            <span wire:loading.remove wire:target="actualizarMasivo">Actualizar Todos</span>
                            <span wire:loading wire:target="actualizarMasivo"><i class='bx bx-loader-alt animate-spin mr-2'></i>Procesando...</span>
                        </button>
                        <button wire:click="$set('modalMasivo',false)" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- MODAL ELIMINAR --}}
    <div x-data="{ open: @entangle('modalEliminar') }" x-show="open" class="relative z-50" style="display:none;">
        <div x-show="open"
            x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open"
                    x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                    class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-error text-2xl text-red-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold text-gray-900">Eliminar Plan Físico</h3>
                                <p class="text-sm text-gray-500 mt-2">
                                    ¿Estás seguro de eliminar <strong>{{ $nombrePlanAEliminar }}</strong>?
                                    <br><span class="font-bold text-red-600">Esta acción no se puede deshacer.</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button wire:click="eliminar" type="button" wire:loading.attr="disabled"
                            class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors">
                            <span wire:loading.remove wire:target="eliminar">Sí, eliminar</span>
                            <span wire:loading wire:target="eliminar"><i class='bx bx-loader-alt animate-spin mr-2'></i>Eliminando...</span>
                        </button>
                        <button wire:click="$set('modalEliminar',false)" type="button"
                            class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL ATLETA RÁPIDO (x-show — nunca se destruye del DOM) --}}
    <div x-data="{ show: $wire.entangle('modalNuevoAtleta') }"
         x-show="show"
         x-cloak
         class="fixed inset-0 z-[60] flex items-center justify-center p-4"
         style="display:none;"
         aria-labelledby="modal-atleta-index" role="dialog" aria-modal="true">

        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity"
             @click="show = false"
             x-show="show"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        </div>

        <div x-show="show"
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md border border-gray-100 overflow-hidden">

            {{-- Cabecera --}}
            <div class="bg-slate-50 px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2" id="modal-atleta-index">
                        <i class='bx bx-user-plus text-teal-600 text-xl'></i> Atleta Exprés
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">Se creará y seleccionará automáticamente.</p>
                </div>
                <button type="button" @click="show = false" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                    <i class='bx bx-x text-3xl'></i>
                </button>
            </div>

            {{-- Cuerpo --}}
            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Nombre <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="nuevo_atleta_nombre" placeholder="Ej: Carlos Eduardo"
                        class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-2.5 shadow-sm">
                    @error('nuevo_atleta_nombre') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Apellido <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="nuevo_atleta_apellido" placeholder="Ej: González Pérez"
                        class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-2.5 shadow-sm">
                    @error('nuevo_atleta_apellido') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Cédula de Identidad <span class="text-red-500">*</span></label>
                    <div class="flex">
                        <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 text-gray-500 font-bold sm:text-sm">
                            V-
                        </span>
                        <input type="text" wire:model="nuevo_atleta_cedula" inputmode="numeric" pattern="[0-9]*" maxlength="10" placeholder="12345678"
                            class="block w-full flex-1 rounded-none rounded-r-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-2.5 shadow-sm">
                    </div>
                    @error('nuevo_atleta_cedula') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Pie --}}
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end gap-3">
                <button type="button" @click="show = false"
                    class="px-5 py-2.5 rounded-lg border border-gray-300 bg-white text-sm font-bold text-slate-700 hover:bg-gray-50 transition-colors shadow-sm focus:outline-none">
                    Cancelar
                </button>
                <button type="button" wire:click="guardarNuevoAtleta" wire:loading.attr="disabled"
                    class="px-5 py-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-sm font-bold text-white shadow-sm transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500">
                    <span wire:loading.remove wire:target="guardarNuevoAtleta" class="flex items-center">
                        <i class='bx bx-check mr-2 text-lg'></i> Crear y Seleccionar
                    </span>
                    <span wire:loading wire:target="guardarNuevoAtleta" class="flex items-center">
                        <i class='bx bx-loader-alt animate-spin mr-2 text-lg'></i> Guardando...
                    </span>
                </button>
            </div>
        </div>
    </div>
       {{-- MODAL DE AYUDA (ALPINE.JS) --}}
    <div x-show="showHelp" @keydown.escape.window="showHelp = false"
         class="relative z-[60]" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true" 
         style="display: none;">
        
        <div x-show="showHelp" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="showHelp = false"
             class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="showHelp" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-blue-100 p-2 rounded-lg">
                                <i class='bx bx-info-circle text-2xl text-blue-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía del Módulo Planes Físicos</h3>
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

                    <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto">
                        <div class="space-y-8">
                            
                            {{-- Introducción --}}
                            <section>
                                <p class="text-sm text-gray-600 leading-relaxed bg-blue-50/50 p-4 rounded-lg border border-blue-100">
                                    Este módulo te permite estructurar y gestionar los planes de entrenamiento físico de los atletas de <strong>IMDEBRUZ</strong>.
                                </p>
                            </section>

                            {{-- Herramientas Avanzadas --}}
                            <section class="bg-slate-50 p-5 rounded-xl border border-slate-200">
                                <h4 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                                    <i class='bx bx-wrench text-slate-500'></i> Herramientas Disponibles
                                </h4>
                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div class="bg-white p-3 rounded-lg border border-slate-100 shadow-sm hover:border-red-300 transition-colors">
                                        <h5 class="text-xs font-bold text-slate-800 flex items-center gap-1.5"><i class='bx bxs-file-pdf text-red-500'></i> Reportes PDF</h5>
                                        <p class="text-[11px] text-gray-500 mt-1">Haz clic en "Reporte" en la esquina superior derecha para generar un listado de los planes físicos.</p>
                                    </div>
                                    <div class="bg-white p-3 rounded-lg border border-slate-100 shadow-sm hover:border-blue-300 transition-colors">
                                        <h5 class="text-xs font-bold text-slate-800 flex items-center gap-1.5"><i class='bx bx-plus text-blue-500'></i> Nuevo Plan</h5>
                                        <p class="text-[11px] text-gray-500 mt-1">Crea un nuevo programa de entrenamiento para los atletas.</p>
                                    </div>
                                </div>
                            </section>

                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="showHelp = false" type="button" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
                            Entendido
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

