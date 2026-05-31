<div>
    <div x-data="{ open: @entangle('abierto') }" 
         @keydown.escape.window="open = false" x-show="open" class="relative z-[70]" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-100">
                    
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-amber-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-error text-2xl text-amber-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title">¿Descartar registro?</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Tienes datos sin guardar en el formulario. Si vuelves atrás ahora, toda la información ingresada se perderá. ¿Estás seguro de que deseas salir?
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button type="button" wire:click="confirmar" class="inline-flex w-full justify-center rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-700 sm:ml-3 sm:w-auto transition-colors" wire:loading.attr="disabled" wire:target="confirmar">
                            <span wire:loading.remove wire:target="confirmar">Sí, salir y descartar</span>
                            <span wire:loading wire:target="confirmar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Saliendo...</span>
                        </button>
                        <button type="button" wire:click="$set('abierto', false)" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                            Continuar editando
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>