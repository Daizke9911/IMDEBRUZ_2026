<div>
    <div x-data="{ open: @entangle('abierto') }" 
         @keydown.escape.window="open = false" x-show="open" class="relative z-[100]" aria-labelledby="modal-title-edit-logro" role="dialog" aria-modal="true" style="display: none;">
        
        <!-- Backdrop oscuro -->
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border border-gray-100">
                    
                    <!-- ENCABEZADO -->
                    <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 flex items-center"><i class='bx bx-edit mr-2 text-teal-600'></i> Editar Logro Deportivo</h3>
                        </div>
                        
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button wire:click="$set('abierto', false)" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                                <i class='bx bx-x text-2xl'></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- CUERPO DEL MODAL (Formulario) -->
                    <form wire:submit.prevent="actualizar">
                        <div class="px-6 py-6 overflow-y-auto max-h-[75vh] space-y-6">
                            
                            {{-- SECCIÓN 1: PROTAGONISTAS Y CONTEXTO --}}
                            <div>
                                <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2">1. Protagonistas y Contexto</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    
                                    <!-- Atleta -->
                                    <div class="col-span-1 md:col-span-2">
                                        <label class="block text-sm font-bold text-gray-700 mb-1">Atleta Protagonista *</label>
                                        <div class="border border-gray-300 rounded-md bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden">
                                            <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                                <i class='bx bx-search text-gray-400 text-lg'></i>
                                                <input wire:model.live.debounce.300ms="searchAtleta" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-1.5" placeholder="Filtrar atleta..." />
                                            </div>
                                            <select wire:model.live="atleta_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2">
                                                <option value="">Seleccione un atleta...</option>
                                                @foreach($this->atletasFiltrados as $atleta) 
                                                    <option value="{{ $atleta->id }}">{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }} (V-{{ $atleta->persona->cedula }})</option> 
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('atleta_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- Entrenador -->
                                    <div class="col-span-1 md:col-span-2 relative">
                                        <label class="block text-sm font-bold text-gray-700 mb-1">Entrenador a Cargo *</label>
                                        <div class="border border-gray-300 rounded-md bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden {{ empty($atleta_id) ? 'opacity-60 bg-gray-100' : '' }}">
                                            <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                                <i class='bx bx-search text-gray-400 text-lg'></i>
                                                <input wire:model.live.debounce.300ms="searchEntrenador" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-1.5" placeholder="Filtrar entrenador..." @disabled(empty($atleta_id)) />
                                            </div>
                                            <select wire:model="entrenador_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5" @disabled(empty($atleta_id))>
                                                <option value="">Seleccione el entrenador...</option>
                                                @foreach($this->entrenadoresFiltrados as $entrenador) 
                                                    <option value="{{ $entrenador->id }}" wire:key="entrenador-{{ $entrenador->id }}">
                                                        {{ $entrenador->persona->nombre }} {{ $entrenador->persona->apellido }}
                                                    </option> 
                                                @endforeach
                                            </select>
                                        </div>
                                        <div wire:loading wire:target="atleta_id" class="absolute right-4 top-9 text-teal-600"><i class='bx bx-loader-alt animate-spin text-xl'></i></div>
                                        @error('entrenador_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- Agenda -->
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-1">Agenda (Opcional)</label>
                                        <div class="border border-gray-300 rounded-md bg-white shadow-sm overflow-hidden">
                                            <select wire:model.live="agenda_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2">
                                                <option value="">No vinculada...</option>
                                                @foreach($this->agendasFiltradas as $agenda) 
                                                    <option value="{{ $agenda->id }}">Año {{ $agenda->anio }}</option> 
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Actividad -->
                                    <div class="relative">
                                        <label class="block text-sm font-bold text-gray-700 mb-1">Actividad / Evento (Opcional)</label>
                                        <div class="border border-gray-300 rounded-md bg-white shadow-sm overflow-hidden {{ empty($agenda_id) ? 'opacity-60 bg-gray-100' : '' }}">
                                            <select wire:model.live="actividad_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2" @disabled(empty($agenda_id))>
                                                <option value="">Seleccione actividad...</option>
                                                @foreach($this->actividadesFiltradas as $actividad) 
                                                    <option value="{{ $actividad->id }}">{{ $actividad->titulo }}</option> 
                                                @endforeach
                                            </select>
                                        </div>
                                        <div wire:loading wire:target="agenda_id" class="absolute right-4 top-8 text-teal-600"><i class='bx bx-loader-alt animate-spin text-xl'></i></div>
                                    </div>
                                </div>
                            </div>

                            {{-- SECCIÓN 2: DETALLES DEL ÉXITO --}}
                            <div>
                                <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2">2. Detalles del Éxito</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    
                                    <div class="col-span-1 md:col-span-2">
                                        <label class="block text-sm font-bold text-gray-700 mb-1">Título Específico *</label>
                                        <input type="text" wire:model="titulo" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm" placeholder="Ej: 1er Lugar..." />
                                        @error('titulo') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-1">Nivel *</label>
                                        <select wire:model="nivel_logro_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 text-sm">
                                            @foreach($niveles as $nivel)
                                                <option value="{{ $nivel->id }}">{{ $nivel->nombre }}</option>
                                            @endforeach
                                        </select>
                                        @error('nivel_logro_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-1">Posición *</label>
                                        <select wire:model="posicion_logro_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 text-sm">
                                            @foreach($posiciones as $posicion)
                                                <option value="{{ $posicion->id }}">{{ $posicion->nombre }}</option>
                                            @endforeach
                                        </select>
                                        @error('posicion_logro_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-span-1 md:col-span-2">
                                        <label class="block text-sm font-bold text-gray-700 mb-1">Fecha de Obtención *</label>
                                        <div class="relative w-full md:w-1/2">
                                            <input type="date" wire:model="fecha_obtencion" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 text-sm" />
                                            <div wire:loading wire:target="actividad_id" class="absolute inset-y-0 right-0 pr-3 flex items-center"><i class='bx bx-loader-alt animate-spin text-teal-600'></i></div>
                                        </div>
                                        @error('fecha_obtencion') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-span-1 md:col-span-2">
                                        <label class="block text-sm font-bold text-gray-700 mb-1">Descripción (Opcional)</label>
                                        <textarea wire:model="descripcion" rows="2" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 text-sm"></textarea>
                                        @error('descripcion') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                </div>
                            </div>
                        </div>
                        
                        <!-- FOOTER -->
                        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                            <button type="button" wire:click="$set('abierto', false)" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-lg font-medium transition text-sm shadow-sm">
                                Cancelar
                            </button>
                            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg font-bold shadow-sm transition text-sm flex items-center" wire:loading.attr="disabled" wire:target="actualizar">
                                <span wire:loading.remove wire:target="actualizar"><i class='bx bx-save mr-2'></i> Actualizar Logro</span>
                                <span wire:loading wire:target="actualizar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...</span>
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>