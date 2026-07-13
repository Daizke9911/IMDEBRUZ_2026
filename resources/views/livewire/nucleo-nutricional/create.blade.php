<div class="max-w-4xl mx-auto">

    {{-- ENCABEZADO Y BOTÓN DE REGRESO --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Registrar Plan Nutricional</h2>
            <p class="text-sm text-gray-500 mt-1">Configure los parámetros energéticos y asigne el plan al atleta.</p>
        </div>
        <a href="{{ route('nucleo-nutricional.index') }}" wire:navigate
            class="text-slate-600 hover:text-slate-900 transition flex items-center justify-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm font-medium">
            <i class='bx bx-arrow-back mr-2 text-lg'></i> Volver al panel
        </a>
    </div>

    {{-- CONTENEDOR DEL FORMULARIO --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <form wire:submit="guardar" class="space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- ── Título del Plan ── --}}
                <div class="col-span-1 md:col-span-2">
                    <label for="titulo_plan" class="block text-sm font-bold text-slate-700 mb-2">
                        Título del Plan <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class='bx bx-text text-gray-400 text-lg'></i>
                        </div>
                        <input wire:model.live.debounce.500ms="titulo_plan" id="titulo_plan" type="text"
                            placeholder="Ej: Plan de Definición Muscular Pre-Competencia"
                            class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-colors">
                    </div>
                    @error('titulo_plan')
                        <p class="text-red-500 text-xs mt-1.5 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- ── Entrenador Responsable (Selector Híbrido) ── --}}
                <div class="col-span-1 md:col-span-2">
                    <label for="entrenador_id" class="block text-sm font-bold text-slate-700 mb-2">
                        Entrenador Responsable <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-3 items-end">
                        
                        <div class="flex-1 border border-gray-300 rounded-lg bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden transition-all">
                            {{-- Buscador Interno --}}
                            <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                <i class='bx bx-search text-gray-400 text-lg'></i>
                                <input wire:model.live.debounce.300ms="searchEntrenador" type="text" 
                                    class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2 placeholder:text-gray-400" 
                                    placeholder="Filtrar entrenador..." />
                            </div>
                            
                            {{-- Select Nativo --}}
                            <select wire:model="entrenador_id" id="entrenador_id" 
                                class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5 font-semibold tracking-wide text-slate-700 cursor-pointer hover:bg-gray-50 transition-colors">
                                <option value="">-- Seleccione el entrenador a cargo --</option>
                                @foreach($this->entrenadores as $e)
                                    <option value="{{ $e->id }}" wire:key="create-ent-{{ $e->id }}">
                                        {{ $e->persona->nombre }} {{ $e->persona->apellido }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Botón Nuevo Entrenador (Llama a componente externo) --}}
                        <button type="button" wire:click="$dispatch('abrir-modal-entrenador')"
                            title="Registrar un nuevo entrenador"
                            class="px-4 py-2 mb-0.5 rounded-lg border border-gray-300 bg-white text-slate-600 hover:text-teal-600 hover:border-teal-400 hover:bg-teal-50 transition-all shadow-sm flex items-center justify-center gap-2 text-sm font-bold focus:outline-none shrink-0 h-[44px]">
                            <i class='bx bx-user-plus text-xl'></i>
                            <span class="hidden sm:inline">Nuevo</span>
                        </button>
                    </div>
                    @error('entrenador_id')
                        <p class="text-red-500 text-xs mt-1.5 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- ── Atleta Asignado (Selector Híbrido) ── --}}
                <div class="col-span-1 md:col-span-2">
                    <label for="atleta_id" class="block text-sm font-bold text-slate-700 mb-2">
                        Atleta Asignado <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-3 items-end">
                        
                        <div class="flex-1 border border-gray-300 rounded-lg bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden transition-all">
                            {{-- Buscador Interno --}}
                            <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                <i class='bx bx-search text-gray-400 text-lg'></i>
                                <input wire:model.live.debounce.300ms="searchAtleta" type="text" 
                                    class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2 placeholder:text-gray-400" 
                                    placeholder="Filtrar atleta..." />
                            </div>
                            
                            {{-- Select Nativo --}}
                            <select wire:model="atleta_id" id="atleta_id" 
                                class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5 font-semibold tracking-wide text-slate-700 cursor-pointer hover:bg-gray-50 transition-colors">
                                <option value="">-- Seleccione un atleta --</option>
                                @foreach($this->atletas as $a)
                                    <option value="{{ $a->id }}" wire:key="create-atl-{{ $a->id }}">
                                        {{ $a->persona->nombre }} {{ $a->persona->apellido }}
                                        @if($a->persona->cedula) (V-{{ $a->persona->cedula }}) @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Botón Nuevo Atleta (Usa la función local existente) --}}
                        <button type="button" wire:click="$dispatch('abrir-modal-atleta')"
                            title="Registrar un nuevo atleta rápidamente"
                            class="px-4 py-2 mb-0.5 rounded-lg border border-gray-300 bg-white text-slate-600 hover:text-teal-600 hover:border-teal-400 hover:bg-teal-50 transition-all shadow-sm flex items-center justify-center gap-2 text-sm font-bold focus:outline-none shrink-0 h-[44px]">
                            <i class='bx bx-user-plus text-xl'></i>
                            <span class="hidden sm:inline">Nuevo</span>
                        </button>
                    </div>
                    @error('atleta_id')
                        <p class="text-red-500 text-xs mt-1.5 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- ── SEPARADOR: DETALLES NUTRICIONALES ── --}}
                <div class="col-span-1 md:col-span-2 border-t border-gray-100 pt-6 mt-2">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <i class='bx bx-bowl-hot text-teal-500'></i> Detalles Nutricionales
                    </h3>
                </div>

                {{-- ── Tipo de Dieta ── --}}
                <div>
                    <label for="tipo_dieta" class="block text-sm font-bold text-slate-700 mb-2">
                        Objetivo de la Dieta <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="tipo_dieta" id="tipo_dieta"
                        class="block w-full rounded-lg border-gray-300 py-2.5 focus:border-teal-500 focus:ring-teal-500 sm:text-sm bg-white cursor-pointer shadow-sm">
                        <option value="Déficit Calórico">Déficit Calórico (Pérdida de peso)</option>
                        <option value="Mantenimiento">Mantenimiento (Sostener peso actual)</option>
                        <option value="Superávit Calórico">Superávit Calórico (Ganancia muscular)</option>
                    </select>
                    @error('tipo_dieta') 
                        <p class="text-red-500 text-xs mt-1.5 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p> 
                    @enderror
                </div>

                {{-- ── Calorías Diarias ── --}}
                <div>
                    <label for="calorias_diarias" class="block text-sm font-bold text-slate-700 mb-2">
                        Calorías Diarias (kcal) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input wire:model.blur="calorias_diarias" id="calorias_diarias" type="number" min="1001" step="1" placeholder="Ej: 2500"
                            class="block w-full pr-12 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm shadow-sm">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <span class="text-gray-400 font-medium sm:text-sm">kcal</span>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1.5"><i class='bx bx-info-circle'></i> El sistema calculará los macronutrientes automáticamente.</p>
                    @error('calorias_diarias') 
                        <p class="text-red-500 text-xs mt-1.5 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p> 
                    @enderror
                </div>

                {{-- ── SEPARADOR: TEMPORALIDAD ── --}}
                <div class="col-span-1 md:col-span-2 border-t border-gray-100 pt-6 mt-2">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <i class='bx bx-calendar text-teal-500'></i> Temporalidad
                    </h3>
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

                {{-- ── Observaciones ── --}}
                <div class="col-span-1 md:col-span-2">
                    <label for="observaciones" class="block text-sm font-bold text-slate-700 mb-2">
                        Observaciones Médicas / Notas
                    </label>
                    <textarea wire:model="observaciones" id="observaciones" rows="3"
                        placeholder="Escriba aquí alergias, preferencias o detalles específicos del plan nutricional..."
                        class="block w-full rounded-lg border-gray-300 py-3 focus:border-teal-500 focus:ring-teal-500 sm:text-sm shadow-sm"></textarea>
                    @error('observaciones') 
                        <p class="text-red-500 text-xs mt-1.5 font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</p> 
                    @enderror
                </div>

            </div>

            {{-- ── BOTÓN SUBMIT ── --}}
            <div class="flex justify-end pt-6 border-t border-gray-100">
                <button type="submit" wire:loading.attr="disabled"
                    class="bg-teal-600 hover:bg-teal-700 text-white px-8 py-3 rounded-lg font-bold transition-colors flex items-center shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 w-full sm:w-auto justify-center">
                    <span wire:loading.remove wire:target="guardar" class="flex items-center">
                        <i class='bx bx-save mr-2 text-xl'></i> Guardar Plan Nutricional
                    </span>
                    <span wire:loading wire:target="guardar" class="flex items-center">
                        <i class='bx bx-loader-alt animate-spin mr-2 text-xl'></i> Procesando y Calculando...
                    </span>
                </button>
            </div>
        </form>
    </div>

    {{-- MODAL: Registro Rápido de Atleta (Alpine.js) --}}
    <div x-data="{ show: @entangle('modalNuevoAtleta') }" x-show="show" x-cloak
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
            
            {{-- Cabecera del Modal --}}
            <div class="bg-slate-50 px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2" id="modal-title">
                        <i class='bx bx-user-plus text-teal-600 text-xl'></i> Atleta Exprés
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">Se creará y asignará de forma automática.</p>
                </div>
                <button type="button" @click="show = false" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                    <i class='bx bx-x text-3xl'></i>
                </button>
            </div>

            {{-- Cuerpo del Modal --}}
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

            {{-- Pie del Modal --}}
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end gap-3">
                <button type="button" @click="show = false"
                    class="px-5 py-2.5 rounded-lg border border-gray-300 bg-white text-sm font-bold text-slate-700 hover:bg-gray-50 transition-colors shadow-sm focus:outline-none">
                    Cancelar
                </button>
                <button type="button" wire:click="guardarNuevoAtleta" wire:loading.attr="disabled"
                    class="px-5 py-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-sm font-bold text-white shadow-sm transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500">
                    <span wire:loading.remove wire:target="guardarNuevoAtleta" class="flex items-center">
                        <i class='bx bx-check mr-2 text-lg'></i> Crear y Asignar
                    </span>
                    <span wire:loading wire:target="guardarNuevoAtleta" class="flex items-center">
                        <i class='bx bx-loader-alt animate-spin mr-2 text-lg'></i> Guardando...
                    </span>
                </button>
            </div>
        </div>
    </div>

    <livewire:components.modals.create-entrenadores />
    <livewire:components.modals.create-atletas />
</div>