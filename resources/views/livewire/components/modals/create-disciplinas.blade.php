<div>
    <div x-data="{ open: @entangle('abierto') }" x-show="open" class="relative z-[60]" aria-labelledby="modal-title-disciplina" role="dialog" aria-modal="true" style="display: none;">
        
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-100">
                    
                    <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center"><i class='bx bx-run mr-2 text-teal-600'></i> Registrar Nueva Disciplina</h3>
                        <button wire:click="$set('abierto', false)" class="text-gray-400 hover:text-red-500"><i class='bx bx-x text-2xl'></i></button>
                    </div>
                    
                    <div class="px-6 py-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Nombre de la Disciplina *</label>
                            <input type="text" wire:model="nombre_disciplina" class="block w-full mt-1 rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" placeholder="Ej: Voleibol, Atletismo..." />
                            @error('nombre_disciplina') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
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
</div>