<div class="max-w-5xl mx-auto">

    {{-- HEADER --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Registrar Nuevo Plan Físico</h2>
            <p class="text-sm text-gray-500 mt-1">Complete los campos para crear el programa de entrenamiento.</p>
        </div>
        <a href="{{ route('planes-fisicos.index') }}" wire:navigate
            class="text-slate-600 hover:text-slate-900 transition flex items-center justify-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm font-medium">
            <i class='bx bx-arrow-back mr-2 text-lg'></i> Volver al panel
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <form wire:submit="guardar" class="space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- ── Asistente de Autocompletado: Reutilizar Plan Base ── --}}
                <div class="col-span-1 md:col-span-2 bg-indigo-50/50 border border-indigo-100 p-4 rounded-xl">
                    <label class="block text-sm font-bold text-indigo-900 flex items-center gap-1.5">
                        <i class='bx bx-copy-alt text-indigo-500'></i> Reutilizar Plan Base
                    </label>
                    <p class="text-xs text-indigo-700/80 mt-0.5 mb-2">
                        Selecciona un modelo genérico para autocompletar el nombre y las observaciones del plan. Podrás
                        editarlos libremente.
                    </p>
                    <select wire:change="reutilizarPlan($event.target.value)"
                        class="block w-full rounded-lg border-indigo-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-white text-indigo-900 font-medium cursor-pointer transition py-2.5">
                        <option value="">-- Seleccione un plan genérico para precargar datos --</option>
                        @foreach(\App\Livewire\PlanFisico\Create::$planesGenericos as $id => $plan)
                            <option value="{{ $id }}">{{ $plan['titulo_plan'] }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- ── Nombre del Plan ── --}}
                <div class="col-span-1 md:col-span-2">
                    <label for="nombre_plan" class="block text-sm font-bold text-slate-700 mb-2">
                        Nombre del Plan <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class='bx bx-dumbbell text-gray-400 text-lg'></i>
                        </div>
                        <input wire:model.live.debounce.500ms="nombre_plan" id="nombre_plan" type="text"
                            placeholder="Ej: Plan de fuerza explosiva 2026"
                            class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-colors">
                    </div>
                    @error('nombre_plan')
                        <p class="text-red-500 text-xs mt-1.5 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- ── Entrenador Responsable ── --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Entrenador Responsable <span class="text-red-500">*</span>
                    </label>
                    <x-select-search
                        wire:model="entrenador_id"
                        :options="$entrenadores->map(fn($e) => ['id' => $e->id, 'nombre' => $e->persona?->nombre . ' ' . $e->persona?->apellido])->prepend(['id' => '', 'nombre' => '-- Seleccione un entrenador --'])"
                        placeholder="-- Seleccione un entrenador --"
                        searchPlaceholder="Filtrar entrenador..."
                        color="teal"
                        wire:key="select-entrenador-create-{{ count($entrenadores) }}"
                    />
                    @error('entrenador_id')
                        <p class="text-red-500 text-xs mt-1.5 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- ── Atleta Asignado ── --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Atleta Asignado <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-3 items-start">
                        <div class="flex-1">
                            <x-select-search
                                wire:model="atleta_id"
                                :options="$atletas->map(fn($a) => ['id' => $a->id, 'nombre' => $a->persona?->nombre . ' ' . $a->persona?->apellido . ($a->persona?->cedula ? ' · ' . $a->persona->cedula : '')])->prepend(['id' => '', 'nombre' => '-- Seleccione un atleta --'])"
                                placeholder="-- Seleccione un atleta --"
                                searchPlaceholder="Filtrar atleta..."
                                color="teal"
                                wire:key="select-atleta-create-{{ count($atletas) }}"
                            />
                        </div>
                        <button type="button" wire:click="abrirModalNuevoAtleta"
                            title="Registrar un nuevo atleta sin salir de esta página"
                            class="px-4 py-2 rounded-lg border border-gray-300 bg-white text-slate-600 hover:text-teal-600 hover:border-teal-400 hover:bg-teal-50 transition-all shadow-sm flex items-center justify-center gap-2 text-sm font-bold h-[42px] shrink-0">
                            <i class='bx bx-user-plus text-xl'></i> Nuevo
                        </button>
                    </div>
                    @error('atleta_id')
                        <p class="text-red-500 text-xs mt-1.5 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- ── Pruebas Físicas ── --}}
                <div class="col-span-1 md:col-span-2 border-t border-gray-100 pt-6 mt-2">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 mb-4">
                        <i class='bx bx-medal text-teal-500'></i> Pruebas a Evaluar
                    </h3>
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs text-gray-500">Define las pruebas que se evaluarán en este plan.</p>
                        <button type="button" wire:click="addPrueba" class="text-xs bg-teal-100 text-teal-700 px-3 py-1.5 rounded-full hover:bg-teal-200 font-bold transition flex items-center gap-1">
                            <i class='bx bx-plus'></i> Añadir Prueba
                        </button>
                    </div>

                    @if(count($pruebas) === 0)
                        <div class="text-center p-6 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                            <i class='bx bx-dumbbell text-3xl text-gray-300 mb-2 block'></i>
                            <p class="text-sm text-gray-500">No hay pruebas agregadas. Haz clic en "Añadir Prueba".</p>
                        </div>
                    @endif

                    @error('pruebas') <p class="text-red-500 text-xs mt-1.5 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p> @enderror

                    <div class="space-y-3">
                        @foreach($pruebas as $index => $prueba)
                            <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-xl border border-gray-200">
                                <div class="flex-1">
                                    <input type="text" wire:model="pruebas.{{ $index }}.nombre_prueba"
                                        placeholder="Nombre de la prueba (Ej: Flexiones, Test de Cooper)"
                                        class="block w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm py-2.5 shadow-sm">
                                    @error('pruebas.'.$index.'.nombre_prueba') <p class="text-red-500 text-xs mt-1 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p> @enderror
                                </div>
                                <div class="w-1/3">
                                    <input type="text" wire:model="pruebas.{{ $index }}.unidad_medida"
                                        placeholder="Unidad (Ej: reps, seg, km)"
                                        class="block w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm py-2.5 shadow-sm">
                                    @error('pruebas.'.$index.'.unidad_medida') <p class="text-red-500 text-xs mt-1 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p> @enderror
                                </div>
                                <button type="button" wire:click="removePrueba({{ $index }})" class="text-red-400 hover:text-red-600 hover:bg-red-50 p-2 rounded-lg transition" title="Eliminar prueba">
                                    <i class='bx bx-trash text-lg'></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- ── SEPARADOR: Detalles del Plan ── --}}
                <div class="col-span-1 md:col-span-2 border-t border-gray-100 pt-6 mt-2">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <i class='bx bx-detail text-teal-500'></i> Detalles del Plan
                    </h3>
                </div>

                {{-- ── Descripción ── --}}
                <div>
                    <label for="descripcion" class="block text-sm font-bold text-slate-700 mb-2">Descripción</label>
                    <textarea wire:model="descripcion" id="descripcion" rows="4"
                        placeholder="Descripción general del programa de entrenamiento..."
                        class="block w-full rounded-lg border-gray-300 py-3 focus:border-teal-500 focus:ring-teal-500 sm:text-sm shadow-sm"></textarea>
                    @error('descripcion') <p class="text-red-500 text-xs mt-1.5 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p> @enderror
                </div>

                {{-- ── Objetivos ── --}}
                <div>
                    <label for="objetivos" class="block text-sm font-bold text-slate-700 mb-2">Objetivos</label>
                    <textarea wire:model="objetivos" id="objetivos" rows="4"
                        placeholder="Metas y objetivos a alcanzar con este plan..."
                        class="block w-full rounded-lg border-gray-300 py-3 focus:border-teal-500 focus:ring-teal-500 sm:text-sm shadow-sm"></textarea>
                    @error('objetivos') <p class="text-red-500 text-xs mt-1.5 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p> @enderror
                </div>

                {{-- ── SEPARADOR: Temporalidad ── --}}
                <div class="col-span-1 md:col-span-2 border-t border-gray-100 pt-6 mt-2">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <i class='bx bx-calendar text-teal-500'></i> Temporalidad y Estado
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">La fecha de finalización debe ser posterior a la de inicio.</p>
                </div>

                {{-- ── Fecha Inicio ── --}}
                <div>
                    <label for="fecha_inicio" class="block text-sm font-bold text-slate-700 mb-2">
                        Fecha de Inicio <span class="text-red-500">*</span>
                    </label>

                    <x-date-picker-wheel
                        wireModel="fecha_inicio"
                        name="fecha_inicio"
                        yearStart="2020"
                        yearEnd="2130"
                    />

                    @error('fecha_inicio')
                        <p class="text-red-500 text-xs mt-1.5 font-medium">
                            <i class='bx bx-error-circle'></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- ── Fecha Fin ── --}}
                <div>
                    <label for="fecha_fin" class="block text-sm font-bold text-slate-700 mb-2">
                        Fecha de Finalización <span class="text-red-500">*</span>
                    </label>

                    <x-date-picker-wheel
                        wireModel="fecha_fin"
                        name="fecha_fin"
                        yearStart="2020"
                        yearEnd="2130"
                    />

                    @error('fecha_fin')
                        <p class="text-red-500 text-xs mt-1.5 font-medium">
                            <i class='bx bx-error-circle'></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- ── Estado ── --}}
                <div>
                    <label for="estado" class="block text-sm font-bold text-slate-700 mb-2">
                        Estado <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="estado" id="estado"
                        class="block w-full rounded-lg border-gray-300 py-2.5 focus:border-teal-500 focus:ring-teal-500 sm:text-sm bg-white cursor-pointer shadow-sm">
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                        <option value="completado">Completado</option>
                    </select>
                    @error('estado') <p class="text-red-500 text-xs mt-1.5 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p> @enderror
                </div>

                {{-- ── Observaciones ── --}}
                <div>
                    <label for="observaciones" class="block text-sm font-bold text-slate-700 mb-2">Observaciones</label>
                    <textarea wire:model="observaciones" id="observaciones" rows="3"
                        placeholder="Notas adicionales sobre el plan..."
                        class="block w-full rounded-lg border-gray-300 py-3 focus:border-teal-500 focus:ring-teal-500 sm:text-sm shadow-sm"></textarea>
                    @error('observaciones') <p class="text-red-500 text-xs mt-1.5 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p> @enderror
                </div>

            </div>

            {{-- ── Botón Submit ── --}}
            <div class="flex justify-end pt-6 border-t border-gray-100">
                <button type="submit" wire:loading.attr="disabled"
                    class="bg-teal-600 hover:bg-teal-700 text-white px-8 py-3 rounded-lg font-bold transition-colors flex items-center shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 w-full sm:w-auto justify-center">
                    <span wire:loading.remove wire:target="guardar" class="flex items-center">
                        <i class='bx bx-save mr-2 text-xl'></i> Registrar Plan Físico
                    </span>
                    <span wire:loading wire:target="guardar" class="flex items-center">
                        <i class='bx bx-loader-alt animate-spin mr-2 text-xl'></i> Guardando...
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
        class="fixed inset-0 z-[60] flex items-center justify-center p-4" style="display:none;"
        aria-labelledby="modal-title" role="dialog" aria-modal="true">

        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity"
             @click="show = false"
             x-show="show"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        </div>

        {{-- Contenedor del Modal --}}
        <div x-show="show"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md border border-gray-100 overflow-hidden">

            {{-- Cabecera --}}
            <div class="bg-slate-50 px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2" id="modal-title">
                        <i class='bx bx-user-plus text-teal-600 text-xl'></i> Atleta Exprés
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">Se creará y seleccionará automáticamente en el formulario.</p>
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

</div>