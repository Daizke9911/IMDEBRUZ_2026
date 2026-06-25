<div x-data="{ open: @entangle('open') }" @keydown.escape.window="open = false">
    
    <button @click="open = true" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg flex items-center gap-2 shadow-sm transition-colors">
        <i class='bx bx-plus-circle text-xl'></i> 
        Crear Nueva Agenda
    </button>

    <div x-show="open" 
         style="display: none"
         class="fixed inset-0 z-50 bg-gray-900/10 transition-opacity backdrop-blur-sm"
         x-transition:enter="ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0">
    </div>

    <div x-show="open" 
         style="display: none"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0"
         x-transition:enter="ease-out duration-300" 
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
         x-transition:leave="ease-in duration-200" 
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
         
        <div @click.away="open = false" class="bg-white rounded-xl shadow-xl transform transition-all sm:max-w-lg w-full overflow-hidden">
            
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class='bx bx-calendar-plus text-blue-600 text-2xl'></i>
                    Aperturar Agenda Anual
                </h3>
                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                        ESC
                    </span>
                    <button @click="open = false" type="button" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>
            </div>

            <div class="px-6 py-6">
                <p class="text-sm text-gray-500 mb-5">
                    Introduce el año para la nueva agenda. Al guardarla, se registrará en estado de formulación para comenzar a planificar sus actividades.
                </p>

                <form wire:submit="save">
                    <div class="mb-4">
                        <label for="anio" class="block text-sm font-semibold text-gray-700 mb-1">Año de la Agenda</label>
                        
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class='bx bx-calendar text-gray-400 text-lg'></i>
                            </div>
                            
                            <input type="number" 
                                   wire:model="anio" 
                                   id="anio" 
                                   placeholder="Ej. 2026"
                                   class="pl-10 w-full rounded-lg border border-gray-300 py-2.5 px-3 text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none transition-all" />
                        </div>
                        
                        @error('anio') 
                            <span class="text-red-500 text-sm mt-1.5 flex items-center gap-1">
                                <i class='bx bx-error-circle'></i> {{ $message }}
                            </span> 
                        @enderror
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button type="button" @click="open = false" class="px-4 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2">
                            <span wire:loading.remove wire:target="save">Crear Agenda</span>
                            <span wire:loading wire:target="save">
                                <i class='bx bx-loader-alt animate-spin'></i> Creando...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>