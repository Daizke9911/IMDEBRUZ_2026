<div>
    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Núcleo Nutricional</h2>
            <p class="text-sm text-gray-500 mt-1">Gestión de perfiles nutricionales deportivos de IMDEBRUZ</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="p-4 border-b border-gray-200">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class='bx bx-search text-gray-400'></i>
                    </div>
                    <input wire:model.live.debounce.300ms="search" type="text"
                        class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg bg-white placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm"
                        placeholder="Buscar por título, atleta o tipo de dieta...">
                </div>
            </div>
            {{-- Regla de Exclusividad: Solo Entrenadores pueden ver el botón de crear --}}
            @can('crear-nucleo-nutricional')
                <a href="{{ route('nucleo-nutricional.create') }}" wire:navigate
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors shadow-sm whitespace-nowrap">
                    <i class='bx bx-plus text-xl mr-2'></i> Nuevo Plan
                </a>
            @endcan
        </div>
    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider">
                        <th class="p-4 font-semibold">Plan</th>
                        <th class="p-4 font-semibold">Atleta</th>
                        <th class="p-4 font-semibold hidden md:table-cell">Tipo de Dieta</th>
                        <th class="p-4 font-semibold hidden lg:table-cell">Calorías</th>
                        <th class="p-4 font-semibold hidden lg:table-cell">Vigencia</th>
                        <th class="p-4 font-semibold text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($registros as $reg)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4">
                                <p class="font-semibold text-slate-800">{{ $reg->titulo_plan }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $reg->entrenador?->persona?->nombre }}
                                    {{ $reg->entrenador?->persona?->apellido }}</p>
                            </td>
                            <td class="p-4 text-gray-700">
                                {{ $reg->atleta?->persona?->nombre }} {{ $reg->atleta?->persona?->apellido }}
                            </td>
                            <td class="p-4 hidden md:table-cell">
                                @php
                                    $badge = match ($reg->tipo_dieta) {
                                        'Déficit Calórico' => 'bg-red-100 text-red-800 border border-red-200',
                                        'Superávit Calórico' => 'bg-green-100 text-green-800 border border-green-200',
                                        default => 'bg-blue-100 text-blue-800 border border-blue-200',
                                    };
                                @endphp
                                <span
                                    class="px-2 py-0.5 inline-flex items-center text-xs font-semibold rounded-full {{ $badge }}">
                                    {{ $reg->tipo_dieta }}
                                </span>
                            </td>
                            <td class="p-4 text-gray-600 hidden lg:table-cell">
                                <span class="font-medium">{{ number_format($reg->calorias_diarias) }}</span>
                                <span class="text-xs text-gray-400"> kcal/día</span>
                            </td>
                            <td class="p-4 text-gray-500 text-sm hidden lg:table-cell">
                                {{ $reg->fecha_inicio->format('d/m/Y') }} → {{ $reg->fecha_fin->format('d/m/Y') }}
                            </td>
                            <td class="p-4">
                                <div class="flex items-center justify-center space-x-3">
                                    <a href="{{ route('nucleo-nutricional.show', $reg->id) }}" wire:navigate
                                        class="text-slate-500 hover:text-slate-800 transition-colors p-1" title="Ver">
                                        <i class='bx bx-show text-xl'></i>
                                    </a>
                                    <a href="{{ route('nucleo-nutricional.edit', $reg->id) }}" wire:navigate
                                        class="text-emerald-500 hover:text-emerald-700 transition-colors p-1"
                                        title="Editar">
                                        <i class='bx bx-edit text-xl'></i>
                                    </a>
                                    {{-- Regla de Auditoría: Solo Trabajadores y Admins pueden eliminar --}}
                                    @can('eliminar-nucleo-nutricional')
                                        <button wire:click="confirmarEliminacion({{ $reg->id }})"
                                            class="text-red-400 hover:text-red-600 transition-colors p-1" title="Eliminar">
                                            <i class='bx bx-trash text-xl'></i>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class='bx bx-food-menu text-5xl mb-3 text-emerald-200'></i>
                                    <p class="text-lg font-medium text-gray-700">No hay perfiles nutricionales registrados
                                    </p>
                                    <p class="text-sm mt-1">Haz clic en "Nuevo Plan" para comenzar.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($registros->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50">{{ $registros->links() }}</div>
        @endif
    </div>

    {{-- MODAL VER --}}
    @if($modalVer && $registroVer)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" wire:click="$set('modalVer',false)"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg">
                <div class="flex items-center justify-between p-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-slate-900">Detalle del Plan Nutricional</h3>
                    <button wire:click="$set('modalVer',false)" class="text-gray-400 hover:text-gray-600"><i
                            class='bx bx-x text-2xl'></i></button>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Título del Plan</p>
                            <p class="mt-1 font-semibold text-slate-900">{{ $registroVer['titulo_plan'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Atleta</p>
                            <p class="mt-1 text-slate-700">{{ $registroVer['atleta'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Entrenador</p>
                            <p class="mt-1 text-slate-700">{{ $registroVer['entrenador'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tipo de Dieta</p>
                            <p class="mt-1 text-slate-700">{{ $registroVer['tipo_dieta'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Calorías Diarias</p>
                            <p class="mt-1 text-slate-700 font-semibold">
                                {{ number_format($registroVer['calorias_diarias']) }} kcal</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Fecha Inicio</p>
                            <p class="mt-1 text-slate-700">{{ $registroVer['fecha_inicio'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Fecha Fin</p>
                            <p class="mt-1 text-slate-700">{{ $registroVer['fecha_fin'] }}</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Observaciones</p>
                            <p class="mt-1 text-slate-700 text-sm">{{ $registroVer['observaciones'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-100 flex justify-end">
                    <button wire:click="$set('modalVer',false)"
                        class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL ELIMINAR --}}
    <div x-data="{ open: @entangle('modalEliminar') }" x-show="open" class="relative z-50" style="display:none;">
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                    class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-error text-2xl text-red-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold text-gray-900">Eliminar Plan Nutricional</h3>
                                <p class="text-sm text-gray-500 mt-2">
                                    ¿Estás seguro de eliminar <strong>{{ $tituloAEliminar }}</strong>?
                                    <br><span class="font-bold text-red-600">Esta acción no se puede deshacer.</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button wire:click="eliminar" type="button" wire:loading.attr="disabled"
                            class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors">
                            <span wire:loading.remove wire:target="eliminar">Sí, eliminar</span>
                            <span wire:loading wire:target="eliminar"><i
                                    class='bx bx-loader-alt animate-spin mr-2'></i>Eliminando...</span>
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
    <div x-data="{ show: $wire.entangle('modalNuevoAtleta') }" x-show="show" x-cloak
        class="fixed inset-0 z-[60] flex items-center justify-center p-4" style="display:none;">

        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="show = false"></div>

        <div x-show="show" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 space-y-4">

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Registrar Atleta Rápido</h3>
                    <p class="text-xs text-slate-400">Se creará y seleccionará automáticamente.</p>
                </div>
                <button type="button" @click="show = false" class="text-gray-400 hover:text-gray-600">
                    <i class='bx bx-x text-2xl'></i>
                </button>
            </div>

            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Nombre <span
                            class="text-red-500">*</span></label>
                    <input type="text" wire:model="nuevo_atleta_nombre" placeholder="Ej: Carlos"
                        class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
                    @error('nuevo_atleta_nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Apellido <span
                            class="text-red-500">*</span></label>
                    <input type="text" wire:model="nuevo_atleta_apellido" placeholder="Ej: González"
                        class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
                    @error('nuevo_atleta_apellido') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Cédula <span
                            class="text-red-500">*</span></label>
                    <input type="text" wire:model="nuevo_atleta_cedula" inputmode="numeric" pattern="[0-9]*"
                        maxlength="10" placeholder="Ej: 12345678"
                        class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
                    <p class="text-xs text-gray-400 mt-0.5">Solo números, entre 6 y 10 dígitos.</p>
                    @error('nuevo_atleta_cedula') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" @click="show = false"
                    class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Cancelar
                </button>
                <button type="button" wire:click="guardarNuevoAtleta" wire:loading.attr="disabled"
                    class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-sm font-medium text-white transition-colors">
                    <span wire:loading.remove wire:target="guardarNuevoAtleta"><i class='bx bx-user-plus mr-1'></i>
                        Crear y Seleccionar</span>
                    <span wire:loading wire:target="guardarNuevoAtleta"><i
                            class='bx bx-loader-alt animate-spin mr-1'></i> Guardando...</span>
                </button>
            </div>
        </div>
    </div>
</div>