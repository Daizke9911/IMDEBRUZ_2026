<div>
    <div x-data="{ open: @entangle('abierto') }" 
         @keydown.escape.window="open = false" x-show="open" class="relative z-[120]" aria-labelledby="modal-title-cargo" role="dialog" aria-modal="true" style="display: none;">
        
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl border border-gray-100">
                    
                    <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center"><i class='bx bx-briefcase mr-2 text-teal-600'></i> Registrar Comunidad Cargo</h3>
                        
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
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Nombre del Cargo *</label>
                                <input type="text" maxlength="100" wire:model="nombre_cargo" class="block w-full mt-1 rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" placeholder="Ej: Fisioterapeuta" />
                                @error('nombre_cargo') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Descripción (Opcional)</label>
                                <textarea wire:model="descripcion" maxlength="255" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm mt-1 focus:border-teal-500 focus:ring-teal-500" placeholder="Breve descripción de las funciones..." style="max-height: 150px; max-width: 100%;"></textarea>
                                @error('descripcion') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                        <button type="button" wire:click="$set('abierto', false)" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-lg font-medium transition text-sm">
                            Cancelar
                        </button>
                        <button type="button" wire:click="guardar" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg font-bold shadow-sm transition text-sm" wire:loading.attr="disabled" wire:target="guardar">
                            <span wire:loading.remove wire:target="guardar"><i class='bx bx-check mr-1'></i> Registrar y Seleccionar</span>
                            <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin mr-1'></i> Guardando...</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>