<div>
    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Registrar Nueva Actividad</h2>
            <p class="text-sm text-gray-500 mt-1">Planificación de la <strong>Agenda Deportiva Anual</strong> de la institución.</p>
        </div>
        
        <div class="flex items-center gap-2">
            <a href="{{ route('agenda-deportiva.agenda-anual.index') }}" wire:navigate class="bg-white border border-gray-300 hover:bg-gray-50 text-slate-700 px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm w-full sm:w-auto font-medium">
                <i class='bx bx-arrow-back text-xl mr-2'></i>
                <span class="whitespace-nowrap">Volver al Calendario</span>
            </a>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <form wire:submit="guardar">
            
            <div class="p-6 lg:p-8 space-y-8">
                
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-gray-200 pb-2 mb-4 flex items-center gap-2">
                        <i class='bx bx-info-circle text-teal-600'></i> Información General
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div class="md:col-span-2">
                            <label for="titulo" class="block text-sm font-semibold text-slate-700 mb-1">Título de la Actividad <span class="text-red-500">*</span></label>
                            <input wire:model="titulo" type="text" id="titulo" class="block w-full px-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-colors" placeholder="Ej: Entrenamiento Táctico Preparatorio">
                            @error('titulo') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="nomenclatura_id" class="block text-sm font-semibold text-slate-700 mb-1">Tipo / Nomenclatura <span class="text-red-500">*</span></label>
                            <select wire:model="nomenclatura_id" id="nomenclatura_id" class="block w-full border-gray-300 rounded-lg text-sm bg-white focus:ring-teal-500 focus:border-teal-500 py-2 pl-3 pr-10 text-slate-700 shadow-sm cursor-pointer hover:bg-gray-50 transition-colors">
                                <option value="">Seleccione una opción...</option>
                                @foreach($nomenclaturas as $nom)
                                    <option value="{{ $nom->id }}">{{ $nom->codigo }} - {{ $nom->descripcion }}</option>
                                @endforeach
                            </select>
                            @error('nomenclatura_id') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center md:mt-6">
                            <label class="flex items-center cursor-pointer" x-data="{ checked: @entangle('requiere_asistencia') }">
                                <div class="relative">
                                    <input type="checkbox" class="sr-only" wire:model="requiere_asistencia">
                                    <div class="block w-10 h-6 rounded-full transition-colors duration-200 ease-in-out border border-gray-200 shadow-inner" :class="checked ? 'bg-teal-500 border-teal-500' : 'bg-slate-200'"></div>
                                    <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition transform duration-200 ease-in-out shadow-sm" :class="checked ? 'translate-x-4' : 'translate-x-0'"></div>
                                </div>
                                <div class="ml-3 text-sm font-medium text-slate-700">Requiere Control de Asistencia</div>
                            </label>
                        </div>

                        <div class="md:col-span-2">
                            <label for="descripcion" class="block text-sm font-semibold text-slate-700 mb-1">Descripción (Opcional)</label>
                            <textarea wire:model="descripcion" id="descripcion" rows="3" class="block w-full px-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-colors resize-none" placeholder="Detalles logísticos o instrucciones específicas..."></textarea>
                            @error('descripcion') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-gray-200 pb-2 mb-4 flex items-center gap-2">
                        <i class='bx bx-time-five text-teal-600'></i> Fechas y Horarios
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="fecha_inicio" class="block text-sm font-semibold text-slate-700 mb-1">Inicio de Actividad <span class="text-red-500">*</span></label>
                            <input wire:model="fecha_inicio" type="datetime-local" id="fecha_inicio" class="block w-full px-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-colors text-slate-700">
                            @error('fecha_inicio') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="fecha_fin" class="block text-sm font-semibold text-slate-700 mb-1">Fin de Actividad <span class="text-red-500">*</span></label>
                            <input wire:model="fecha_fin" type="datetime-local" id="fecha_fin" class="block w-full px-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-colors text-slate-700">
                            @error('fecha_fin') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="col-span-1 md:col-span-2 bg-slate-50 p-6 rounded-xl border border-slate-200 shadow-inner">
                    
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-gray-200 pb-2 mb-4 gap-3">
                        <label class="block text-base font-bold text-slate-800 mb-0 flex items-center gap-2">
                            <i class='bx bx-run text-teal-600'></i> Disciplinas Convocadas <span class="text-red-500">*</span>
                        </label>
                        
                        <div class="flex flex-wrap gap-2">
                            <button type="button" wire:click="$dispatch('abrir-modal-disciplina')" class="text-xs bg-teal-100 text-teal-700 hover:bg-teal-200 px-3 py-1.5 rounded-md border border-teal-200 font-bold transition flex items-center shadow-sm">
                                <i class='bx bx-plus text-lg mr-1'></i> Nueva
                            </button>

                            <button type="button" wire:click="limpiarDisciplinas" class="text-xs bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5 rounded-md border border-red-200 font-bold transition flex items-center shadow-sm">
                                <i class='bx bx-trash text-lg mr-1'></i> Limpiar
                            </button>

                            <button type="button" wire:click="seleccionarTodasDisciplinas" class="text-xs bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1.5 rounded-md border border-blue-200 font-bold transition flex items-center shadow-sm">
                                <i class='bx bx-check-double text-lg mr-1'></i> Todas
                            </button>
                        </div>
                    </div>
                    
                    {{-- Contenedor de Etiquetas Seleccionadas --}}
                    <div class="flex flex-wrap gap-2 mb-4 min-h-[48px] p-2.5 bg-white rounded-lg border border-dashed border-slate-300 items-center">
                        @forelse($disciplinasSeleccionadas as $disc_id)
                            @php $disciplinaObj = $this->todasLasDisciplinas->firstWhere('id', $disc_id); @endphp
                            
                            @if($disciplinaObj)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-teal-100 text-teal-800 border border-teal-200 shadow-sm animate-fade-in">
                                    {{ strtoupper($disciplinaObj->nombre_disciplina) }}
                                    <button type="button" wire:click="removerDisciplina({{ $disc_id }})" class="ml-2 inline-flex items-center justify-center w-4 h-4 rounded-full text-teal-500 hover:text-white hover:bg-teal-600 transition-colors focus:outline-none">
                                        <i class='bx bx-x text-base'></i>
                                    </button>
                                </span>
                            @endif
                        @empty
                            <span class="text-sm text-slate-400 italic px-3">No se han seleccionado disciplinas...</span>
                        @endforelse
                    </div>

                    {{-- Select Dinámico con Buscador Interno --}}
                    <div class="border border-slate-300 rounded-lg bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden transition-all">
                        
                        <div class="flex items-center px-3 border-b border-slate-200 bg-slate-50">
                            <i class='bx bx-search text-slate-400 text-xl'></i>
                            <input wire:model.live.debounce.300ms="searchDisciplina" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5 outline-none text-slate-700 placeholder-slate-400" placeholder="Filtrar disciplinas..." />
                        </div>
                        
                        <select wire:model.live="disciplina_seleccionada" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-3 px-3 outline-none cursor-pointer text-slate-700">
                            <option value="">Seleccione para añadir a la lista...</option>
                            
                            @foreach($this->disciplinasFiltradas as $disc) 
                                <option value="{{ $disc->id }}" @if(in_array($disc->id, $disciplinasSeleccionadas)) disabled class="text-slate-300 bg-slate-50" @endif>
                                    {{ strtoupper($disc->nombre_disciplina) }} @if(in_array($disc->id, $disciplinasSeleccionadas)) (Ya seleccionada) @endif
                                </option> 
                            @endforeach
                            
                        </select>
                    </div>
                    
                    @error('disciplinasSeleccionadas') 
                        <span class="text-xs text-red-500 mt-3 block font-bold bg-red-50 p-2 rounded-md border border-red-100 inline-flex items-center">
                            <i class='bx bx-error-circle mr-1 text-base'></i> Debes seleccionar al menos una disciplina.
                        </span> 
                    @enderror
                </div>

            </div>

            <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3 border-t border-gray-200">
                <a href="{{ route('agenda-deportiva.agenda-anual.index') }}" wire:navigate class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                    Cancelar
                </a>
                <button type="submit" wire:loading.attr="disabled" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500">
                    <span wire:loading.remove wire:target="guardar" class="flex items-center">
                        <i class='bx bx-save text-xl mr-2'></i>
                        Guardar Actividad
                    </span>
                    <span wire:loading wire:target="guardar" class="flex items-center">
                        <i class='bx bx-loader-alt animate-spin text-xl mr-2'></i>
                        Procesando...
                    </span>
                </button>
            </div>

        </form>
    </div>

    <livewire:components.modals.create-disciplinas />
</div>