<div>
    <div x-data="{ open: @entangle('abierto') }" 
        x-show="open" 
        @keydown.escape.window="open = false"
        class="relative z-[120]"
        aria-labelledby="modal-title" 
        role="dialog" 
        aria-modal="true" 
        style="display: none;">
        
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl border border-gray-100">
                    
                    <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center"><i class='bx bx-buildings mr-2 text-teal-600'></i> Registrar Comunidad Rápida</h3>
                        
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            
                            <button wire:click="$set('abierto', false)" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                                <i class='bx bx-x text-2xl'></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="px-6 py-6 overflow-y-auto max-h-[70vh]">
                        
                        {{-- SECCIÓN OCULTA: CREAR PARROQUIA --}}
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-2">
                                <label class="block font-medium text-sm text-gray-700">1. Seleccione la Parroquia *</label>
                                <button type="button" wire:click="$toggle('mostrarFormParroquia')" class="text-xs text-blue-600 hover:underline font-bold">
                                    ¿La parroquia no existe? Créala aquí
                                </button>
                            </div>
                            
                            {{-- Formulario Desplegable de Parroquia --}}
                            <div x-data="{ showParroquia: @entangle('mostrarFormParroquia') }">
                                <div x-show="showParroquia" x-collapse>
                                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 mb-4 shadow-inner">
                                        <h4 class="text-xs font-bold text-blue-800 uppercase mb-3"><i class='bx bx-map-alt mr-1'></i> Nueva Parroquia</h4>
                                        <div class="grid grid-cols-1 gap-4">
                                            <div>
                                                <input wire:model="nueva_parroquia_nombre" maxlength="100" type="text" class="block w-full text-sm rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Nombre de la Parroquia *" />
                                                @error('nueva_parroquia_nombre') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                            </div>
                                            <div>
                                                <textarea wire:model="nueva_parroquia_descripcion" maxlength="255" rows="2" class="block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Descripción (Opcional)" style="max-height: 150px; max-width: 100%;"></textarea>
                                            </div>
                                            <div class="flex justify-end">
                                                <button type="button" wire:click="guardarParroquia" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded text-sm font-bold shadow-sm transition" wire:loading.attr="disabled" wire:target="guardarParroquia">
                                                    <span wire:loading.remove wire:target="guardarParroquia">Guardar Parroquia</span>
                                                    <span wire:loading wire:target="guardarParroquia">Guardando...</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <x-select-search 
                                wire:model="nueva_parroquia_id" 
                                :options="$this->parroquias_collection" 
                                labelField="parroquia" 
                                placeholder="Seleccione una parroquia..."
                                searchPlaceholder="Buscar parroquia..."
                                color="teal"
                                wire:key="select-parroquia-{{ count($this->parroquias_collection) }}"
                            />
                            @error('nueva_parroquia_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        {{-- SECCIÓN: CREAR COMUNIDAD --}}
                        <div class="space-y-4 pt-4 border-t border-gray-100">
                            <label class="block font-bold text-sm text-gray-700 uppercase">2. Datos de la Comunidad</label>
                            <div>
                                <input wire:model="nueva_comunidad_nombre" maxlength="100" type="text" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" placeholder="Nombre de la Comunidad / Sector *" />
                                @error('nueva_comunidad_nombre') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <textarea wire:model="nueva_comunidad_descripcion" maxlength="255" rows="2" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" placeholder="Descripción (Opcional)" style="max-height: 150px; max-width: 100%;"></textarea>
                            </div>
                        </div>

                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                        <button type="button" wire:click="$set('abierto', false)" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-lg font-medium transition text-sm">
                            Cancelar
                        </button>
                        <button type="button" wire:click="guardarComunidad" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg font-bold shadow-sm transition text-sm" wire:loading.attr="disabled" wire:target="guardarComunidad">
                            <span wire:loading.remove wire:target="guardarComunidad"><i class='bx bx-check mr-1'></i> Registrar y Seleccionar</span>
                            <span wire:loading wire:target="guardarComunidad"><i class='bx bx-loader-alt animate-spin mr-1'></i> Guardando...</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
