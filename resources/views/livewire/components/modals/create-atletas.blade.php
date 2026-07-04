<div>
    <div x-data="{ open: @entangle('abierto') }" 
         @keydown.escape.window="open = false" x-show="open" class="relative z-[100]" aria-labelledby="modal-title-atleta" role="dialog" aria-modal="true" style="display: none;">
        
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl border border-gray-100">
                    
                    <!-- ENCABEZADO -->
                    <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center"><i class='bx bx-run mr-2 text-teal-600'></i> Registro Rápido de Atleta</h3>
                        
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            
                            <button wire:click="$set('abierto', false)" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                                <i class='bx bx-x text-2xl'></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- CUERPO DEL MODAL -->
                    <div class="px-6 py-6 overflow-y-auto max-h-[70vh]">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            
                            {{-- IDENTIDAD (OPCIONAL) --}}
                            <div class="col-span-1 md:col-span-2">
                                <div class="flex justify-between items-end mb-1">
                                    <label class="block text-sm font-bold text-gray-700">Documento de Identidad</label>
                                    <span class="text-[10px] text-gray-500 font-medium bg-gray-100 px-2 py-0.5 rounded border border-gray-200">Opcional (Para menores)</span>
                                </div>
                                <div class="flex mt-1">
                                    <select wire:model.live="nacionalidad_id" class="rounded-l-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-gray-50">
                                        <option value="">Nac.</option>
                                        @foreach($this->nacionalidad_collection as $nac) 
                                            <option value="{{ $nac->id }}">{{ strtoupper($nac->nombre_nacionalidad ?? ($nac->id == 1 ? 'V' : 'E')) }}</option> 
                                        @endforeach
                                    </select>
                                    <input type="text" wire:model.live.debounce.500ms="cedula" class="rounded-l-none block w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500" placeholder="Ej: 12345678" />
                                </div>
                                @error('cedula') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                @error('nacionalidad_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                
                                @if($persona_encontrada && !$errors->has('cedula'))
                                    <div class="text-green-600 text-xs mt-1 flex items-center">
                                        <i class='bx bx-check-circle mr-1'></i> Persona encontrada - Datos autocompletados.
                                    </div>
                                @endif
                            </div>

                            {{-- NOMBRES Y APELLIDOS --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Nombres *</label>
                                <input type="text" wire:model="nombre" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" @disabled($persona_encontrada) />
                                @error('nombre') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Apellidos *</label>
                                <input type="text" wire:model="apellido" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" @disabled($persona_encontrada) />
                                @error('apellido') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            {{-- MÚLTIPLES DISCIPLINAS --}}
                            <div class="col-span-1 md:col-span-2 bg-gray-50 p-5 rounded-lg border border-gray-200 mt-2">
                                <div class="flex justify-between items-center mb-3">
                                    <label class="block text-sm font-bold text-gray-700 mb-0">Disciplinas Deportivas</label>
                                    <button type="button" wire:click="$dispatch('abrir-modal-disciplina')" class="text-[11px] bg-teal-100 text-teal-700 hover:bg-teal-200 px-2 py-1 rounded border border-teal-200 font-bold transition flex items-center">
                                        <i class='bx bx-plus mr-1'></i> Nueva
                                    </button>
                                </div>
                                
                                {{-- Etiquetas Seleccionadas --}}
                                <div class="flex flex-wrap gap-2 mb-4 min-h-[40px] p-2 bg-white rounded-md border border-dashed border-gray-300 items-center">
                                    @forelse($disciplinas_atleta as $disc_id)
                                        @php $disciplinaObj = $this->disciplina_collection->firstWhere('id', $disc_id); @endphp
                                        @if($disciplinaObj)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-teal-100 text-teal-800 border border-teal-200 shadow-sm">
                                                {{ strtoupper($disciplinaObj->nombre_disciplina) }}
                                                <button type="button" wire:click="removerDisciplina({{ $disc_id }})" class="ml-2 inline-flex items-center justify-center w-4 h-4 rounded-full text-teal-400 hover:text-white hover:bg-teal-600 transition-colors focus:outline-none">
                                                    <i class='bx bx-x text-lg'></i>
                                                </button>
                                            </span>
                                        @endif
                                    @empty
                                        <span class="text-sm text-gray-400 italic px-2">No se han seleccionado disciplinas (Opcional)...</span>
                                    @endforelse
                                </div>

                                {{-- Select con Buscador --}}
                                <div class="border border-gray-300 rounded-md bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden">
                                    <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                        <i class='bx bx-search text-gray-400 text-lg'></i>
                                        <input wire:model.live.debounce.300ms="searchDisciplina" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Filtrar disciplinas..." />
                                    </div>
                                    <select wire:model.live="disciplina_seleccionada" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5">
                                        <option value="">Seleccione para añadir a la lista...</option>
                                        @foreach($this->disciplinasFiltradas as $disc) 
                                            <option value="{{ $disc->id }}" @if(in_array($disc->id, $disciplinas_atleta)) disabled @endif>
                                                {{ strtoupper($disc->nombre_disciplina ?? $disc->nombre) }} @if(in_array($disc->id, $disciplinas_atleta)) (Ya seleccionada) @endif
                                            </option> 
                                        @endforeach
                                    </select>
                                </div>
                                @if ($errors->has('disciplinas_atleta') || $errors->has('disciplinas_atleta.*'))
                                    <span class="text-red-500 text-xs mt-1 block">
                                        {{ $errors->first('disciplinas_atleta') ?: $errors->first('disciplinas_atleta.*') }}
                                    </span>
                                @endif
                            </div>

                        </div>
                    </div>
                    
                    <!-- FOOTER Y BOTONES -->
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                        <button type="button" wire:click="$set('abierto', false)" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-lg font-medium transition text-sm shadow-sm">
                            Cancelar
                        </button>
                        <button type="button" wire:click="guardar" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg font-bold shadow-sm transition text-sm" wire:loading.attr="disabled" wire:target="guardar">
                            <span wire:loading.remove wire:target="guardar"><i class='bx bx-check mr-1'></i> Registrar Atleta</span>
                            <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin mr-1'></i> Guardando...</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <livewire:components.modals.create-disciplinas />
</div>