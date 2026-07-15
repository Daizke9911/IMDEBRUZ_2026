<div class="max-w-4xl mx-auto">

    {{-- HEADER --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Registrar Nuevo Plan Físico</h2>
            <p class="text-sm text-gray-500 mt-1">Complete los campos para crear el programa de entrenamiento.</p>
        </div>
        <a href="{{ route('planes-fisicos.index') }}" wire:navigate
            class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
            <i class='bx bx-arrow-back mr-1'></i> Volver
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form wire:submit="guardar" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- ── Asistente de Autocompletado: Reutilizar Plan Base ── --}}
                <div class="col-span-1 md:col-span-2 bg-indigo-50/50 border border-indigo-100 p-4 rounded-xl">
                    <label class="block text-sm font-semibold text-indigo-900 flex items-center gap-1.5">

                        Reutilizar Plan Base
                    </label>
                    <p class="text-xs text-indigo-700/80 mt-0.5 mb-2">
                        Selecciona un modelo genérico para autocompletar el nombre y las observaciones del plan. Podrás
                        editarlos libremente.
                    </p>
                    <select wire:change="reutilizarPlan($event.target.value)"
                        class="block w-full rounded-md border-indigo-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-white text-indigo-900 font-medium cursor-pointer transition">
                        <option value="">-- Seleccione un plan genérico para precargar datos --</option>
                        @foreach(\App\Livewire\PlanFisico\Create::$planesGenericos as $id => $plan)
                            <option value="{{ $id }}">{{ $plan['titulo_plan'] }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- ── Nombre del Plan ── --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">
                        Nombre del Plan <span class="text-red-500">*</span>
                    </label>
                    <input wire:model.live.debounce.500ms="nombre_plan" type="text"
                        placeholder="Ej: Plan de fuerza explosiva 2026"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @error('nombre_plan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ── Atleta + Botón rápido ── --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">
                        Atleta Asignado <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1 flex gap-2">
                        <select wire:model="atleta_id"
                            class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm bg-gray-50">
                            <option value="">-- Seleccione un atleta --</option>
                            @foreach($atletas as $a)
                                <option value="{{ $a->id }}">
                                    {{ $a->persona?->nombre }} {{ $a->persona?->apellido }}
                                    @if($a->persona?->cedula) · {{ $a->persona->cedula }} @endif
                                </option>
                            @endforeach
                        </select>
                        <button type="button" wire:click="abrirModalNuevoAtleta"
                            title="Registrar un nuevo atleta sin salir de esta página"
                            class="px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-500 hover:text-blue-600 hover:border-blue-400 transition-colors shadow-sm flex items-center gap-1 text-sm font-medium">
                            <i class='bx bx-user-plus text-lg'></i>
                            <span class="hidden sm:inline">Nuevo</span>
                        </button>
                    </div>
                    @error('atleta_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ── Entrenador ── --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">
                        Entrenador Responsable <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="entrenador_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm bg-gray-50">
                        <option value="">-- Seleccione un entrenador --</option>
                        @foreach($entrenadores as $e)
                            <option value="{{ $e->id }}">
                                {{ $e->persona?->nombre }} {{ $e->persona?->apellido }}
                            </option>
                        @endforeach
                    </select>
                    @error('entrenador_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ── Pruebas Físicas ── --}}
                <div class="col-span-1 md:col-span-2 border-t border-gray-200 pt-4">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-base font-bold text-slate-700">Pruebas a Evaluar</h3>
                        <button type="button" wire:click="addPrueba" class="text-xs bg-blue-100 text-blue-700 px-3 py-1 rounded-full hover:bg-blue-200 font-semibold transition">
                            <i class='bx bx-plus'></i> Añadir Prueba
                        </button>
                    </div>
                    
                    @if(count($pruebas) === 0)
                        <div class="text-center p-4 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                            <p class="text-sm text-gray-500">No hay pruebas agregadas. Haz clic en "Añadir Prueba".</p>
                        </div>
                    @endif

                    @error('pruebas') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                    <div class="space-y-3">
                        @foreach($pruebas as $index => $prueba)
                            <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-lg border border-gray-200">
                                <div class="flex-1">
                                    <input type="text" wire:model="pruebas.{{ $index }}.nombre_prueba" placeholder="Nombre de la prueba (Ej: Flexiones, Test de Cooper)" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                    @error('pruebas.'.$index.'.nombre_prueba') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="w-1/3">
                                    <input type="text" wire:model="pruebas.{{ $index }}.unidad_medida" placeholder="Unidad (Ej: reps, seg, km)" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                    @error('pruebas.'.$index.'.unidad_medida') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <button type="button" wire:click="removePrueba({{ $index }})" class="text-red-500 hover:bg-red-100 p-2 rounded-lg transition" title="Eliminar prueba">
                                    <i class='bx bx-trash text-lg'></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- ── Separador: Detalles del Plan ── --}}
                <div class="col-span-1 md:col-span-2 border-t border-gray-200 pt-4">
                    <h3 class="text-base font-bold text-slate-700">Detalles del Plan</h3>
                </div>

                {{-- ── Descripción ── --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700">Descripción</label>
                    <textarea wire:model="descripcion" rows="4"
                        placeholder="Descripción general del programa de entrenamiento..."
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"></textarea>
                    @error('descripcion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- ── Objetivos ── --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700">Objetivos</label>
                    <textarea wire:model="objetivos" rows="4"
                        placeholder="Metas y objetivos a alcanzar con este plan..."
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"></textarea>
                    @error('objetivos') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- ── Separador: Temporalidad ── --}}
                <div class="col-span-1 md:col-span-2 border-t border-gray-200 pt-4">
                    <h3 class="text-base font-bold text-slate-700">Temporalidad y Estado</h3>
                    <p class="text-xs text-gray-400 mt-0.5">La fecha de finalización debe ser posterior a la de inicio.
                    </p>
                </div>

                {{-- ── Fecha Inicio ── --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700">
                        Fecha de Inicio <span class="text-red-500">*</span>
                    </label>
                    <input wire:model.blur="fecha_inicio" type="date"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @error('fecha_inicio') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- ── Fecha Fin ── --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700">
                        Fecha de Finalización <span class="text-red-500">*</span>
                    </label>
                    <input wire:model.blur="fecha_fin" type="date"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @error('fecha_fin') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- ── Estado ── --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700">
                        Estado <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="estado"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm bg-gray-50">
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                        <option value="completado">Completado</option>
                    </select>
                    @error('estado') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- ── Observaciones ── --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700">Observaciones</label>
                    <textarea wire:model="observaciones" rows="2" placeholder="Notas adicionales sobre el plan..."
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"></textarea>
                    @error('observaciones') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

            </div>

            {{-- ── Botón Submit ── --}}
            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" wire:loading.attr="disabled"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition flex items-center shadow-sm">
                    <span wire:loading.remove wire:target="guardar">
                        <i class='bx bx-save mr-2'></i> Registrar Plan Físico
                    </span>
                    <span wire:loading wire:target="guardar">
                        <i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...
                    </span>
                </button>
            </div>
        </form>
    </div>

    {{-- ═══════════════════════════════════════════════════
    MODAL: Atleta Rápido
    Alpine.js (x-show + entangle) controla la visibilidad.
    El modal SIEMPRE existe en el DOM, nunca se destruye.
    ═══════════════════════════════════════════════════ --}}
    <div x-data="{ show: $wire.entangle('modalNuevoAtleta') }" x-show="show" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none;">

        {{-- Backdrop: cierra con Alpine, sin request --}}
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="show = false"></div>

        {{-- Card del modal con transición --}}
        <div x-show="show" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 space-y-4">

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Registrar Atleta Rápido</h3>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Se creará y seleccionará automáticamente en el formulario.
                    </p>
                </div>
                <button type="button" @click="show = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class='bx bx-x text-2xl'></i>
                </button>
            </div>

            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700">
                        Nombre <span class="text-red-500">*</span>
                    </label>
                    <input type="text" wire:model="nuevo_atleta_nombre" placeholder="Ej: Carlos"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @error('nuevo_atleta_nombre')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">
                        Apellido <span class="text-red-500">*</span>
                    </label>
                    <input type="text" wire:model="nuevo_atleta_apellido" placeholder="Ej: González"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @error('nuevo_atleta_apellido')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">
                        Cédula <span class="text-red-500">*</span>
                    </label>
                    <input type="text" wire:model="nuevo_atleta_cedula" inputmode="numeric" pattern="[0-9]*"
                        maxlength="10" placeholder="Ej: 12345678"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <p class="text-xs text-gray-400 mt-0.5">Solo números, entre 6 y 10 dígitos.</p>
                    @error('nuevo_atleta_cedula')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" @click="show = false"
                    class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Cancelar
                </button>
                <button type="button" wire:click="guardarNuevoAtleta" wire:loading.attr="disabled"
                    class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-sm font-medium text-white shadow-sm transition-colors">
                    <span wire:loading.remove wire:target="guardarNuevoAtleta">
                        <i class='bx bx-user-plus mr-1'></i> Crear y Seleccionar
                    </span>
                    <span wire:loading wire:target="guardarNuevoAtleta">
                        <i class='bx bx-loader-alt animate-spin mr-1'></i> Guardando...
                    </span>
                </button>
            </div>
        </div>
    </div>

</div>