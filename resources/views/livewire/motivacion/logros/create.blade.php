<div class="max-w-4xl mx-auto">
    
    <!-- HEADER -->
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Registro de Logro Deportivo</h2>
                <p class="text-sm text-gray-500 mt-1">Vincula el éxito del atleta y sus entrenadores paso a paso.</p>
            </div>
        </div>
        <button wire:click="verificarSalida" class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
            <i class='bx bx-arrow-back mr-2 text-lg'></i>
            Volver
        </button>
    </div>

    <!-- STEPPER DE PROGRESO -->
    @if($mostrarFormulario)
        <div class="mb-12 relative bg-white rounded-xl w-full">
            <div class="max-w-sm mx-auto">
                <div class="absolute left-0 top-5 w-full h-1 bg-gray-200 z-0 rounded"></div>
                <div class="absolute left-0 top-5 h-1 bg-teal-500 z-0 transition-all duration-500 rounded" style="width: {{ ($currentStep === 1) ? '0%' : '100%' }}"></div>
                
                <div class="flex justify-between relative z-10">
                    @foreach(['Protagonistas y Contexto', 'Detalles del Éxito'] as $index => $label)
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300 {{ $currentStep > ($index + 1) ? 'bg-teal-600 text-white' : ($currentStep == ($index + 1) ? 'bg-teal-500 text-white ring-4 ring-teal-100' : 'bg-gray-200 text-gray-500') }}">
                                @if($currentStep > ($index + 1))
                                    <i class='bx bx-check text-xl'></i>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </div>
                            <span class="text-xs font-bold mt-2 uppercase tracking-wider absolute top-12 whitespace-nowrap {{ $currentStep == ($index + 1) ? 'text-teal-700' : 'text-gray-500' }}">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <form wire:submit.prevent="guardar" class="space-y-6">
        
        @if($mostrarFormulario)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" x-data x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="p-6 sm:p-8">
                    
                    {{-- PASO 1: PROTAGONISTAS Y CONTEXTO --}}
                    @if($currentStep == 1)
                        <div x-data x-transition.opacity>
                            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class='bx bx-user-pin mr-2 text-teal-600'></i>1. Protagonistas y Contexto</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                
                                <!-- ATLETA (Buscador y Select) -->
                                <div class="col-span-1 md:col-span-2">
                                    <div class="flex justify-between items-center mb-1">
                                        <x-input-label value="Atleta Protagonista *" class="mb-0" />
                                        <!-- Botón para modal de creación rápida -->
                                        <button type="button" wire:click="$dispatch('abrir-modal-atleta')" class="text-[11px] bg-teal-50 text-teal-700 hover:bg-teal-100 px-2 py-0.5 rounded border border-teal-200 font-bold transition flex items-center">
                                            <i class='bx bx-plus mr-1'></i> Nuevo Atleta
                                        </button>
                                    </div>
                                    <div class="border border-gray-300 rounded-md bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden">
                                        <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                            <i class='bx bx-search text-gray-400 text-lg'></i>
                                            <input wire:model.live.debounce.300ms="searchAtleta" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Buscar atleta por nombre o cédula..." />
                                        </div>
                                        <select wire:model.live="atleta_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5">
                                            <option value="">Seleccione un atleta...</option>
                                            @foreach($this->atletasFiltrados as $atleta) 
                                                <option value="{{ $atleta->id }}">{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }} (V-{{ $atleta->persona->cedula }})</option> 
                                            @endforeach
                                        </select>
                                    </div>
                                    <x-input-error :messages="$errors->get('atleta_id')" class="mt-2" />
                                </div>

                                <!-- ENTRENADOR (Dependiente del Atleta) -->
                                <div class="col-span-1 md:col-span-2 relative">
                                    <div class="flex justify-between items-center mb-1">
                                        <x-input-label value="Entrenador a Cargo *" class="mb-0" />
                                        <span class="text-[10px] text-gray-500"><i class='bx bx-info-circle'></i> Mostrando entrenadores de este atleta</span>
                                    </div>
                                    <div class="border border-gray-300 rounded-md bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden {{ empty($atleta_id) ? 'opacity-60 cursor-not-allowed bg-gray-100' : '' }}">
                                        <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                            <i class='bx bx-search text-gray-400 text-lg'></i>
                                            <input wire:model.live.debounce.300ms="searchEntrenador" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Filtrar entrenadores..." @disabled(empty($atleta_id)) />
                                        </div>
                                        <select wire:model="entrenador_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5" @disabled(empty($atleta_id))>
                                            <option value="">{{ empty($atleta_id) ? 'Seleccione un atleta primero...' : 'Seleccione el entrenador...' }}</option>
                                            @foreach($this->entrenadoresFiltrados as $entrenador) 
                                                <option value="{{ $entrenador->id }}">{{ $entrenador->persona->nombre }} {{ $entrenador->persona->apellido }}</option> 
                                            @endforeach
                                        </select>
                                    </div>
                                    <div wire:loading wire:target="atleta_id" class="absolute right-4 top-10 text-teal-600"><i class='bx bx-loader-alt animate-spin text-xl'></i></div>
                                    <x-input-error :messages="$errors->get('entrenador_id')" class="mt-2" />
                                </div>

                                <!-- AGENDA ANUAL (Opcional) -->
                                <div class="col-span-1 pt-4 border-t border-gray-100 mt-2">
                                    <x-input-label value="Agenda Anual (Opcional)" class="mb-1" />
                                    <div class="border border-gray-300 rounded-md bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden">
                                        <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                            <i class='bx bx-search text-gray-400 text-lg'></i>
                                            <input wire:model.live.debounce.300ms="searchAgenda" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Filtrar por año..." />
                                        </div>
                                        <select wire:model.live="agenda_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5">
                                            <option value="">No vincular a agenda...</option>
                                            @foreach($this->agendasFiltradas as $agenda) 
                                                <option value="{{ $agenda->id }}">Agenda Año {{ $agenda->anio }}</option> 
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- ACTIVIDAD (Dependiente de Agenda) -->
                                <div class="col-span-1 pt-4 border-t border-gray-100 mt-2 relative">
                                    <x-input-label value="Actividad / Evento (Opcional)" class="mb-1" />
                                    <div class="border border-gray-300 rounded-md bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden {{ empty($agenda_id) ? 'opacity-60 cursor-not-allowed bg-gray-100' : '' }}">
                                        <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                            <i class='bx bx-search text-gray-400 text-lg'></i>
                                            <input wire:model.live.debounce.300ms="searchActividad" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Buscar evento..." @disabled(empty($agenda_id)) />
                                        </div>
                                        <select wire:model.live="actividad_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5" @disabled(empty($agenda_id))>
                                            <option value="">{{ empty($agenda_id) ? 'Seleccione una agenda primero...' : 'Seleccione la actividad...' }}</option>
                                            @foreach($this->actividadesFiltradas as $actividad) 
                                                <option value="{{ $actividad->id }}">{{ $actividad->titulo }}</option> 
                                            @endforeach
                                        </select>
                                    </div>
                                    <div wire:loading wire:target="agenda_id" class="absolute right-4 top-14 text-teal-600"><i class='bx bx-loader-alt animate-spin text-xl'></i></div>
                                </div>

                            </div>
                        </div>
                    @endif

                    {{-- PASO 2: DETALLES DEL ÉXITO --}}
                    @if($currentStep == 2)
                        <div x-data x-transition.opacity>
                            <div class="flex justify-between items-center mb-4 border-b pb-2">
                                <h3 class="text-lg font-bold text-gray-800"><i class='bx bx-trophy mr-2 text-teal-600'></i>2. Detalles del Éxito</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                                <div class="col-span-1 md:col-span-2">
                                    <x-input-label value="Título Específico del Logro *" />
                                    <x-text-input wire:model="titulo" type="text" class="block mt-1 w-full" placeholder="Ej: 1er Lugar - 100m Mariposa Categoría Libre" />
                                    <x-input-error :messages="$errors->get('titulo')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label value="Nivel del Logro *" />
                                    <select wire:model="nivel_logro_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 bg-white">
                                        <option value="">Seleccione...</option>
                                        @foreach($niveles as $nivel)
                                            <option value="{{ $nivel->id }}">{{ $nivel->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('nivel_logro_id')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label value="Posición / Clasificación *" />
                                    <select wire:model="posicion_logro_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 bg-white">
                                        <option value="">Seleccione...</option>
                                        @foreach($posiciones as $posicion)
                                            <option value="{{ $posicion->id }}">{{ $posicion->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('posicion_logro_id')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label value="Fecha de Obtención *" />
                                    <div class="relative">
                                        <x-text-input wire:model="fecha_obtencion" type="date" class="block mt-1 w-full" />
                                        <div wire:loading wire:target="actividad_id" class="absolute inset-y-0 right-0 pr-10 flex items-center">
                                            <i class='bx bx-loader-alt animate-spin text-teal-600'></i>
                                        </div>
                                    </div>
                                    <p class="text-[10px] text-gray-500 mt-1">Se autocompleta si seleccionaste una actividad.</p>
                                    <x-input-error :messages="$errors->get('fecha_obtencion')" class="mt-2" />
                                </div>

                                <div class="col-span-1 md:col-span-2 bg-gray-50 p-4 rounded-xl border border-gray-100">
                                    <x-input-label value="Descripción Adicional (Opcional)" class="mb-1" />
                                    <p class="text-xs text-gray-500 mb-2">Contexto adicional, marcas de tiempo, o detalles relevantes de la competencia.</p>
                                    <textarea wire:model="descripcion" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 bg-white"></textarea>
                                    <x-input-error :messages="$errors->get('descripcion')" class="mt-2" />
                                </div>

                            </div>
                        </div>
                    @endif
                </div>

                {{-- BOTONERA INFERIOR --}}
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                    <div>
                        @if($currentStep > 1)
                            <button type="button" wire:click="previousStep" class="text-gray-600 bg-white border border-gray-300 hover:bg-gray-100 px-4 py-2 rounded-lg font-medium transition flex items-center shadow-sm">
                                <i class='bx bx-chevron-left mr-1 text-lg'></i> Atrás
                            </button>
                        @endif
                    </div>

                    <div class="flex space-x-3">
                        @if($currentStep < $totalSteps)
                            <button type="button" wire:click="nextStep" class="bg-slate-800 hover:bg-slate-900 text-white px-5 py-2 rounded-lg font-medium transition flex items-center shadow-sm">
                                Siguiente Paso <i class='bx bx-chevron-right ml-1 text-lg'></i>
                            </button>
                        @endif
                        
                        @if($currentStep == $totalSteps)
                            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-bold transition flex items-center shadow-md" wire:loading.attr="disabled" wire:target="guardar">
                                <span wire:loading.remove wire:target="guardar">
                                    <i class='bx bx-save mr-2'></i> Registrar Logro
                                </span>
                                <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </form>

    <livewire:components.modals.create-atletas />

</div>