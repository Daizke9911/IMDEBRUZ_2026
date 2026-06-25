<div>
    <div x-data="{ open: @entangle('abierto') }" 
         @keydown.escape.window="open = false" x-show="open" class="relative z-[110]" aria-labelledby="modal-title-instalacion" role="dialog" aria-modal="true" style="display: none;">
        
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-100">
                    
                    <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center"><i class='bx bx-map-pin mr-2 text-teal-600'></i> Nueva Instalación</h3>
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">ESC</span>
                            <button wire:click="$set('abierto', false)" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                                <i class='bx bx-x text-2xl'></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="px-6 py-6 space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Nombre de la Instalación *</label>
                            <input type="text" wire:model="nombre_instalacion" class="block w-full mt-1 rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" placeholder="Ej: Cancha Múltiple La Paz" />
                            @error('nombre_instalacion') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-sm font-bold text-gray-700">Comunidad *</label>
                                <button type="button" x-data @click="$dispatch('abrir-modal-comunidad')" 
                                        class="text-[11px] bg-teal-50 text-teal-700 hover:bg-teal-100 px-2 py-0.5 rounded border border-teal-200 font-bold transition flex items-center">
                                    <i class='bx bx-plus mr-1'></i> Nueva Comunidad
                                </button>
                            </div>
                            <div class="border border-slate-300 rounded-md bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden">
                                <div class="flex items-center px-3 border-b border-slate-200 bg-slate-50">
                                    <i class='bx bx-search text-slate-400 text-lg'></i>
                                    <input wire:model.live.debounce.300ms="searchComunidad" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Filtrar comunidad..." />
                                </div>
                                <select wire:model="comunidad_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5">
                                    <option value="">Seleccione una comunidad...</option>
                                    @foreach($this->comunidades() as $com)
                                        <option value="{{ $com->id }}">{{ $com->comunidad }} ({{ $com->parroquia->parroquia ?? 'Sin parroquia' }})</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('comunidad_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700">Dirección específica</label>
                            <input type="text" wire:model="direccion" class="block w-full mt-1 rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" placeholder="Ej: Av. Principal" />
                            @error('direccion') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700">Descripción (opcional)</label>
                            <textarea wire:model="descripcion" rows="2" class="block w-full mt-1 rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" placeholder="Condiciones, tipo de suelo..."></textarea>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                        <button type="button" wire:click="$set('abierto', false)" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-lg font-medium transition text-sm">
                            Cancelar
                        </button>
                        <button type="button" wire:click="guardar" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg font-bold shadow-sm transition text-sm" wire:loading.attr="disabled" wire:target="guardar">
                            <span wire:loading.remove wire:target="guardar"><i class='bx bx-check mr-1'></i> Registrar</span>
                            <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin mr-1'></i> Guardando...</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
    
    {{-- Modal para crear comunidad (integrado) --}}
    <livewire:components.modals.create-comunidades />
</div>